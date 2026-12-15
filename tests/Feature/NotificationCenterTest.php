<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CelsActivityNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationCenterTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email): User
    {
        return User::create([
            'name' => 'Pengguna CELS',
            'email' => $email,
            'password' => 'password123',
            'role' => User::ROLE_MAHASISWA,
            'email_verified_at' => now(),
        ]);
    }

    public function test_user_can_view_own_in_app_notifications(): void
    {
        $user = $this->makeUser('student-notification@cels.test');
        $user->notify(new CelsActivityNotification(
            'Pendaftaran diterima',
            'Pendaftaran program telah diterima.',
            '/mahasiswa/pendaftaran',
            'bi-check-circle',
            'success',
        ));

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Pendaftaran diterima')
            ->assertSee('Pendaftaran program telah diterima.');

        $this->assertSame(1, $user->unreadNotifications()->count());
    }

    public function test_user_can_mark_notification_as_read(): void
    {
        $user = $this->makeUser('student-read@cels.test');
        $user->notify(new CelsActivityNotification('Info', 'Pesan', '/mahasiswa', 'bi-info-circle', 'info'));
        $notification = $user->notifications()->firstOrFail();

        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect('/mahasiswa');

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_cannot_read_another_users_notification(): void
    {
        $owner = $this->makeUser('owner@cels.test');
        $other = $this->makeUser('other@cels.test');
        $owner->notify(new CelsActivityNotification('Private', 'Private message', '/mahasiswa', 'bi-lock', 'info'));
        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($other)
            ->post(route('notifications.read', $notification->id))
            ->assertNotFound();
    }
}

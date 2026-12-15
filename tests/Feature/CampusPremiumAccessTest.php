<?php

namespace Tests\Feature;

use App\Models\Campus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CampusPremiumAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createCampusAdmin(string $plan = 'gratis'): User
    {
        Carbon::setTestNow('2026-12-15 10:00:00');

        $campus = Campus::create([
            'name' => 'Kampus Uji '.$plan,
            'province' => 'Sumatera Utara',
            'status' => $plan === 'premium' ? 'uji_coba' : 'gratis',
            'subscription_plan' => $plan,
            'trial_ends_at' => $plan === 'premium' ? '2027-01-31' : null,
        ]);

        return User::create([
            'name' => 'Admin Kampus',
            'email' => 'admin-'.$plan.'@kampus.ac.id',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN_KAMPUS,
            'campus_id' => $campus->id,
        ]);
    }

    public function test_free_campus_is_redirected_from_all_premium_modules(): void
    {
        $admin = $this->createCampusAdmin('gratis');

        foreach ([
            '/kampus/mahasiswa',
            '/kampus/mahasiswa/impor',
            '/kampus/mahasiswa/impor/template',
            '/kampus/rekap',
            '/kampus/rekap/ekspor',
        ] as $url) {
            $this->actingAs($admin)
                ->get($url)
                ->assertRedirect(route('kampus.billing.index'));
        }
    }

    public function test_free_campus_can_still_use_basic_dashboard_and_program_management(): void
    {
        $admin = $this->createCampusAdmin('gratis');

        $this->actingAs($admin)->get('/kampus')->assertOk();
        $this->actingAs($admin)->get('/kampus/program')->assertOk();
    }

    public function test_premium_campus_can_access_premium_modules(): void
    {
        $admin = $this->createCampusAdmin('premium');

        $this->actingAs($admin)->get('/kampus/mahasiswa')->assertOk();
        $this->actingAs($admin)->get('/kampus/mahasiswa/impor')->assertOk();
        $this->actingAs($admin)->get('/kampus/rekap')->assertOk();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Campus;
use App\Models\Subscription;
use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CampusEntitlementTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_cels_business_model_uses_ninety_day_trial_and_published_premium_prices(): void
    {
        $this->assertSame(90, Campus::TRIAL_DAYS);
        $this->assertSame(500000, config('midtrans.plans.semester.amount'));
        $this->assertSame(6, config('midtrans.plans.semester.months'));
        $this->assertSame(1000000, config('midtrans.plans.tahunan.amount'));
        $this->assertSame(12, config('midtrans.plans.tahunan.months'));
    }

    public function test_trial_grants_premium_until_its_end_date(): void
    {
        Carbon::setTestNow('2026-12-14 10:00:00');
        $campus = Campus::create([
            'name' => 'Kampus Uji',
            'province' => 'Sumatera Utara',
            'status' => 'uji_coba',
            'trial_ends_at' => '2026-12-14',
        ]);

        $this->assertTrue($campus->isActive());
        $this->assertTrue($campus->hasPremiumAccess());
        $this->assertSame('Premium', $campus->effectivePlanLabel());
    }

    public function test_trial_without_an_end_date_does_not_grant_premium_forever(): void
    {
        Carbon::setTestNow('2026-12-14 10:00:00');
        $campus = Campus::create([
            'name' => 'Kampus Uji',
            'province' => 'Sumatera Utara',
            'status' => 'uji_coba',
            'trial_ends_at' => null,
        ]);

        $this->assertTrue($campus->isActive());
        $this->assertFalse($campus->hasPremiumAccess());
        $this->assertSame('Gratis', $campus->effectivePlanLabel());
    }

    public function test_expired_trial_falls_back_to_free_without_blocking_campus(): void
    {
        Carbon::setTestNow('2026-12-15 10:00:00');
        $campus = Campus::create([
            'name' => 'Kampus Uji',
            'province' => 'Sumatera Utara',
            'status' => 'uji_coba',
            'trial_ends_at' => '2026-12-14',
        ]);

        $this->assertTrue($campus->isActive());
        $this->assertFalse($campus->hasPremiumAccess());
        $this->assertSame('Gratis', $campus->effectivePlanLabel());
    }

    public function test_paid_subscription_scheduled_after_trial_activates_on_its_start_date(): void
    {
        Carbon::setTestNow('2026-12-14 10:00:00');
        $campus = Campus::create([
            'name' => 'Kampus Uji',
            'province' => 'Sumatera Utara',
            'status' => 'uji_coba',
            'trial_ends_at' => '2026-12-14',
        ]);

        Subscription::create([
            'campus_id' => $campus->id,
            'plan' => 'semester',
            'amount' => 500000,
            'starts_at' => '2026-12-15',
            'ends_at' => '2027-06-14',
            'status' => 'scheduled',
        ]);

        $this->assertTrue($campus->hasPremiumAccess()); // Trial masih berjalan.

        Carbon::setTestNow('2026-12-15 00:01:00');
        $campus->refresh();
        $this->assertTrue($campus->isActive());
        $this->assertTrue($campus->hasPremiumAccess()); // Langganan berbayar mulai.
    }

    public function test_expired_paid_subscription_falls_back_to_free_not_blocked(): void
    {
        Carbon::setTestNow('2027-06-15 10:00:00');
        $campus = Campus::create([
            'name' => 'Kampus Uji',
            'province' => 'Sumatera Utara',
            'status' => 'berlangganan',
            'subscription_plan' => 'premium',
            'subscription_ends_at' => '2027-06-14',
        ]);

        Subscription::create([
            'campus_id' => $campus->id,
            'plan' => 'semester',
            'amount' => 500000,
            'starts_at' => '2026-12-15',
            'ends_at' => '2027-06-14',
            'status' => 'active',
        ]);

        $this->assertTrue($campus->isActive());
        $this->assertFalse($campus->hasPremiumAccess());
        $this->assertSame('Gratis', $campus->effectivePlanLabel());
    }
    public function test_free_plan_allows_only_three_active_published_programs(): void
    {
        Carbon::setTestNow('2026-12-15 10:00:00');
        $campus = Campus::create([
            'name' => 'Kampus Gratis',
            'province' => 'Sumatera Utara',
            'status' => 'gratis',
            'subscription_plan' => 'gratis',
        ]);

        foreach (range(1, 3) as $number) {
            $campus->programs()->create([
                'title' => 'Program '.$number,
                'type' => 'magang',
                'description' => 'Deskripsi program untuk pengujian paket.',
                'quota' => 10,
                'deadline' => '2026-12-31',
                'requirements' => 'Persyaratan program pengujian.',
                'is_open' => true,
                'published_at' => now(),
                'audience' => 'internal',
            ]);
        }

        $this->assertSame(3, $campus->activePublishedProgramCount());
        $this->assertFalse($campus->canPublishMorePrograms());
    }

    public function test_premium_plan_can_publish_more_than_three_active_programs(): void
    {
        Carbon::setTestNow('2026-12-15 10:00:00');
        $campus = Campus::create([
            'name' => 'Kampus Premium',
            'province' => 'Sumatera Utara',
            'status' => 'uji_coba',
            'trial_ends_at' => '2027-01-31',
        ]);

        foreach (range(1, 4) as $number) {
            $campus->programs()->create([
                'title' => 'Program '.$number,
                'type' => 'magang',
                'description' => 'Deskripsi program untuk pengujian paket.',
                'quota' => 10,
                'deadline' => '2026-12-31',
                'requirements' => 'Persyaratan program pengujian.',
                'is_open' => true,
                'published_at' => now(),
                'audience' => 'internal',
            ]);
        }

        $this->assertSame(4, $campus->activePublishedProgramCount());
        $this->assertTrue($campus->canPublishMorePrograms());
    }

}

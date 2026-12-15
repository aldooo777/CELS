<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campus extends Model
{
    /**
     * Status kampus di CELS:
     * - belum_terdaftar : ada di daftar PTN tapi belum mendaftar
     * - menunggu        : pengajuan sedang diverifikasi Admin CELS
     * - uji_coba        : disetujui, masa uji coba (trial)
     * - berlangganan    : sudah berlangganan
     * - nonaktif        : dinonaktifkan secara manual oleh Admin CELS
     */
    public const STATUS_LABELS = [
        'belum_terdaftar' => 'Belum Terdaftar',
        'menunggu'        => 'Menunggu Verifikasi',
        'uji_coba'        => 'Masa Uji Coba',
        'berlangganan'    => 'Berlangganan',
        'nonaktif'        => 'Nonaktif',
        'gratis'          => 'Paket Gratis',
    ];

    public const TRIAL_DAYS = 90; // target satu periode pendaftaran; sesuaikan dengan kalender kampus

    /** Provinsi yang termasuk cakupan mitra CELS tahap awal. */
    public const SUMATERA_PROVINCES = [
        'Aceh',
        'Sumatera Utara',
        'Sumatera Barat',
        'Riau',
        'Kepulauan Riau',
        'Jambi',
        'Sumatera Selatan',
        'Kepulauan Bangka Belitung',
        'Bengkulu',
        'Lampung',
    ];

    protected $fillable = [
        'name', 'short_name', 'type', 'city', 'province', 'email_domain',
        'is_listed', 'status', 'trial_ends_at', 'trial_used_at', 'subscription_ends_at', 'subscription_plan',
    ];

    protected function casts(): array
    {
        return [
            'is_listed'            => 'boolean',
            'trial_ends_at'        => 'date',
            'trial_used_at'        => 'datetime',
            'subscription_ends_at' => 'date',
            'subscription_plan'   => 'string',
        ];
    }

    public function users(): HasMany        { return $this->hasMany(User::class); }
    public function programs(): HasMany     { return $this->hasMany(Program::class); }
    public function registrations(): HasMany { return $this->hasMany(CampusRegistration::class); }
    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }

    public function students(): HasMany
    {
        return $this->hasMany(User::class)->where('role', User::ROLE_MAHASISWA);
    }

    /** Kampus yang berlokasi di wilayah operasional awal CELS. */
    public function scopeInServiceRegion(Builder $query): Builder
    {
        return $query->whereIn('province', self::SUMATERA_PROVINCES);
    }

    /** Kampus mitra yang sudah disetujui dan berada di wilayah operasional CELS. */
    public function scopeJoined(Builder $query): Builder
    {
        return $query->inServiceRegion()->whereIn('status', ['uji_coba', 'berlangganan', 'gratis']);
    }

    public function isInServiceRegion(): bool
    {
        return in_array($this->province, self::SUMATERA_PROVINCES, true);
    }

    /**
     * Kampus yang sudah disetujui tetap dapat memakai fitur Paket Gratis ketika
     * masa trial atau langganan Premium berakhir. Hanya status nonaktif yang
     * benar-benar memblokir akses.
     */
    public function isActive(): bool
    {
        return in_array($this->status, ['uji_coba', 'berlangganan', 'gratis'], true);
    }

    /** Premium aktif selama trial berlaku atau ada langganan berbayar pada hari ini. */
    public function hasPremiumAccess(): bool
    {
        $today = now()->toDateString();

        if ($this->status === 'uji_coba'
            && $this->trial_ends_at !== null
            && $this->trial_ends_at->toDateString() >= $today) {
            return true;
        }

        // Pembelian saat trial dapat memiliki tanggal mulai di masa depan.
        // Hak Premium otomatis aktif ketika starts_at tercapai tanpa perlu cron.
        $hasSubscriptionRecords = $this->subscriptions()->exists();
        if ($this->subscriptions()
            ->whereIn('status', ['active', 'scheduled'])
            ->whereDate('starts_at', '<=', $today)
            ->whereDate('ends_at', '>=', $today)
            ->exists()) {
            return true;
        }

        // Kompatibilitas hanya untuk data langganan lama yang belum punya baris subscriptions.
        if ($hasSubscriptionRecords) {
            return false;
        }

        return $this->status === 'berlangganan'
            && $this->subscription_plan === 'premium'
            && $this->subscription_ends_at !== null
            && $this->subscription_ends_at->toDateString() >= $today;
    }

    /** Jumlah lowongan aktif yang memakai kuota Paket Gratis. */
    public function activePublishedProgramCount(?int $exceptProgramId = null): int
    {
        return $this->programs()
            ->whereNotNull('published_at')
            ->where('is_open', true)
            ->whereDate('deadline', '>=', now()->toDateString())
            ->when($exceptProgramId, fn ($query) => $query->whereKeyNot($exceptProgramId))
            ->count();
    }

    /** Paket Gratis dibatasi tiga lowongan aktif; Premium tidak dibatasi. */
    public function canPublishMorePrograms(?int $exceptProgramId = null): bool
    {
        return $this->hasPremiumAccess() || $this->activePublishedProgramCount($exceptProgramId) < 3;
    }

    public function effectivePlanLabel(): string
    {
        return $this->hasPremiumAccess() ? 'Premium' : 'Gratis';
    }

    public function statusLabel(): string
    {
        if ($this->status === 'nonaktif') {
            return self::STATUS_LABELS[$this->status];
        }

        if ($this->status === 'uji_coba' && $this->hasPremiumAccess() && $this->trial_ends_at?->toDateString() >= now()->toDateString()) {
            return self::STATUS_LABELS['uji_coba'];
        }

        if ($this->hasPremiumAccess()) {
            return self::STATUS_LABELS['berlangganan'];
        }

        if (in_array($this->status, ['uji_coba', 'berlangganan', 'gratis'], true)) {
            return self::STATUS_LABELS['gratis'];
        }

        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }
}

<?php

namespace App\Http\Controllers\Kampus;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $campus = $request->user()->campus;
        $hasPremium = $campus->hasPremiumAccess();

        $applications = Application::whereHas('program', fn ($q) => $q->where('campus_id', $campus->id));

        // Statistik dashboard merupakan hak Paket Premium. Paket Gratis tetap
        // dapat melihat pendaftaran melalui halaman detail masing-masing program.
        $premiumStats = $hasPremium ? [
            'programCount'    => $campus->programs()->count(),
            'openCount'       => $campus->programs()->available()->count(),
            'newCount'        => (clone $applications)->where('status', Application::STATUS_DIAJUKAN)->count(),
            'approvedCount'   => (clone $applications)->where('status', Application::STATUS_DISETUJUI)->count(),
            'unverifiedCount' => $campus->students()->whereNull('email_verified_at')->count(),
            'verifiedCount'   => $campus->students()->whereNotNull('email_verified_at')->count(),
        ] : [];

        return view('kampus.dashboard', [
            'campus' => $campus,
            'hasPremium' => $hasPremium,
            'premiumStats' => $premiumStats,
            'latest' => (clone $applications)->with('program', 'student')->latest()->take(8)->get(),
            'latestNotifications' => $request->user()->notifications()->latest()->take(5)->get(),
        ]);
    }

    /** Halaman status: menunggu verifikasi / ditolak / masa uji coba habis */
    public function status(Request $request)
    {
        $user = $request->user();

        if ($user->campus?->isActive()) {
            return redirect()->route('kampus.dashboard');
        }

        return view('campus-registration.status', [
            'campus'       => $user->campus,
            'registration' => $user->campusRegistration,
        ]);
    }
}

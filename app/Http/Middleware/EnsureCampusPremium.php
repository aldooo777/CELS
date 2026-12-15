<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi modul khusus Paket Premium pada sisi server.
 * Penyembunyian menu di Blade hanya untuk UX; middleware ini adalah pengaman akses sebenarnya.
 */
class EnsureCampusPremium
{
    public function handle(Request $request, Closure $next): Response
    {
        $campus = $request->user()?->campus;

        if (! $campus || ! $campus->hasPremiumAccess()) {
            return redirect()
                ->route('kampus.billing.index')
                ->with('warning', 'Fitur ini hanya tersedia untuk Paket Premium. Silakan lihat pilihan langganan.');
        }

        return $next($request);
    }
}

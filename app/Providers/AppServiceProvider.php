<?php

namespace App\Providers;

use App\Models\Kunjungan;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        View::composer(['layouts.*', 'components.*', 'kader1.*', 'kader2.*', 'bidan.*'], function ($view) {
            if (! Auth::check()) {
                return;
            }

            $user = Auth::user();
            $activeRole = session('active_role') ?? $user->primaryRoleName();

            $view->with([
                'currentUser' => $user,
                'activeRole' => $activeRole,
                'navCounters' => [
                    'totalPasien' => Pasien::count(),
                    'waitingMeasurementCount' => Kunjungan::where('status', Kunjungan::STATUS_MENUNGGU_PENGUKURAN)->count(),
                    'inMeasurementCount' => Kunjungan::where('status', Kunjungan::STATUS_SEDANG_DIUKUR)->count(),
                    'waitingBidanCount' => Kunjungan::whereIn('status', [
                        Kunjungan::STATUS_MENUNGGU_BIDAN,
                        Kunjungan::STATUS_SEDANG_DITINJAU,
                    ])->count(),
                ],
            ]);
        });
    }
}

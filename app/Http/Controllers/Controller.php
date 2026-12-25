<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Carbon\Carbon;

abstract class Controller
{
    /**
     * Build shared informational overview data (totals, distribution, 4-week chart, recent activities).
     */
    protected function buildDashboardOverviewData(): array
    {
        $today = Carbon::today()->toDateString();

        $allVisits = Kunjungan::with('pasien')
            ->orderByDesc('id_kunjungan')
            ->get();

        $totalVisits = $allVisits->count();
        $balitaCount = $allVisits->where('poli', Kunjungan::POLI_BALITA)->count();
        $ibuHamilCount = $allVisits->where('poli', Kunjungan::POLI_IBU_HAMIL)->count();
        $lansiaCount = $allVisits->where('poli', Kunjungan::POLI_LANSIA)->count();

        $pctBase = max($totalVisits, 1);
        $distribution = [
            'balita' => round(($balitaCount / $pctBase) * 100, 1),
            'ibuHamil' => round(($ibuHamilCount / $pctBase) * 100, 1),
            'lansia' => round(($lansiaCount / $pctBase) * 100, 1),
        ];

        $currentYear = Carbon::today()->year;
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartLabels = [];
        $chartBalita = [];
        $chartIbuHamil = [];
        $chartLansia = [];

        for ($m = 1; $m <= 12; $m++) {
            $monthVisits = $allVisits->filter(function (Kunjungan $k) use ($currentYear, $m) {
                if (! $k->tgl_kunjungan) {
                    return false;
                }
                $tgl = Carbon::parse($k->tgl_kunjungan);

                return $tgl->year === $currentYear && $tgl->month === $m;
            });

            $chartLabels[] = $monthNames[$m - 1];
            $chartBalita[] = $monthVisits->where('poli', Kunjungan::POLI_BALITA)->count();
            $chartIbuHamil[] = $monthVisits->where('poli', Kunjungan::POLI_IBU_HAMIL)->count();
            $chartLansia[] = $monthVisits->where('poli', Kunjungan::POLI_LANSIA)->count();
        }

        return [
            'today' => $today,
            'allVisits' => $allVisits,
            'summaryStats' => [
                'totalKunjungan' => $totalVisits,
                'balita' => $balitaCount,
                'ibuHamil' => $ibuHamilCount,
                'lansia' => $lansiaCount,
            ],
            'distribution' => $distribution,
            'recentActivities' => $allVisits->take(5),
            'chartData' => [
                'labels' => $chartLabels,
                'balita' => $chartBalita,
                'ibuHamil' => $chartIbuHamil,
                'lansia' => $chartLansia,
            ],
        ];
    }
}

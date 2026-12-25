<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pemeriksaan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BidanController extends Controller
{
    public function dashboard(): View
    {
        $overview = $this->buildDashboardOverviewData();
        $allVisits = $overview['allVisits'];

        return view('bidan.dashboard', [
            'today' => $overview['today'],
            'stats' => array_merge($overview['summaryStats'], [
                'menungguBidan' => $allVisits->where('status', Kunjungan::STATUS_MENUNGGU_BIDAN)->count(),
                'sedangDitinjau' => $allVisits->where('status', Kunjungan::STATUS_SEDANG_DITINJAU)->count(),
                'selesaiHariIni' => $allVisits->where('tgl_kunjungan', $overview['today'])
                    ->where('status', Kunjungan::STATUS_SELESAI)->count(),
                'totalSelesai' => $allVisits->where('status', Kunjungan::STATUS_SELESAI)->count(),
            ]),
            'distribution' => $overview['distribution'],
            'recentActivities' => $overview['recentActivities'],
            'chartData' => $overview['chartData'],
        ]);
    }

    public function pemeriksaanIndex(Request $request): View
    {
        $poliFilter = (string) $request->query('poli', 'Semua');
        $statusFilter = (string) $request->query('status', 'Aktif');
        $search = trim((string) $request->query('q', ''));

        $all = Kunjungan::with(['pasien', 'pemeriksaan.balita', 'pemeriksaan.ibuHamil', 'pemeriksaan.lansia'])
            ->whereIn('status', [
                Kunjungan::STATUS_MENUNGGU_BIDAN,
                Kunjungan::STATUS_SEDANG_DITINJAU,
                Kunjungan::STATUS_SELESAI,
            ])
            ->orderByRaw("CASE
                WHEN status = 'Sedang Ditinjau' THEN 0
                WHEN status = 'Menunggu Bidan' THEN 1
                ELSE 2 END")
            ->orderByDesc('id_kunjungan')
            ->get();

        $filtered = $all->filter(function (Kunjungan $item) use ($poliFilter, $statusFilter, $search) {
            if ($poliFilter !== 'Semua' && $item->poli !== $poliFilter) {
                return false;
            }
            if ($statusFilter === 'Aktif') {
                if (! in_array($item->status, [Kunjungan::STATUS_MENUNGGU_BIDAN, Kunjungan::STATUS_SEDANG_DITINJAU], true)) {
                    return false;
                }
            } elseif ($statusFilter !== 'Semua' && $item->status !== $statusFilter) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $nama = mb_strtolower($item->pasien?->nama_pasien ?? '');
                $nik = mb_strtolower($item->pasien?->nik ?? '');
                $antrian = mb_strtolower($item->no_antrian);
                if (! str_contains($nama, $needle) && ! str_contains($nik, $needle) && ! str_contains($antrian, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        return view('bidan.pemeriksaan.index', [
            'kunjungans' => $filtered,
            'poliFilter' => $poliFilter,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'counts' => [
                'menunggu' => $all->where('status', Kunjungan::STATUS_MENUNGGU_BIDAN)->count(),
                'ditinjau' => $all->where('status', Kunjungan::STATUS_SEDANG_DITINJAU)->count(),
                'selesai' => $all->where('status', Kunjungan::STATUS_SELESAI)->count(),
            ],
        ]);
    }

    public function panggilMasuk(int $id): RedirectResponse
    {
        $kunjungan = Kunjungan::findOrFail($id);

        if ($kunjungan->status === Kunjungan::STATUS_MENUNGGU_BIDAN) {
            $kunjungan->update(['status' => Kunjungan::STATUS_SEDANG_DITINJAU]);
        }

        return redirect()
            ->route('bidan.pemeriksaan')
            ->with('play_chime', true)
            ->with('success', "Pasien {$kunjungan->no_antrian} dipanggil masuk untuk peninjauan Bidan.");
    }

    public function pemeriksaanDetail(int $id): View
    {
        $kunjungan = Kunjungan::with([
            'pasien',
            'pemeriksaan.balita',
            'pemeriksaan.ibuHamil',
            'pemeriksaan.lansia',
        ])->findOrFail($id);

        return view('bidan.pemeriksaan.detail', [
            'kunjungan' => $kunjungan,
        ]);
    }

    public function pemeriksaanForm(int $id): View
    {
        $kunjungan = Kunjungan::with([
            'pasien',
            'pemeriksaan.balita',
            'pemeriksaan.ibuHamil',
            'pemeriksaan.lansia',
        ])->findOrFail($id);

        if ($kunjungan->status === Kunjungan::STATUS_MENUNGGU_BIDAN) {
            $kunjungan->update(['status' => Kunjungan::STATUS_SEDANG_DITINJAU]);
        }

        return view('bidan.pemeriksaan.form', [
            'kunjungan' => $kunjungan,
        ]);
    }

    public function pemeriksaanStore(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $action = $request->input('action', 'complete');

        $rules = [
            'action' => ['nullable', Rule::in(['draft', 'complete'])],
            'objek' => ['nullable', 'string'],
        ];

        if ($action === 'complete') {
            $rules['subjektif'] = ['required', 'string'];
            $rules['assessment'] = ['required', 'string'];
            $rules['planning'] = ['required', 'string'];
        } else {
            $rules['subjektif'] = ['nullable', 'string'];
            $rules['assessment'] = ['nullable', 'string'];
            $rules['planning'] = ['nullable', 'string'];
        }

        $validated = $request->validate($rules, [
            'subjektif.required' => 'Bagian Subjektif (S) wajib diisi untuk menyelesaikan pemeriksaan.',
            'assessment.required' => 'Bagian Assessment (A) wajib diisi untuk menyelesaikan pemeriksaan.',
            'planning.required' => 'Bagian Planning (P) wajib diisi untuk menyelesaikan pemeriksaan.',
        ]);

        Pemeriksaan::updateOrCreate(
            ['id_kunjungan' => $kunjungan->id_kunjungan],
            [
                'tgl_pemeriksaan' => $kunjungan->pemeriksaan?->tgl_pemeriksaan ?? Carbon::now(),
                'subjektif' => trim((string) ($validated['subjektif'] ?? '')) ?: null,
                'objek' => trim((string) ($validated['objek'] ?? '')) ?: null,
                'assessment' => trim((string) ($validated['assessment'] ?? '')) ?: null,
                'planning' => trim((string) ($validated['planning'] ?? '')) ?: null,
            ]
        );

        if ($action === 'complete') {
            $kunjungan->update(['status' => Kunjungan::STATUS_SELESAI]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'title' => 'Pemeriksaan Selesai Disimpan!',
                    'message' => "Pemeriksaan klinis SOAP untuk {$kunjungan->no_antrian} berhasil diselesaikan.",
                    'redirect' => route('bidan.pemeriksaan'),
                ]);
            }

            return redirect()
                ->route('bidan.riwayat.detail', ['id' => $kunjungan->id_kunjungan])
                ->with('success', "Pemeriksaan SOAP untuk {$kunjungan->no_antrian} telah selesai disimpan.");
        }

        $kunjungan->update(['status' => Kunjungan::STATUS_SEDANG_DITINJAU]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'title' => 'Draft Berhasil Disimpan!',
                'message' => "Draft catatan SOAP {$kunjungan->no_antrian} berhasil disimpan.",
                'redirect' => route('bidan.pemeriksaan'),
            ]);
        }

        return redirect()
            ->route('bidan.pemeriksaan')
            ->with('success', "Draft catatan SOAP {$kunjungan->no_antrian} berhasil disimpan.");
    }

    public function riwayatIndex(Request $request): View
    {
        $poliFilter = (string) $request->query('poli', 'Semua');
        $search = trim((string) $request->query('q', ''));
        $dateFilter = (string) $request->query('tgl', '');

        $all = Kunjungan::with(['pasien', 'pemeriksaan'])
            ->where('status', Kunjungan::STATUS_SELESAI)
            ->orderByDesc('tgl_kunjungan')
            ->orderByDesc('id_kunjungan')
            ->get();

        $filtered = $all->filter(function (Kunjungan $item) use ($poliFilter, $search, $dateFilter) {
            if ($poliFilter !== 'Semua' && $item->poli !== $poliFilter) {
                return false;
            }
            if ($dateFilter !== '' && Carbon::parse($item->tgl_kunjungan)->toDateString() !== $dateFilter) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $nama = mb_strtolower($item->pasien?->nama_pasien ?? '');
                $nik = mb_strtolower($item->pasien?->nik ?? '');
                $antrian = mb_strtolower($item->no_antrian);
                if (! str_contains($nama, $needle) && ! str_contains($nik, $needle) && ! str_contains($antrian, $needle)) {
                    return false;
                }
            }

            return true;
        })->values();

        return view('bidan.riwayat.index', [
            'kunjungans' => $filtered,
            'poliFilter' => $poliFilter,
            'search' => $search,
            'dateFilter' => $dateFilter,
        ]);
    }

    public function riwayatDetail(int $id): View
    {
        $kunjungan = Kunjungan::with([
            'pasien',
            'pemeriksaan.balita',
            'pemeriksaan.ibuHamil',
            'pemeriksaan.lansia',
        ])->findOrFail($id);

        return view('bidan.riwayat.detail', [
            'kunjungan' => $kunjungan,
        ]);
    }
}

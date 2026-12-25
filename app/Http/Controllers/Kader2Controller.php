<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\Kunjungan;
use App\Models\Lansia;
use App\Models\Pemeriksaan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class Kader2Controller extends Controller
{
    public function dashboard(): View
    {
        $overview = $this->buildDashboardOverviewData();
        $allVisits = $overview['allVisits'];

        return view('kader2.dashboard', [
            'today' => $overview['today'],
            'stats' => array_merge($overview['summaryStats'], [
                'menungguPengukuran' => $allVisits->where('status', Kunjungan::STATUS_MENUNGGU_PENGUKURAN)->count(),
                'sedangDiukur' => $allVisits->where('status', Kunjungan::STATUS_SEDANG_DIUKUR)->count(),
                'menungguBidan' => $allVisits->where('status', Kunjungan::STATUS_MENUNGGU_BIDAN)->count(),
                'selesai' => $allVisits->where('status', Kunjungan::STATUS_SELESAI)->count(),
            ]),
            'distribution' => $overview['distribution'],
            'recentActivities' => $overview['recentActivities'],
            'chartData' => $overview['chartData'],
        ]);
    }

    public function antreanIndex(Request $request): View
    {
        $poliFilter = (string) $request->query('poli', 'Semua');
        $statusFilter = (string) $request->query('status', 'Aktif');
        $search = trim((string) $request->query('q', ''));

        $all = Kunjungan::with(['pasien', 'pemeriksaan'])
            ->orderByRaw("CASE
                WHEN status = 'Sedang Diukur' THEN 0
                WHEN status = 'Menunggu Pengukuran' THEN 1
                WHEN status = 'Menunggu Bidan' THEN 2
                ELSE 3 END")
            ->orderByDesc('id_kunjungan')
            ->get();

        $filtered = $all->filter(function (Kunjungan $item) use ($poliFilter, $statusFilter, $search) {
            if ($poliFilter !== 'Semua' && $item->poli !== $poliFilter) {
                return false;
            }
            if ($statusFilter === 'Aktif') {
                if (! in_array($item->status, [Kunjungan::STATUS_MENUNGGU_PENGUKURAN, Kunjungan::STATUS_SEDANG_DIUKUR], true)) {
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

        return view('kader2.antrean', [
            'kunjungans' => $filtered,
            'poliFilter' => $poliFilter,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'counts' => [
                'menunggu' => $all->where('status', Kunjungan::STATUS_MENUNGGU_PENGUKURAN)->count(),
                'diukur' => $all->where('status', Kunjungan::STATUS_SEDANG_DIUKUR)->count(),
                'teruskan' => $all->where('status', Kunjungan::STATUS_MENUNGGU_BIDAN)->count(),
            ],
        ]);
    }

    public function panggilUkur(int $id): RedirectResponse
    {
        $kunjungan = Kunjungan::findOrFail($id);

        if ($kunjungan->status === Kunjungan::STATUS_MENUNGGU_PENGUKURAN) {
            $kunjungan->update(['status' => Kunjungan::STATUS_SEDANG_DIUKUR]);
        }

        $targetRoute = match ($kunjungan->poli) {
            Kunjungan::POLI_BALITA => 'kader2.pengukuran.balita',
            Kunjungan::POLI_IBU_HAMIL => 'kader2.pengukuran.ibu-hamil',
            default => 'kader2.pengukuran.lansia',
        };

        return redirect()
            ->route($targetRoute, ['kunjunganId' => $kunjungan->id_kunjungan])
            ->with('play_chime', true)
            ->with('success', "Pasien antrean {$kunjungan->no_antrian} dipanggil ke meja pengukuran.");
    }

    public function formBalita(Request $request): View
    {
        $visits = $this->loadPoliQueueVisits(
            Kunjungan::POLI_BALITA,
            'pemeriksaan.balita',
            $request->query('kunjunganId')
        );

        $selected = $this->resolveSelectedVisit($visits, $request->query('kunjunganId'));

        return view('kader2.pengukuran.balita', [
            'visits' => $visits,
            'selectedVisit' => $selected,
        ]);
    }

    public function storeBalita(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungans,id_kunjungan'],
            'berat_badan' => ['required', 'numeric', 'min:0.5', 'max:250'],
            'panjang_badan' => ['required', 'numeric', 'min:20', 'max:220'],
            'tinggi_badan' => ['nullable', 'numeric', 'min:20', 'max:220'],
            'lingkar_kepala' => ['nullable', 'numeric', 'min:20', 'max:80'],
            'sistolik' => ['nullable', 'integer', 'min:40', 'max:250'],
            'diastolik' => ['nullable', 'integer', 'min:20', 'max:180'],
            'suhu_tubuh' => ['nullable', 'numeric', 'min:32', 'max:43'],
            'denyut_nadi' => ['nullable', 'integer', 'min:30', 'max:240'],
            'action' => ['nullable', Rule::in(['draft', 'submit'])],
        ], [
            'id_kunjungan.required' => 'Pilih kunjungan pasien balita terlebih dahulu.',
            'berat_badan.required' => 'Berat badan balita wajib diisi.',
            'panjang_badan.required' => 'Panjang badan balita wajib diisi.',
        ]);

        $kunjungan = Kunjungan::findOrFail($validated['id_kunjungan']);

        $pemeriksaan = Pemeriksaan::updateOrCreate(
            ['id_kunjungan' => $kunjungan->id_kunjungan],
            [
                'tgl_pemeriksaan' => Carbon::now(),
                'tinggi_badan' => $validated['tinggi_badan'] ?? $validated['panjang_badan'],
                'berat_badan' => $validated['berat_badan'],
                'sistolik' => $validated['sistolik'] ?? null,
                'diastolik' => $validated['diastolik'] ?? null,
                'suhu_tubuh' => $validated['suhu_tubuh'] ?? null,
                'denyut_nadi' => $validated['denyut_nadi'] ?? null,
            ]
        );

        Balita::updateOrCreate(
            ['id_pemeriksaan' => $pemeriksaan->id_pemeriksaan],
            [
                'lingkar_kepala' => $validated['lingkar_kepala'] ?? null,
                'panjang_badan' => $validated['panjang_badan'],
            ]
        );

        $sendToBidan = ($validated['action'] ?? 'submit') === 'submit';
        $kunjungan->update([
            'status' => $sendToBidan ? Kunjungan::STATUS_MENUNGGU_BIDAN : Kunjungan::STATUS_SEDANG_DIUKUR,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'title' => 'Pengukuran Berhasil Disimpan!',
                'message' => $sendToBidan
                    ? "Pengukuran balita {$kunjungan->no_antrian} disimpan dan diteruskan ke antrean Bidan."
                    : "Draft pengukuran balita {$kunjungan->no_antrian} berhasil disimpan.",
                'redirect' => route('kader2.antrean'),
            ]);
        }

        return redirect()
            ->route('kader2.antrean')
            ->with('success', $sendToBidan
                ? "Pengukuran balita {$kunjungan->no_antrian} disimpan dan diteruskan ke antrean Bidan."
                : "Draft pengukuran balita {$kunjungan->no_antrian} berhasil disimpan.");
    }

    public function formIbuHamil(Request $request): View
    {
        $visits = $this->loadPoliQueueVisits(
            Kunjungan::POLI_IBU_HAMIL,
            'pemeriksaan.ibuHamil',
            $request->query('kunjunganId')
        );

        $selected = $this->resolveSelectedVisit($visits, $request->query('kunjunganId'));

        return view('kader2.pengukuran.ibu-hamil', [
            'visits' => $visits,
            'selectedVisit' => $selected,
        ]);
    }

    public function storeIbuHamil(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungans,id_kunjungan'],
            'berat_badan' => ['required', 'numeric', 'min:20', 'max:250'],
            'tinggi_badan' => ['required', 'numeric', 'min:100', 'max:220'],
            'lingkar_lengan_atas' => ['required', 'numeric', 'min:10', 'max:60'],
            'usia_kehamilan' => ['nullable', 'integer', 'min:1', 'max:45'],
            'tinggi_fundus_uteri' => ['nullable', 'numeric', 'min:5', 'max:50'],
            'denyut_jantung_janin' => ['nullable', 'integer', 'min:80', 'max:220'],
            'HPHT' => ['nullable', 'date'],
            'HPL' => ['nullable', 'date'],
            'sistolik' => ['nullable', 'integer', 'min:50', 'max:260'],
            'diastolik' => ['nullable', 'integer', 'min:30', 'max:180'],
            'suhu_tubuh' => ['nullable', 'numeric', 'min:32', 'max:43'],
            'denyut_nadi' => ['nullable', 'integer', 'min:30', 'max:220'],
            'action' => ['nullable', Rule::in(['draft', 'submit'])],
        ], [
            'id_kunjungan.required' => 'Pilih kunjungan ibu hamil terlebih dahulu.',
            'berat_badan.required' => 'Berat badan ibu hamil wajib diisi.',
            'tinggi_badan.required' => 'Tinggi badan ibu hamil wajib diisi.',
            'lingkar_lengan_atas.required' => 'Lingkar Lengan Atas (LiLA) wajib diisi.',
        ]);

        $kunjungan = Kunjungan::findOrFail($validated['id_kunjungan']);

        $pemeriksaan = Pemeriksaan::updateOrCreate(
            ['id_kunjungan' => $kunjungan->id_kunjungan],
            [
                'tgl_pemeriksaan' => Carbon::now(),
                'tinggi_badan' => $validated['tinggi_badan'],
                'berat_badan' => $validated['berat_badan'],
                'sistolik' => $validated['sistolik'] ?? null,
                'diastolik' => $validated['diastolik'] ?? null,
                'suhu_tubuh' => $validated['suhu_tubuh'] ?? null,
                'denyut_nadi' => $validated['denyut_nadi'] ?? null,
            ]
        );

        IbuHamil::updateOrCreate(
            ['id_pemeriksaan' => $pemeriksaan->id_pemeriksaan],
            [
                'lingkar_lengan_atas' => $validated['lingkar_lengan_atas'],
                'usia_kehamilan' => $validated['usia_kehamilan'] ?? null,
                'tinggi_fundus_uteri' => $validated['tinggi_fundus_uteri'] ?? null,
                'denyut_jantung_janin' => $validated['denyut_jantung_janin'] ?? null,
                'HPHT' => $validated['HPHT'] ?? null,
                'HPL' => $validated['HPL'] ?? null,
            ]
        );

        $sendToBidan = ($validated['action'] ?? 'submit') === 'submit';
        $kunjungan->update([
            'status' => $sendToBidan ? Kunjungan::STATUS_MENUNGGU_BIDAN : Kunjungan::STATUS_SEDANG_DIUKUR,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'title' => 'Pengukuran Berhasil Disimpan!',
                'message' => $sendToBidan
                    ? "Pengukuran Ibu Hamil {$kunjungan->no_antrian} disimpan dan diteruskan ke antrean Bidan."
                    : "Draft pengukuran Ibu Hamil {$kunjungan->no_antrian} berhasil disimpan.",
                'redirect' => route('kader2.antrean'),
            ]);
        }

        return redirect()
            ->route('kader2.antrean')
            ->with('success', $sendToBidan
                ? "Pengukuran Ibu Hamil {$kunjungan->no_antrian} disimpan dan diteruskan ke antrean Bidan."
                : "Draft pengukuran Ibu Hamil {$kunjungan->no_antrian} berhasil disimpan.");
    }

    public function formLansia(Request $request): View
    {
        $visits = $this->loadPoliQueueVisits(
            Kunjungan::POLI_LANSIA,
            'pemeriksaan.lansia',
            $request->query('kunjunganId')
        );

        $selected = $this->resolveSelectedVisit($visits, $request->query('kunjunganId'));

        return view('kader2.pengukuran.lansia', [
            'visits' => $visits,
            'selectedVisit' => $selected,
        ]);
    }

    public function storeLansia(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'id_kunjungan' => ['required', 'exists:kunjungans,id_kunjungan'],
            'berat_badan' => ['required', 'numeric', 'min:20', 'max:250'],
            'tinggi_badan' => ['required', 'numeric', 'min:100', 'max:220'],
            'sistolik' => ['required', 'integer', 'min:50', 'max:280'],
            'diastolik' => ['required', 'integer', 'min:30', 'max:180'],
            'lingkar_perut' => ['required', 'numeric', 'min:30', 'max:200'],
            'kolesterol' => ['nullable', 'integer', 'min:50', 'max:800'],
            'gula_darah' => ['nullable', 'integer', 'min:20', 'max:900'],
            'suhu_tubuh' => ['nullable', 'numeric', 'min:32', 'max:43'],
            'denyut_nadi' => ['nullable', 'integer', 'min:30', 'max:220'],
            'action' => ['nullable', Rule::in(['draft', 'submit'])],
        ], [
            'id_kunjungan.required' => 'Pilih kunjungan pasien lansia terlebih dahulu.',
            'berat_badan.required' => 'Berat badan lansia wajib diisi.',
            'tinggi_badan.required' => 'Tinggi badan lansia wajib diisi.',
            'sistolik.required' => 'Tekanan darah sistolik wajib diisi.',
            'diastolik.required' => 'Tekanan darah diastolik wajib diisi.',
            'lingkar_perut.required' => 'Lingkar perut lansia wajib diisi.',
        ]);

        $kunjungan = Kunjungan::findOrFail($validated['id_kunjungan']);

        $pemeriksaan = Pemeriksaan::updateOrCreate(
            ['id_kunjungan' => $kunjungan->id_kunjungan],
            [
                'tgl_pemeriksaan' => Carbon::now(),
                'tinggi_badan' => $validated['tinggi_badan'],
                'berat_badan' => $validated['berat_badan'],
                'sistolik' => $validated['sistolik'],
                'diastolik' => $validated['diastolik'],
                'suhu_tubuh' => $validated['suhu_tubuh'] ?? null,
                'denyut_nadi' => $validated['denyut_nadi'] ?? null,
            ]
        );

        Lansia::updateOrCreate(
            ['id_pemeriksaan' => $pemeriksaan->id_pemeriksaan],
            [
                'lingkar_perut' => $validated['lingkar_perut'],
                'kolesterol' => $validated['kolesterol'] ?? null,
                'gula_darah' => $validated['gula_darah'] ?? null,
            ]
        );

        $sendToBidan = ($validated['action'] ?? 'submit') === 'submit';
        $kunjungan->update([
            'status' => $sendToBidan ? Kunjungan::STATUS_MENUNGGU_BIDAN : Kunjungan::STATUS_SEDANG_DIUKUR,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'title' => 'Pengukuran Berhasil Disimpan!',
                'message' => $sendToBidan
                    ? "Pengukuran Lansia {$kunjungan->no_antrian} disimpan dan diteruskan ke antrean Bidan."
                    : "Draft pengukuran Lansia {$kunjungan->no_antrian} berhasil disimpan.",
                'redirect' => route('kader2.antrean'),
            ]);
        }

        return redirect()
            ->route('kader2.antrean')
            ->with('success', $sendToBidan
                ? "Pengukuran Lansia {$kunjungan->no_antrian} disimpan dan diteruskan ke antrean Bidan."
                : "Draft pengukuran Lansia {$kunjungan->no_antrian} berhasil disimpan.");
    }

    private function loadPoliQueueVisits(string $poli, string $relation, mixed $kunjunganId)
    {
        $requestedId = is_numeric($kunjunganId) ? (int) $kunjunganId : null;

        return Kunjungan::with(['pasien', $relation])
            ->where('poli', $poli)
            ->where(function ($q) use ($requestedId) {
                $q->whereIn('status', [
                    Kunjungan::STATUS_MENUNGGU_PENGUKURAN,
                    Kunjungan::STATUS_SEDANG_DIUKUR,
                ]);
                if ($requestedId) {
                    $q->orWhere('id_kunjungan', $requestedId);
                }
            })
            ->orderBy('id_kunjungan')
            ->get();
    }

    private function resolveSelectedVisit($visits, mixed $kunjunganId): ?Kunjungan
    {
        if ($kunjunganId) {
            $match = $visits->firstWhere('id_kunjungan', (int) $kunjunganId);
            if ($match) {
                return $match;
            }
        }

        return $visits->firstWhere('status', Kunjungan::STATUS_SEDANG_DIUKUR)
            ?? $visits->firstWhere('status', Kunjungan::STATUS_MENUNGGU_PENGUKURAN)
            ?? $visits->first();
    }
}

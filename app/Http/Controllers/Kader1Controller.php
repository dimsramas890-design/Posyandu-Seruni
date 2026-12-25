<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pasien;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class Kader1Controller extends Controller
{
    public function dashboard(): View
    {
        $overview = $this->buildDashboardOverviewData();
        $allVisits = $overview['allVisits'];

        return view('kader1.dashboard', [
            'today' => $overview['today'],
            'totalPasien' => Pasien::count(),
            'stats' => array_merge($overview['summaryStats'], [
                'menungguPengukuran' => $allVisits->where('status', Kunjungan::STATUS_MENUNGGU_PENGUKURAN)->count(),
                'sedangDiproses' => $allVisits->whereIn('status', [
                    Kunjungan::STATUS_SEDANG_DIUKUR,
                    Kunjungan::STATUS_MENUNGGU_BIDAN,
                    Kunjungan::STATUS_SEDANG_DITINJAU,
                ])->count(),
                'selesai' => $allVisits->where('status', Kunjungan::STATUS_SELESAI)->count(),
                'batal' => $allVisits->where('status', Kunjungan::STATUS_BATAL)->count(),
            ]),
            'distribution' => $overview['distribution'],
            'recentActivities' => $overview['recentActivities'],
            'chartData' => $overview['chartData'],
        ]);
    }

    public function pasienIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $gender = (string) $request->query('jk', 'Semua');
        $ageFilter = (string) $request->query('umur', 'Semua');

        $query = Pasien::withCount('kunjungans')->orderBy('id_pasien');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pasien', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if (in_array($gender, ['L', 'P'], true)) {
            $query->where('jenis_kelamin', $gender);
        }

        $today = Carbon::today();
        match ($ageFilter) {
            'balita' => $query->whereDate('tgl_lahir', '>', $today->copy()->subYears(6)->toDateString()),
            'anak_remaja' => $query->whereDate('tgl_lahir', '<=', $today->copy()->subYears(6)->toDateString())
                ->whereDate('tgl_lahir', '>', $today->copy()->subYears(18)->toDateString()),
            'dewasa' => $query->whereDate('tgl_lahir', '<=', $today->copy()->subYears(18)->toDateString())
                ->whereDate('tgl_lahir', '>', $today->copy()->subYears(60)->toDateString()),
            'lansia' => $query->whereDate('tgl_lahir', '<=', $today->copy()->subYears(60)->toDateString()),
            default => null,
        };

        return view('kader1.pasien.index', [
            'pasiens' => $query->get(),
            'search' => $search,
            'gender' => $gender,
            'ageFilter' => $ageFilter,
        ]);
    }

    public function pasienCreate(): View
    {
        return view('kader1.pasien.create');
    }

    public function pasienStore(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama_pasien' => ['required', 'string', 'max:120'],
            'nik' => ['required', 'digits:16', 'unique:pasiens,nik'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat' => ['required', 'string'],
        ], [
            'nama_pasien.required' => 'Nama lengkap pasien wajib diisi.',
            'nik.required' => 'Nomor Induk Kependudukan (NIK) wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar pada master data pasien.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tgl_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tgl_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi tanggal hari ini.',
            'alamat.required' => 'Alamat lengkap domisili wajib diisi.',
        ]);

        $pasien = Pasien::create($validated);

        if ($request->wantsJson()) {
            $isVisit = $request->input('after_save') === 'register_visit';
            return response()->json([
                'success' => true,
                'title' => 'Data Pasien Berhasil Disimpan!',
                'message' => "Data pasien {$pasien->nama_pasien} berhasil tersimpan ke sistem.",
                'redirect' => $isVisit
                    ? route('kader1.kunjungan', ['pasienId' => $pasien->id_pasien])
                    : route('kader1.pasien'),
            ]);
        }

        if ($request->input('after_save') === 'register_visit') {
            return redirect()
                ->route('kader1.kunjungan', ['pasienId' => $pasien->id_pasien])
                ->with('success', "Pasien {$pasien->nama_pasien} berhasil disimpan. Lanjutkan pendaftaran kunjungan hari ini.");
        }

        return redirect()
            ->route('kader1.pasien')
            ->with('success', "Data pasien {$pasien->nama_pasien} berhasil disimpan.");
    }

    public function pasienEdit(int $id): View
    {
        $pasien = Pasien::findOrFail($id);

        return view('kader1.pasien.edit', [
            'pasien' => $pasien,
        ]);
    }

    public function pasienUpdate(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $pasien = Pasien::findOrFail($id);

        $validated = $request->validate([
            'nama_pasien' => ['required', 'string', 'max:120'],
            'nik' => ['required', 'digits:16', Rule::unique('pasiens', 'nik')->ignore($pasien->id_pasien, 'id_pasien')],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat' => ['required', 'string'],
        ], [
            'nama_pasien.required' => 'Nama lengkap pasien wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK tersebut sudah digunakan pasien lain.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tgl_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tgl_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi tanggal hari ini.',
            'alamat.required' => 'Alamat domisili wajib diisi.',
        ]);

        $pasien->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'title' => 'Perubahan Berhasil Disimpan!',
                'message' => "Biodata {$pasien->nama_pasien} berhasil diperbarui.",
                'redirect' => route('kader1.pasien'),
            ]);
        }

        return redirect()
            ->route('kader1.pasien')
            ->with('success', "Perubahan biodata {$pasien->nama_pasien} berhasil disimpan.");
    }

    public function pasienDestroy(int $id): RedirectResponse
    {
        $pasien = Pasien::findOrFail($id);
        $nama = $pasien->nama_pasien;
        $pasien->delete();

        return redirect()
            ->route('kader1.pasien')
            ->with('success', "Data pasien {$nama} beserta riwayat terkait berhasil dihapus.");
    }

    public function kunjunganIndex(Request $request): View
    {
        $today = Carbon::today()->toDateString();
        $pasiens = Pasien::orderBy('nama_pasien')->get();
        $selectedPasienId = $request->query('pasienId') ? (int) $request->query('pasienId') : null;
        $selectedPoli = 'Balita';

        if ($selectedPasienId) {
            $match = $pasiens->firstWhere('id_pasien', $selectedPasienId);
            if ($match) {
                $age = Carbon::parse($match->tgl_lahir)->age;
                if ($age <= 5) {
                    $selectedPoli = Kunjungan::POLI_BALITA;
                } elseif ($age >= 55) {
                    $selectedPoli = Kunjungan::POLI_LANSIA;
                } elseif ($match->jenis_kelamin === 'P') {
                    $selectedPoli = Kunjungan::POLI_IBU_HAMIL;
                }
            }
        }

        // Hitung pratinjau nomor antrean berikutnya per poli untuk hari ini
        $nextQueues = [];
        foreach ([Kunjungan::POLI_BALITA, Kunjungan::POLI_IBU_HAMIL, Kunjungan::POLI_LANSIA] as $poli) {
            $nextQueues[$poli] = $this->generateNoAntrean($poli, $today);
        }

        $ticketKunjungan = null;
        if (session('created_kunjungan_id')) {
            $ticketKunjungan = Kunjungan::with('pasien')->find(session('created_kunjungan_id'));
        }

        return view('kader1.kunjungan', [
            'today' => $today,
            'pasiens' => $pasiens,
            'selectedPasienId' => $selectedPasienId,
            'selectedPoli' => $selectedPoli,
            'nextQueues' => $nextQueues,
            'ticketKunjungan' => $ticketKunjungan,
        ]);
    }

    public function kunjunganStore(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'id_pasien' => ['required', 'exists:pasiens,id_pasien'],
            'poli' => ['required', Rule::in([
                Kunjungan::POLI_BALITA,
                Kunjungan::POLI_IBU_HAMIL,
                Kunjungan::POLI_LANSIA,
            ])],
            'tgl_kunjungan' => ['nullable', 'date'],
        ], [
            'id_pasien.required' => 'Silakan pilih pasien terlebih dahulu.',
            'id_pasien.exists' => 'Data pasien tidak ditemukan.',
            'poli.required' => 'Poli layanan posyandu wajib dipilih.',
        ]);

        $tgl = $validated['tgl_kunjungan'] ?: Carbon::today()->toDateString();
        $noAntrian = $this->generateNoAntrean($validated['poli'], $tgl);

        $kunjungan = Kunjungan::create([
            'id_pasien' => $validated['id_pasien'],
            'tgl_kunjungan' => $tgl,
            'poli' => $validated['poli'],
            'no_antrian' => $noAntrian,
            'status' => Kunjungan::STATUS_MENUNGGU_PENGUKURAN,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'title' => 'Pendaftaran Berhasil Disimpan!',
                'message' => "Tiket antrean {$noAntrian} berhasil diterbitkan.",
                'redirect' => route('kader1.antrean'),
            ]);
        }

        return redirect()
            ->route('kader1.kunjungan')
            ->with('created_kunjungan_id', $kunjungan->id_kunjungan)
            ->with('success', "Tiket antrean {$noAntrian} berhasil diterbitkan.");
    }

    public function antreanIndex(Request $request): View
    {
        $today = Carbon::today()->toDateString();
        $dateFilter = (string) $request->query('tgl', $today);
        $poliFilter = (string) $request->query('poli', 'Semua');
        $statusFilter = (string) $request->query('status', 'Semua');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = Kunjungan::with('pasien')->orderByDesc('id_kunjungan');
        if ($dateFilter !== '' && $dateFilter !== 'semua') {
            $baseQuery->whereDate('tgl_kunjungan', $dateFilter);
        }

        $allForDate = $baseQuery->get();

        $filtered = $allForDate->filter(function (Kunjungan $item) use ($poliFilter, $statusFilter, $search) {
            if ($poliFilter !== 'Semua' && $item->poli !== $poliFilter) {
                return false;
            }
            if ($statusFilter !== 'Semua' && $item->status !== $statusFilter) {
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

        return view('kader1.antrean', [
            'today' => $today,
            'dateFilter' => $dateFilter,
            'poliFilter' => $poliFilter,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'kunjungans' => $filtered,
            'counts' => [
                'total' => $allForDate->count(),
                'menunggu' => $allForDate->where('status', Kunjungan::STATUS_MENUNGGU_PENGUKURAN)->count(),
                'proses' => $allForDate->whereIn('status', [
                    Kunjungan::STATUS_SEDANG_DIUKUR,
                    Kunjungan::STATUS_MENUNGGU_BIDAN,
                    Kunjungan::STATUS_SEDANG_DITINJAU,
                ])->count(),
                'selesai' => $allForDate->where('status', Kunjungan::STATUS_SELESAI)->count(),
                'batal' => $allForDate->where('status', Kunjungan::STATUS_BATAL)->count(),
            ],
        ]);
    }

    public function antreanUpdateStatus(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $kunjungan = Kunjungan::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Kunjungan::STATUS_MENUNGGU_PENGUKURAN,
                Kunjungan::STATUS_SEDANG_DIUKUR,
                Kunjungan::STATUS_BATAL,
            ])],
        ]);

        $kunjungan->update(['status' => $validated['status']]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'status' => $kunjungan->status,
            ]);
        }

        return back()->with('success', "Status antrean {$kunjungan->no_antrian} diperbarui menjadi {$kunjungan->status}.");
    }

    private function generateNoAntrean(string $poli, string $dateStr): string
    {
        $prefix = match ($poli) {
            Kunjungan::POLI_BALITA => 'BLT',
            Kunjungan::POLI_IBU_HAMIL => 'BML',
            default => 'LNS',
        };

        $count = Kunjungan::whereDate('tgl_kunjungan', $dateStr)
            ->where('poli', $poli)
            ->count();

        return sprintf('%s-%03d', $prefix, $count + 1);
    }
}

@extends('layouts.app')

@section('title', 'Antrean Pengukuran — PosyanduCare')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">
                Pos 2: Penimbangan &amp; Pengukuran
            </span>
            <h1 class="text-2xl font-extrabold text-[#0B2B5C] tracking-tight mt-0.5">
                Daftar Antrean Pengukuran
            </h1>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('kader2.antrean') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs space-y-3">
        <div class="flex flex-col lg:flex-row gap-3 items-center justify-between">
            <div class="relative w-full lg:w-80">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari no. antrean atau nama pasien..."
                    class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-[13px] focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50/50"
                >
            </div>

            <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto">
                <select name="poli" onchange="this.form.submit()" class="px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50 text-slate-700">
                    <option value="Semua" {{ $poliFilter === 'Semua' ? 'selected' : '' }}>Semua Poli Layanan</option>
                    <option value="Balita" {{ $poliFilter === 'Balita' ? 'selected' : '' }}>Poli Balita</option>
                    <option value="Ibu Hamil" {{ $poliFilter === 'Ibu Hamil' ? 'selected' : '' }}>Poli Ibu Hamil</option>
                    <option value="Lansia" {{ $poliFilter === 'Lansia' ? 'selected' : '' }}>Poli Lansia</option>
                </select>

                <select name="status" onchange="this.form.submit()" class="px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50 text-slate-700">
                    <option value="Aktif" {{ $statusFilter === 'Aktif' ? 'selected' : '' }}>Aktif di Pos 2 ({{ $counts['menunggu'] + $counts['diukur'] }})</option>
                    <option value="Semua" {{ $statusFilter === 'Semua' ? 'selected' : '' }}>Semua Status</option>
                    <option value="Menunggu Pengukuran" {{ $statusFilter === 'Menunggu Pengukuran' ? 'selected' : '' }}>Menunggu Pengukuran ({{ $counts['menunggu'] }})</option>
                    <option value="Sedang Diukur" {{ $statusFilter === 'Sedang Diukur' ? 'selected' : '' }}>Sedang Diukur ({{ $counts['diukur'] }})</option>
                    <option value="Menunggu Bidan" {{ $statusFilter === 'Menunggu Bidan' ? 'selected' : '' }}>Menunggu Bidan ({{ $counts['teruskan'] }})</option>
                    <option value="Selesai" {{ $statusFilter === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>

                <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">
                    Cari
                </button>
            </div>
        </div>
    </form>

    {{-- Table Data --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-semibold text-slate-500 uppercase">
                        <th class="py-3 px-4">No. Antrean</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">Kategori Poli</th>
                        <th class="py-3 px-4">Status Pengukuran</th>
                        <th class="py-3 px-4">Data Fisik Terisi</th>
                        <th class="py-3 px-4 text-right">Aksi Operasional</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @forelse ($kunjungans as $k)
                        @php
                            $pem = $k->pemeriksaan;
                            $hasMeasurement = $pem && ($pem->berat_badan !== null || $pem->tinggi_badan !== null);
                            $isMeasuring = in_array($k->status, ['Menunggu Pengukuran', 'Sedang Diukur'], true);
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-[#0B2B5C]">{{ $k->no_antrian }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                <div>{{ $k->pasien?->nama_pasien ?? 'Pasien #' . $k->id_pasien }}</div>
                                <div class="text-xs text-slate-500 font-mono">NIK: {{ $k->pasien?->nik }} • {{ $k->tgl_kunjungan }}</div>
                            </td>
                            <td class="py-3 px-4">@include('components.poli-badge', ['poli' => $k->poli])</td>
                            <td class="py-3 px-4">@include('components.status-badge', ['status' => $k->status, 'size' => 'sm'])</td>
                            <td class="py-3 px-4">
                                @if ($hasMeasurement)
                                    <div class="text-[11px] text-sky-600 font-medium flex items-center gap-1">
                                        <i data-lucide="circle-check" class="w-3.5 h-3.5"></i>
                                        <span>TB: {{ $pem->tinggi_badan ?? '-' }} cm, BB: {{ $pem->berat_badan ?? '-' }} kg</span>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-500 italic">Belum diinput</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        onclick="announcePatient({{ $k->id_kunjungan }}, {{ json_encode($k->no_antrian) }}, {{ json_encode($k->pasien?->nama_pasien ?? '-') }})"
                                        class="p-1.5 text-slate-700 hover:bg-slate-100 rounded-md border border-slate-200 text-xs inline-flex items-center gap-1 font-medium cursor-pointer"
                                    >
                                        <i data-lucide="volume-2" class="w-3.5 h-3.5"></i>
                                        <span>Panggil</span>
                                    </button>

                                    <form method="POST" action="{{ route('kader2.antrean.panggil', ['id' => $k->id_kunjungan]) }}" onsubmit="if(window.playClinicChime) window.playClinicChime();">
                                        @csrf
                                        @if ($isMeasuring)
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold cursor-pointer">
                                                <i data-lucide="play-circle" class="w-3.5 h-3.5"></i>
                                                <span>Input Fisik</span>
                                            </button>
                                        @else
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                <span>Edit Fisik</span>
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ditemukan data antrean pengukuran pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Audio Announcement Modal --}}
<div id="callingModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Panggilan Pasien ke Meja Pengukuran</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pemberitahuan audio chime dan visual nomor antrean.</p>
            </div>
            <button type="button" onclick="closeCallingModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-6 space-y-4 text-center">
            <div class="p-6 bg-sky-50 rounded-2xl border border-sky-200">
                <i data-lucide="volume-2" class="w-12 h-12 text-sky-600 mx-auto animate-bounce mb-2"></i>
                <p class="text-xs uppercase font-bold text-[#0B2B5C]">Panggilan Nomor Antrean</p>
                <div id="callNo" class="text-4xl font-extrabold font-mono text-emerald-950 my-1">-</div>
                <p id="callNama" class="text-base font-bold text-slate-800">-</p>
                <p class="text-xs text-slate-600 mt-1">Silakan menuju Meja Pengukuran (Kader 2)</p>
            </div>

            <div class="flex justify-center gap-2 pt-2">
                <button type="button" onclick="if(window.playClinicChime) window.playClinicChime();" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i data-lucide="volume-2" class="w-4 h-4"></i>
                    <span>Bunyikan Lagi</span>
                </button>
                <form id="proceedMeasureForm" method="POST" action="#">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold">
                        Mulai Input Data Pengukuran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const PANGGIL_BASE = "{{ url('/kader2/antrean') }}";

    function announcePatient(id, no, nama) {
        if (window.playClinicChime) window.playClinicChime();
        document.getElementById('callNo').textContent = no;
        document.getElementById('callNama').textContent = nama;
        document.getElementById('proceedMeasureForm').action = PANGGIL_BASE + '/' + id + '/panggil';
        const modal = document.getElementById('callingModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCallingModal() {
        const modal = document.getElementById('callingModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush

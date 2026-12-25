@extends('layouts.app')

@section('title', 'Riwayat Pemeriksaan — PosyanduCare')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">
                Arsip Rekam Medis Posyandu
            </span>
            <h1 class="text-2xl font-extrabold text-[#0B2B5C] tracking-tight mt-0.5">
                Riwayat Pemeriksaan Selesai
            </h1>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('bidan.riwayat') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs space-y-3">
        <div class="flex flex-col lg:flex-row gap-3 items-center justify-between">
            <div class="relative w-full lg:w-80">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama pasien, NIK, atau no. antrean..."
                    class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-[13px] focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50/50"
                >
            </div>

            <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto">
                <input
                    type="date"
                    name="tgl"
                    value="{{ $dateFilter }}"
                    onchange="this.form.submit()"
                    class="px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50"
                >

                @if ($dateFilter)
                    <a href="{{ route('bidan.riwayat', ['poli' => $poliFilter, 'q' => $search]) }}" class="text-xs text-slate-500 hover:text-slate-800 underline">
                        Reset Tgl
                    </a>
                @endif

                <select name="poli" onchange="this.form.submit()" class="px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50 text-slate-700">
                    <option value="Semua" {{ $poliFilter === 'Semua' ? 'selected' : '' }}>Semua Poli Layanan</option>
                    <option value="Balita" {{ $poliFilter === 'Balita' ? 'selected' : '' }}>Poli Balita</option>
                    <option value="Ibu Hamil" {{ $poliFilter === 'Ibu Hamil' ? 'selected' : '' }}>Poli Ibu Hamil</option>
                    <option value="Lansia" {{ $poliFilter === 'Lansia' ? 'selected' : '' }}>Poli Lansia</option>
                </select>

                <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">
                    Cari
                </button>

                <span class="text-xs text-slate-500 ml-1">
                    Total Riwayat: <strong>{{ $kunjungans->count() }}</strong> Rekam
                </span>
            </div>
        </div>
    </form>

    {{-- Table Data --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-semibold text-slate-500 uppercase whitespace-nowrap">
                        <th class="py-3 px-4">Tgl Kunjungan</th>
                        <th class="py-3 px-4">No. Antrean</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">Poli</th>
                        <th class="py-3 px-4">Pengukuran Fisik</th>
                        <th class="py-3 px-4">Asesmen / Diagnosa Bidan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @forelse ($kunjungans as $k)
                        @php $pem = $k->pemeriksaan; @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono text-xs text-slate-600 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                                    <span>{{ $k->tgl_kunjungan }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-[#0B2B5C] whitespace-nowrap">{{ $k->no_antrian }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                <div class="whitespace-nowrap">{{ $k->pasien?->nama_pasien }}</div>
                                <div class="text-xs text-slate-500 font-mono whitespace-nowrap mt-0.5">NIK: {{ $k->pasien?->nik }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">@include('components.poli-badge', ['poli' => $k->poli])</td>
                            <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">
                                <div>
                                    <span>BB: <strong>{{ $pem?->berat_badan ?? '-' }} kg</strong></span>
                                    <span class="mx-1 text-slate-300">•</span>
                                    <span>TB: <strong>{{ $pem?->tinggi_badan ?? '-' }} cm</strong></span>
                                </div>
                                @if ($pem?->sistolik)
                                    <div class="mt-0.5 text-slate-500">TD: {{ $pem->sistolik }}/{{ $pem->diastolik }} mmHg</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 max-w-xs truncate text-slate-700 font-medium">
                                {!! $pem?->assessment ? e($pem->assessment) : '<span class="italic text-slate-400">Pemeriksaan selesai</span>' !!}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <a
                                    href="{{ route('bidan.riwayat.detail', ['id' => $k->id_kunjungan]) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-sky-200 text-sky-600 hover:bg-sky-50 text-xs font-semibold whitespace-nowrap transition-colors"
                                >
                                    <i data-lucide="eye" class="w-3.5 h-3.5 shrink-0"></i>
                                    <span>Lihat Resume</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Belum ada riwayat pemeriksaan selesai yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

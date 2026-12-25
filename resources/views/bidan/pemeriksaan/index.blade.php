@extends('layouts.app')

@section('title', 'Daftar Pemeriksaan Bidan — PosyanduCare')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">
                Meja 3: Layanan Klinis Kebidanan
            </span>
            <h1 class="text-2xl font-extrabold text-[#0B2B5C] tracking-tight mt-0.5">
                Daftar Pemeriksaan Bidan
            </h1>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('bidan.pemeriksaan') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs space-y-3">
        <div class="flex flex-col lg:flex-row gap-3 items-center justify-between">
            <div class="relative w-full lg:w-80">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari no. antrean, nama pasien, NIK..."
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
                    <option value="Aktif" {{ $statusFilter === 'Aktif' ? 'selected' : '' }}>Antrean Bidan Aktif ({{ $counts['menunggu'] + $counts['ditinjau'] }})</option>
                    <option value="Semua" {{ $statusFilter === 'Semua' ? 'selected' : '' }}>Semua Status</option>
                    <option value="Menunggu Bidan" {{ $statusFilter === 'Menunggu Bidan' ? 'selected' : '' }}>Menunggu Bidan ({{ $counts['menunggu'] }})</option>
                    <option value="Sedang Ditinjau" {{ $statusFilter === 'Sedang Ditinjau' ? 'selected' : '' }}>Sedang Ditinjau ({{ $counts['ditinjau'] }})</option>
                    <option value="Selesai" {{ $statusFilter === 'Selesai' ? 'selected' : '' }}>Selesai ({{ $counts['selesai'] }})</option>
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
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-semibold text-slate-500 uppercase whitespace-nowrap">
                        <th class="py-3 px-4">No. Antrean</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">Poli</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Hasil Pengukuran Fisik</th>
                        <th class="py-3 px-4">Status Catatan SOAP</th>
                        <th class="py-3 px-4 text-right">Aksi Bidan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @forelse ($kunjungans as $k)
                        @php
                            $pem = $k->pemeriksaan;
                            $hasSoap = $pem && ($pem->assessment !== null || $pem->subjektif !== null);
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-[#0B2B5C] whitespace-nowrap">{{ $k->no_antrian }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                <div class="whitespace-nowrap">{{ $k->pasien?->nama_pasien }}</div>
                                <div class="text-xs text-slate-500 font-mono whitespace-nowrap mt-0.5">NIK: {{ $k->pasien?->nik }} • {{ $k->tgl_kunjungan }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">@include('components.poli-badge', ['poli' => $k->poli])</td>
                            <td class="py-3 px-4 whitespace-nowrap">@include('components.status-badge', ['status' => $k->status, 'size' => 'sm'])</td>
                            <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">
                                @if ($pem)
                                    <div>
                                        BB: <strong>{{ $pem->berat_badan ?? '-' }} kg</strong>
                                        <span class="mx-1 text-slate-300">•</span>
                                        TB: <strong>{{ $pem->tinggi_badan ?? '-' }} cm</strong>
                                    </div>
                                    @if ($pem->sistolik)
                                        <div class="mt-0.5 text-slate-500">TD: {{ $pem->sistolik }}/{{ $pem->diastolik }} mmHg</div>
                                    @endif
                                @else
                                    <span class="text-slate-400 italic">Belum diukur</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if ($hasSoap)
                                    <span class="inline-flex items-center gap-1 text-xs text-sky-600 font-semibold bg-sky-50 px-2.5 py-0.5 rounded-md border border-sky-200 whitespace-nowrap">
                                        <i data-lucide="circle-check" class="w-3.5 h-3.5 shrink-0"></i>
                                        <span>SOAP Terisi</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-xs text-amber-700 font-semibold bg-amber-50 px-2.5 py-0.5 rounded-md border border-amber-200 whitespace-nowrap">
                                        <span>Menunggu SOAP</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($k->status === 'Menunggu Bidan')
                                        <form method="POST" action="{{ route('bidan.pemeriksaan.panggil', ['id' => $k->id_kunjungan]) }}" onsubmit="if(window.playClinicChime) window.playClinicChime();">
                                            @csrf
                                            <button type="submit" title="Panggil Masuk" class="px-2.5 py-1.5 text-slate-700 hover:bg-slate-100 rounded-lg border border-slate-200 text-xs inline-flex items-center gap-1.5 font-medium whitespace-nowrap cursor-pointer">
                                                <i data-lucide="volume-2" class="w-3.5 h-3.5 shrink-0"></i>
                                                <span>Panggil</span>
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('bidan.pemeriksaan.detail', ['id' => $k->id_kunjungan]) }}" class="px-2.5 py-1.5 text-slate-700 hover:bg-slate-100 rounded-lg border border-slate-200 text-xs inline-flex items-center gap-1.5 font-medium whitespace-nowrap">
                                        <i data-lucide="eye" class="w-3.5 h-3.5 shrink-0"></i>
                                        <span>Detail</span>
                                    </a>
                                    <a href="{{ route('bidan.pemeriksaan.form', ['id' => $k->id_kunjungan]) }}" class="px-3 py-1.5 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold inline-flex items-center gap-1.5 whitespace-nowrap">
                                        <i data-lucide="file-pen-line" class="w-3.5 h-3.5 shrink-0"></i>
                                        <span>{{ $k->status === 'Selesai' ? 'Edit SOAP' : 'Periksa' }}</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Tidak ditemukan antrean pemeriksaan yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

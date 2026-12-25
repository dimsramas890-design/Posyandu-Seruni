@extends('layouts.app')

@section('title', 'Detail Pemeriksaan — PosyanduCare')

@section('content')
@php
    $pasien = $kunjungan->pasien;
    $pemeriksaan = $kunjungan->pemeriksaan;
    $balita = $pemeriksaan?->balita;
    $ibuHamil = $pemeriksaan?->ibuHamil;
    $lansia = $pemeriksaan?->lansia;
@endphp

<div class="w-full space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200 no-print">
        <div class="flex items-center gap-3">
            <a href="{{ route('bidan.pemeriksaan') }}" class="p-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">
                        Tinjauan Data Klinis
                    </span>
                    @include('components.status-badge', ['status' => $kunjungan->status, 'size' => 'sm'])
                </div>
                <h1 class="text-xl font-bold text-slate-800 tracking-tight">
                    Detail Pemeriksaan #{{ $kunjungan->no_antrian }} — {{ $pasien?->nama_pasien }}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                onclick="window.print()"
                class="px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 border border-slate-200 rounded-lg inline-flex items-center gap-1.5 transition-colors cursor-pointer"
            >
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak Resume</span>
            </button>
            <a href="{{ route('bidan.pemeriksaan.form', ['id' => $kunjungan->id_kunjungan]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold shadow-sm">
                <i data-lucide="file-pen-line" class="w-4 h-4"></i>
                <span>{{ $kunjungan->status === 'Selesai' ? 'Edit Catatan SOAP' : 'Mulai / Lanjutkan SOAP' }}</span>
            </a>
        </div>
    </div>

    {{-- Demographic & Visit Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-1">Data Pasien</span>
            <h2 class="text-base font-bold text-slate-900">{{ $pasien?->nama_pasien }}</h2>
            <p class="text-xs text-slate-600 font-mono mt-0.5">NIK: {{ $pasien?->nik }}</p>
            <div class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Tgl Lahir: {{ $pasien?->tgl_lahir }} ({{ $pasien?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }})</span>
            </div>
        </div>

        <div>
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-1">Alamat Domisili</span>
            <div class="text-xs text-slate-700 flex items-start gap-1.5">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5"></i>
                <span>{{ $pasien?->alamat }}</span>
            </div>
        </div>

        <div>
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block mb-1">Kunjungan Posyandu</span>
            <div class="flex items-center gap-2 mb-1">
                @include('components.poli-badge', ['poli' => $kunjungan->poli])
            </div>
            <p class="text-xs text-slate-600 flex items-center gap-1">
                <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Tanggal: {{ $kunjungan->tgl_kunjungan }}</span>
            </p>
        </div>
    </div>

    {{-- Measurements Grid --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
        <div class="border-b border-slate-100 pb-2 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="activity" class="w-4 h-4 text-sky-600"></i>
                <h3 class="text-sm font-bold text-slate-800">
                    Hasil Pengukuran Fisik Umum (Tabel: PEMERIKSAAN)
                </h3>
            </div>
            <span class="text-xs text-slate-500 font-medium">Input oleh: Kader 2</span>
        </div>

        @if ($pemeriksaan)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 text-center">
                    <span class="text-xs text-slate-500 uppercase font-semibold">Tinggi Badan</span>
                    <p class="text-base font-bold text-slate-800 font-mono mt-0.5">
                        {{ $pemeriksaan->tinggi_badan !== null ? $pemeriksaan->tinggi_badan . ' cm' : '-' }}
                    </p>
                </div>

                <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 text-center">
                    <span class="text-xs text-slate-500 uppercase font-semibold">Berat Badan</span>
                    <p class="text-base font-bold text-slate-800 font-mono mt-0.5">
                        {{ $pemeriksaan->berat_badan !== null ? $pemeriksaan->berat_badan . ' kg' : '-' }}
                    </p>
                </div>

                <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 text-center">
                    <span class="text-xs text-slate-500 uppercase font-semibold">Tekanan Darah</span>
                    <p class="text-base font-bold text-slate-800 font-mono mt-0.5">
                        {{ $pemeriksaan->sistolik ? "{$pemeriksaan->sistolik}/{$pemeriksaan->diastolik}" : '-' }}
                    </p>
                    <span class="text-xs text-slate-500">mmHg</span>
                </div>

                <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 text-center">
                    <span class="text-xs text-slate-500 uppercase font-semibold">Suhu Tubuh</span>
                    <p class="text-base font-bold text-slate-800 font-mono mt-0.5">
                        {{ $pemeriksaan->suhu_tubuh !== null ? $pemeriksaan->suhu_tubuh . ' °C' : '-' }}
                    </p>
                </div>

                <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 text-center">
                    <span class="text-xs text-slate-500 uppercase font-semibold">Denyut Nadi</span>
                    <p class="text-base font-bold text-slate-800 font-mono mt-0.5">
                        {{ $pemeriksaan->denyut_nadi !== null ? $pemeriksaan->denyut_nadi . ' x/m' : '-' }}
                    </p>
                </div>

                <div class="p-3 rounded-lg bg-sky-50/50 border border-sky-100 text-center">
                    <span class="text-[10px] text-[#0B2B5C] uppercase font-semibold">Tanggal Ukur</span>
                    <p class="text-[11px] font-semibold text-[#0B2B5C] mt-1">
                        {{ $pemeriksaan->tgl_pemeriksaan ? \Carbon\Carbon::parse($pemeriksaan->tgl_pemeriksaan)->format('d/m/Y') : '-' }}
                    </p>
                </div>
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Belum ada catatan pengukuran umum.</p>
        @endif
    </div>

    {{-- Specific Measurements Section --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
        <div class="border-b border-slate-100 pb-2 flex items-center justify-between">
            <div class="flex items-center gap-2">
                @if ($kunjungan->poli === 'Balita')
                    <i data-lucide="baby" class="w-4 h-4 text-sky-600"></i>
                @elseif ($kunjungan->poli === 'Ibu Hamil')
                    <i data-lucide="heart-handshake" class="w-4 h-4 text-pink-700"></i>
                @else
                    <i data-lucide="user-check" class="w-4 h-4 text-indigo-700"></i>
                @endif
                <h3 class="text-sm font-bold text-slate-800">
                    Hasil Pengukuran Spesifik Kategori (Tabel: {{ $kunjungan->poli === 'Balita' ? 'BALITA' : ($kunjungan->poli === 'Ibu Hamil' ? 'IBU_HAMIL' : 'LANSIA') }})
                </h3>
            </div>
        </div>

        @if ($kunjungan->poli === 'Balita' && $balita)
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div class="p-3.5 rounded-lg border border-sky-100 bg-sky-50/40">
                    <span class="text-xs text-[#0B2B5C] font-medium">Panjang Badan Balita:</span>
                    <p class="text-lg font-bold font-mono text-emerald-950 mt-1">{{ $balita->panjang_badan ?? '-' }} cm</p>
                </div>
                <div class="p-3.5 rounded-lg border border-sky-100 bg-sky-50/40">
                    <span class="text-xs text-[#0B2B5C] font-medium">Lingkar Kepala:</span>
                    <p class="text-lg font-bold font-mono text-emerald-950 mt-1">{{ $balita->lingkar_kepala ?? '-' }} cm</p>
                </div>
            </div>
        @elseif ($kunjungan->poli === 'Ibu Hamil' && $ibuHamil)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/40 text-center">
                    <span class="text-[10px] text-pink-800 uppercase font-semibold">LiLA</span>
                    <p class="text-base font-bold text-pink-950 font-mono mt-0.5">{{ $ibuHamil->lingkar_lengan_atas ?? '-' }} cm</p>
                </div>
                <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/40 text-center">
                    <span class="text-[10px] text-pink-800 uppercase font-semibold">Usia Hamil</span>
                    <p class="text-base font-bold text-pink-950 font-mono mt-0.5">{{ $ibuHamil->usia_kehamilan ?? '-' }} mg</p>
                </div>
                <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/40 text-center">
                    <span class="text-[10px] text-pink-800 uppercase font-semibold">TFU</span>
                    <p class="text-base font-bold text-pink-950 font-mono mt-0.5">{{ $ibuHamil->tinggi_fundus_uteri ?? '-' }} cm</p>
                </div>
                <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/40 text-center">
                    <span class="text-[10px] text-pink-800 uppercase font-semibold">DJJ</span>
                    <p class="text-base font-bold text-pink-950 font-mono mt-0.5">{{ $ibuHamil->denyut_jantung_janin ?? '-' }} dpm</p>
                </div>
                <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/40 text-center">
                    <span class="text-[10px] text-pink-800 uppercase font-semibold">HPHT</span>
                    <p class="text-xs font-semibold text-pink-950 mt-1">{{ $ibuHamil->HPHT ?? '-' }}</p>
                </div>
                <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/40 text-center">
                    <span class="text-[10px] text-pink-800 uppercase font-semibold">HPL</span>
                    <p class="text-xs font-semibold text-pink-950 mt-1">{{ $ibuHamil->HPL ?? '-' }}</p>
                </div>
            </div>
        @elseif ($kunjungan->poli === 'Lansia' && $lansia)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-3.5 rounded-lg border border-indigo-100 bg-indigo-50/40">
                    <span class="text-xs text-indigo-800 font-medium">Lingkar Perut:</span>
                    <p class="text-lg font-bold font-mono text-indigo-950 mt-1">{{ $lansia->lingkar_perut ?? '-' }} cm</p>
                </div>
                <div class="p-3.5 rounded-lg border border-indigo-100 bg-indigo-50/40">
                    <span class="text-xs text-indigo-800 font-medium">Gula Darah Sewaktu (GDS):</span>
                    <p class="text-lg font-bold font-mono text-indigo-950 mt-1">{{ $lansia->gula_darah ? $lansia->gula_darah . ' mg/dL' : '-' }}</p>
                </div>
                <div class="p-3.5 rounded-lg border border-indigo-100 bg-indigo-50/40">
                    <span class="text-xs text-indigo-800 font-medium">Kolesterol Total:</span>
                    <p class="text-lg font-bold font-mono text-indigo-950 mt-1">{{ $lansia->kolesterol ? $lansia->kolesterol . ' mg/dL' : '-' }}</p>
                </div>
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Belum ada hasil pengukuran spesifik kategori.</p>
        @endif
    </div>

    {{-- Midwife SOAP Notes Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
        <div class="border-b border-slate-100 pb-2 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="file-text" class="w-4 h-4 text-sky-600"></i>
                <h3 class="text-sm font-bold text-slate-800">
                    Catatan Rekam Klinis SOAP Bidan (Tabel: PEMERIKSAAN)
                </h3>
            </div>
            <span class="text-xs text-sky-600 font-semibold">
                {{ $pemeriksaan?->assessment ? 'Sudah Tersimpan' : 'Belum Lengkap' }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/40 space-y-1">
                <span class="text-[11px] font-bold uppercase text-slate-500 tracking-wider">[S] Subjektif (Keluhan Pasien)</span>
                <p class="text-xs text-slate-800 leading-relaxed min-h-[4rem]">
                    {!! $pemeriksaan?->subjektif ? e($pemeriksaan->subjektif) : '<span class="italic text-slate-400">Belum diisi oleh bidan.</span>' !!}
                </p>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/40 space-y-1">
                <span class="text-[11px] font-bold uppercase text-slate-500 tracking-wider">[O] Objek (Pemeriksaan Fisik Klinis)</span>
                <p class="text-xs text-slate-800 leading-relaxed min-h-[4rem]">
                    {!! $pemeriksaan?->objek ? e($pemeriksaan->objek) : '<span class="italic text-slate-400">Belum diisi oleh bidan.</span>' !!}
                </p>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/40 space-y-1">
                <span class="text-[11px] font-bold uppercase text-sky-600 tracking-wider">[A] Assessment (Penilaian Diagnosis Bidan)</span>
                <p class="text-xs text-slate-800 leading-relaxed min-h-[4rem]">
                    {!! $pemeriksaan?->assessment ? e($pemeriksaan->assessment) : '<span class="italic text-slate-400">Belum diisi oleh bidan.</span>' !!}
                </p>
            </div>

            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/40 space-y-1">
                <span class="text-[11px] font-bold uppercase text-sky-600 tracking-wider">[P] Planning (Rencana Tindakan &amp; Edukasi)</span>
                <p class="text-xs text-slate-800 leading-relaxed min-h-[4rem]">
                    {!! $pemeriksaan?->planning ? e($pemeriksaan->planning) : '<span class="italic text-slate-400">Belum diisi oleh bidan.</span>' !!}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

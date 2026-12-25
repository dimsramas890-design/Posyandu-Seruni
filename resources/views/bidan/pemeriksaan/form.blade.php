@extends('layouts.app')

@section('title', 'Form Pemeriksaan Klinis Bidan (SOAP) — PosyanduCare')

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
    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
        <div class="flex items-center gap-3">
            <a href="{{ route('bidan.pemeriksaan') }}" class="p-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">
                        Pencatatan Klinis Bidan (SOAP)
                    </span>
                    @include('components.status-badge', ['status' => $kunjungan->status, 'size' => 'sm'])
                </div>
                <h1 class="text-xl font-bold text-slate-800 tracking-tight">
                    Pemeriksaan: {{ $kunjungan->no_antrian }} — {{ $pasien?->nama_pasien }}
                </h1>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-start gap-2">
            <i data-lucide="circle-alert" class="w-4 h-4 shrink-0 mt-0.5"></i>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Patient & Physical Measurements Snapshot --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-slate-900">{{ $pasien?->nama_pasien }}</span>
                    @include('components.poli-badge', ['poli' => $kunjungan->poli])
                </div>
                <p class="text-xs text-slate-500 font-mono mt-0.5">
                    NIK: {{ $pasien?->nik }} • Lahir: {{ $pasien?->tgl_lahir }} • Alamat: {{ $pasien?->alamat }}
                </p>
            </div>
            <div class="text-right">
                <span class="text-xs text-slate-500">Tanggal Kunjungan</span>
                <p class="text-xs font-semibold text-slate-800">{{ $kunjungan->tgl_kunjungan }}</p>
            </div>
        </div>

        <div class="bg-slate-50/80 rounded-lg p-3 text-xs text-slate-700 space-y-2">
            <div class="font-semibold text-slate-800 flex items-center gap-1.5">
                <i data-lucide="activity" class="w-4 h-4 text-sky-600"></i>
                <span>Data Pengukuran Fisik dari Kader 2:</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-2">
                <div>
                    <span class="text-slate-400 text-[10px] block">BB:</span>
                    <span class="font-bold font-mono text-slate-800">{{ $pemeriksaan?->berat_badan ?? '-' }} kg</span>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] block">TB / PB:</span>
                    <span class="font-bold font-mono text-slate-800">{{ $pemeriksaan?->tinggi_badan ?? '-' }} cm</span>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] block">Tensi:</span>
                    <span class="font-bold font-mono text-slate-800">
                        {{ $pemeriksaan?->sistolik ? "{$pemeriksaan->sistolik}/{$pemeriksaan->diastolik}" : '-' }} mmHg
                    </span>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] block">Suhu:</span>
                    <span class="font-bold font-mono text-slate-800">{{ $pemeriksaan?->suhu_tubuh ?? '-' }} °C</span>
                </div>
                <div>
                    <span class="text-slate-400 text-[10px] block">Nadi:</span>
                    <span class="font-bold font-mono text-slate-800">{{ $pemeriksaan?->denyut_nadi ?? '-' }} x/m</span>
                </div>

                @if ($kunjungan->poli === 'Balita' && $balita)
                    <div>
                        <span class="text-sky-600 text-[10px] font-semibold block">Lingkar Kepala:</span>
                        <span class="font-bold font-mono text-[#0B2B5C]">{{ $balita->lingkar_kepala ?? '-' }} cm</span>
                    </div>
                @elseif ($kunjungan->poli === 'Ibu Hamil' && $ibuHamil)
                    <div>
                        <span class="text-pink-700 text-[10px] font-semibold block">LiLA / TFU:</span>
                        <span class="font-bold font-mono text-pink-900">{{ $ibuHamil->lingkar_lengan_atas ?? '-' }} / {{ $ibuHamil->tinggi_fundus_uteri ?? '-' }} cm</span>
                    </div>
                @elseif ($kunjungan->poli === 'Lansia' && $lansia)
                    <div>
                        <span class="text-indigo-700 text-[10px] font-semibold block">Lingkar Perut:</span>
                        <span class="font-bold font-mono text-indigo-900">{{ $lansia->lingkar_perut ?? '-' }} cm</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- SOAP Input Form (Murni Manual oleh Bidan) --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-5">
        <div class="border-b border-slate-100 pb-2 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="stethoscope" class="w-4 h-4 text-sky-600"></i>
                <h2 class="text-sm font-bold text-slate-800">
                    Formulir Rekam Medis SOAP (Standar Kebidanan)
                </h2>
            </div>
            <span class="text-xs text-slate-500">
                Penilaian klinis murni tanpa diagnosis otomatis
            </span>
        </div>

        <form method="POST" action="{{ route('bidan.pemeriksaan.store', ['id' => $kunjungan->id_kunjungan]) }}" data-ajax-submit class="space-y-4">
            @csrf

            <div>
                <label for="subjektif" class="block text-[13px] font-semibold text-slate-700 mb-1">
                    [S] Subjektif (Anamnesis &amp; Keluhan Pasien) <span class="text-rose-500">*</span>
                </label>
                <textarea
                    id="subjektif"
                    name="subjektif"
                    rows="3"
                    placeholder="Tuliskan keluhan utama, riwayat sakit, pola makan, atau keluhan penyerta pasien..."
                    class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-sky-500 focus:outline-none leading-relaxed"
                >{{ old('subjektif', $pemeriksaan?->subjektif) }}</textarea>
            </div>

            <div>
                <label for="objek" class="block text-[13px] font-semibold text-slate-700 mb-1">
                    [O] Objek (Temuan Klinis Tambahan Bidan)
                </label>
                <textarea
                    id="objek"
                    name="objek"
                    rows="3"
                    placeholder="Keadaan umum, hasil palpasi abdomen, inspeksi fisik, auskultasi, atau tanda klinis lainnya..."
                    class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-sky-500 focus:outline-none leading-relaxed"
                >{{ old('objek', $pemeriksaan?->objek) }}</textarea>
            </div>

            <div>
                <label for="assessment" class="block text-[13px] font-semibold text-slate-700 mb-1">
                    [A] Assessment (Penilaian Diagnosa &amp; Kesimpulan Kebidanan) <span class="text-rose-500">*</span>
                </label>
                <textarea
                    id="assessment"
                    name="assessment"
                    rows="3"
                    placeholder="Contoh: Balita usia 18 bulan gizi baik / G2P1A0 usia 24 minggu kehamilan normal / Hipertensi derajat 1 pada lansia..."
                    class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-sky-500 focus:outline-none leading-relaxed"
                >{{ old('assessment', $pemeriksaan?->assessment) }}</textarea>
                <p class="text-xs text-slate-500 mt-1">
                    Didasarkan atas keahlian dan pertimbangan profesional bidan (bukan AI).
                </p>
            </div>

            <div>
                <label for="planning" class="block text-[13px] font-semibold text-slate-700 mb-1">
                    [P] Planning (Rencana Tindakan, Terapi, Konseling &amp; Jadwal Kontrol) <span class="text-rose-500">*</span>
                </label>
                <textarea
                    id="planning"
                    name="planning"
                    rows="3"
                    placeholder="Pemberian vitamin A, tablet Fe, konseling gizi seimbang, edukasi tanda bahaya, jadwal kunjungan bulan depan..."
                    class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-sky-500 focus:outline-none leading-relaxed"
                >{{ old('planning', $pemeriksaan?->planning) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                <span class="text-xs text-slate-500">
                    Menyelesaikan pemeriksaan akan memindahkan kunjungan ke tab Riwayat.
                </span>
                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <button type="submit" name="action" value="draft" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Draf SOAP</span>
                    </button>
                    <button type="submit" name="action" value="complete" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold shadow-sm cursor-pointer">
                        <i data-lucide="circle-check" class="w-4 h-4"></i>
                        <span>Selesaikan Pemeriksaan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

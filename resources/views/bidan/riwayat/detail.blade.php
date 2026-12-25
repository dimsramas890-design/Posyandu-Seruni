@extends('layouts.app')

@section('title', 'Resume Rekam Medis — PosyanduCare')

@section('content')
@php
    $pasien = $kunjungan->pasien;
    $pemeriksaan = $kunjungan->pemeriksaan;
    $balita = $pemeriksaan?->balita;
    $ibuHamil = $pemeriksaan?->ibuHamil;
    $lansia = $pemeriksaan?->lansia;
@endphp

<div class="w-full space-y-6">
    {{-- Header & Print Button --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200 no-print">
        <div class="flex items-center gap-3">
            <a href="{{ route('bidan.riwayat') }}" class="p-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">
                        Lembar Resume Rekam Medis
                    </span>
                    @include('components.status-badge', ['status' => $kunjungan->status, 'size' => 'sm'])
                </div>
                <h1 class="text-xl font-bold text-slate-800 tracking-tight">
                    Arsip Pemeriksaan #{{ $kunjungan->no_antrian }} — {{ $pasien?->nama_pasien }}
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                onclick="window.print()"
                class="px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 border border-slate-200 rounded-lg inline-flex items-center gap-1.5 transition-colors cursor-pointer"
            >
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak Lembar Rekam Medis</span>
            </button>
            <a href="{{ route('bidan.pemeriksaan.form', ['id' => $kunjungan->id_kunjungan]) }}" class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold">
                Koreksi SOAP
            </a>
        </div>
    </div>

    {{-- Printable Clinical Sheet Container --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
        {{-- Header Institution --}}
        <div class="flex items-center justify-between pb-4 border-b-2 border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-sky-600 text-white flex items-center justify-center font-bold">
                    <i data-lucide="building-2" class="w-7 h-7"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900 tracking-tight">
                        POSYANDU MELATI — DESA SUKAMAJU
                    </h2>
                    <p class="text-xs text-slate-600">Puskesmas Pembantu Kec. Sejahtera • Kabupaten Maju Berkembang</p>
                    <p class="text-xs text-slate-500 font-mono">Kode Register Posyandu: POSY-3201-004</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-xs text-slate-500 uppercase font-semibold">Nomor Kunjungan</span>
                <div class="text-2xl font-extrabold font-mono text-[#0B2B5C]">{{ $kunjungan->no_antrian }}</div>
                <div class="mt-1">
                    @include('components.poli-badge', ['poli' => $kunjungan->poli])
                </div>
            </div>
        </div>

        {{-- Section 1: Identitas Pasien --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50/60 p-4 rounded-xl border border-slate-200/60">
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Identitas Pasien</span>
                <h3 class="text-sm font-bold text-slate-800 mt-0.5">{{ $pasien?->nama_pasien }}</h3>
                <p class="text-xs font-mono text-slate-600">NIK: {{ $pasien?->nik }}</p>
                <p class="text-xs text-slate-600 mt-1">
                    Tanggal Lahir: {{ $pasien?->tgl_lahir }} ({{ $pasien?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }})
                </p>
            </div>
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Kunjungan &amp; Domisili</span>
                <p class="text-xs text-slate-700 mt-0.5">Alamat: {{ $pasien?->alamat }}</p>
                <p class="text-xs text-slate-700 font-medium mt-1">
                    Tanggal Layanan: <strong>{{ $kunjungan->tgl_kunjungan }}</strong>
                </p>
                <p class="text-xs text-slate-500">
                    Dicatat: {{ $kunjungan->created_at?->format('d/m/Y H:i') }} WIB
                </p>
            </div>
        </div>

        {{-- Section 2: Pengukuran Tanda Vital & Antropometri Umum --}}
        <div class="space-y-3">
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-200 pb-1.5">
                <i data-lucide="activity" class="w-4 h-4 text-sky-600"></i>
                <span>I. Pengukuran Tanda Vital &amp; Antropometri Umum (Tabel: PEMERIKSAAN)</span>
            </h4>

            @if ($pemeriksaan)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3 text-center">
                    <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                        <span class="text-xs text-slate-500 uppercase font-semibold">Tinggi Badan</span>
                        <p class="text-base font-bold font-mono text-slate-800 mt-0.5">
                            {{ $pemeriksaan->tinggi_badan !== null ? $pemeriksaan->tinggi_badan . ' cm' : '-' }}
                        </p>
                    </div>
                    <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                        <span class="text-xs text-slate-500 uppercase font-semibold">Berat Badan</span>
                        <p class="text-base font-bold font-mono text-slate-800 mt-0.5">
                            {{ $pemeriksaan->berat_badan !== null ? $pemeriksaan->berat_badan . ' kg' : '-' }}
                        </p>
                    </div>
                    <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                        <span class="text-xs text-slate-500 uppercase font-semibold">Tekanan Darah</span>
                        <p class="text-base font-bold font-mono text-slate-800 mt-0.5">
                            {{ $pemeriksaan->sistolik ? "{$pemeriksaan->sistolik}/{$pemeriksaan->diastolik}" : '-' }}
                        </p>
                    </div>
                    <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                        <span class="text-xs text-slate-500 uppercase font-semibold">Suhu Tubuh</span>
                        <p class="text-base font-bold font-mono text-slate-800 mt-0.5">
                            {{ $pemeriksaan->suhu_tubuh !== null ? $pemeriksaan->suhu_tubuh . ' °C' : '-' }}
                        </p>
                    </div>
                    <div class="p-2.5 rounded-lg border border-slate-200 bg-white">
                        <span class="text-xs text-slate-500 uppercase font-semibold">Denyut Nadi</span>
                        <p class="text-base font-bold font-mono text-slate-800 mt-0.5">
                            {{ $pemeriksaan->denyut_nadi !== null ? $pemeriksaan->denyut_nadi . ' x/m' : '-' }}
                        </p>
                    </div>
                    <div class="p-2.5 rounded-lg border border-sky-200 bg-sky-50/40">
                        <span class="text-[10px] text-sky-600 uppercase font-semibold">Tanggal Periksa</span>
                        <p class="text-xs font-semibold text-[#0B2B5C] mt-1">
                            {{ $pemeriksaan->tgl_pemeriksaan ? \Carbon\Carbon::parse($pemeriksaan->tgl_pemeriksaan)->format('d/m/Y') : '-' }}
                        </p>
                    </div>
                </div>
            @else
                <p class="text-xs text-slate-400 italic">Belum ada data pengukuran fisik umum.</p>
            @endif
        </div>

        {{-- Section 3: Pengukuran Spesifik Kategori --}}
        <div class="space-y-3">
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-200 pb-1.5">
                @if ($kunjungan->poli === 'Balita')
                    <i data-lucide="baby" class="w-4 h-4 text-sky-600"></i>
                @elseif ($kunjungan->poli === 'Ibu Hamil')
                    <i data-lucide="heart-handshake" class="w-4 h-4 text-pink-700"></i>
                @else
                    <i data-lucide="user-check" class="w-4 h-4 text-indigo-700"></i>
                @endif
                <span>II. Pengukuran Spesifik Kategori Poli {{ $kunjungan->poli }}</span>
            </h4>

            @if ($kunjungan->poli === 'Balita' && $balita)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3 rounded-lg border border-sky-100 bg-sky-50/30">
                        <span class="text-slate-500">Panjang Badan Balita:</span>
                        <p class="text-base font-bold text-emerald-950 font-mono mt-0.5">{{ $balita->panjang_badan ?? '-' }} cm</p>
                    </div>
                    <div class="p-3 rounded-lg border border-sky-100 bg-sky-50/30">
                        <span class="text-slate-500">Lingkar Kepala:</span>
                        <p class="text-base font-bold text-emerald-950 font-mono mt-0.5">{{ $balita->lingkar_kepala ?? '-' }} cm</p>
                    </div>
                </div>
            @elseif ($kunjungan->poli === 'Ibu Hamil' && $ibuHamil)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3 text-center">
                    <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/30">
                        <span class="text-[10px] text-pink-800 uppercase font-semibold">LiLA</span>
                        <p class="text-base font-bold text-pink-950 font-mono mt-0.5">{{ $ibuHamil->lingkar_lengan_atas ?? '-' }} cm</p>
                    </div>
                    <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/30">
                        <span class="text-[10px] text-pink-800 uppercase font-semibold">Usia Hamil</span>
                        <p class="text-base font-bold text-pink-950 font-mono mt-0.5">{{ $ibuHamil->usia_kehamilan ?? '-' }} mg</p>
                    </div>
                    <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/30">
                        <span class="text-[10px] text-pink-800 uppercase font-semibold">TFU</span>
                        <p class="text-base font-bold text-pink-950 font-mono mt-0.5">{{ $ibuHamil->tinggi_fundus_uteri ?? '-' }} cm</p>
                    </div>
                    <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/30">
                        <span class="text-[10px] text-pink-800 uppercase font-semibold">DJJ</span>
                        <p class="text-base font-bold text-pink-950 font-mono mt-0.5">{{ $ibuHamil->denyut_jantung_janin ?? '-' }} dpm</p>
                    </div>
                    <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/30">
                        <span class="text-[10px] text-pink-800 uppercase font-semibold">HPHT</span>
                        <p class="text-xs font-semibold text-pink-950 mt-1">{{ $ibuHamil->HPHT ?? '-' }}</p>
                    </div>
                    <div class="p-3 rounded-lg border border-pink-100 bg-pink-50/30">
                        <span class="text-[10px] text-pink-800 uppercase font-semibold">HPL</span>
                        <p class="text-xs font-semibold text-pink-950 mt-1">{{ $ibuHamil->HPL ?? '-' }}</p>
                    </div>
                </div>
            @elseif ($kunjungan->poli === 'Lansia' && $lansia)
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="p-3 rounded-lg border border-indigo-100 bg-indigo-50/30">
                        <span class="text-slate-500">Lingkar Perut:</span>
                        <p class="text-base font-bold text-indigo-950 font-mono mt-0.5">{{ $lansia->lingkar_perut ?? '-' }} cm</p>
                    </div>
                    <div class="p-3 rounded-lg border border-indigo-100 bg-indigo-50/30">
                        <span class="text-slate-500">Gula Darah Sewaktu (GDS):</span>
                        <p class="text-base font-bold text-indigo-950 font-mono mt-0.5">{{ $lansia->gula_darah ? $lansia->gula_darah . ' mg/dL' : '-' }}</p>
                    </div>
                    <div class="p-3 rounded-lg border border-indigo-100 bg-indigo-50/30">
                        <span class="text-slate-500">Kolesterol Total:</span>
                        <p class="text-base font-bold text-indigo-950 font-mono mt-0.5">{{ $lansia->kolesterol ? $lansia->kolesterol . ' mg/dL' : '-' }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Section 4: Rekam SOAP Bidan --}}
        <div class="space-y-3">
            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5 border-b border-slate-200 pb-1.5">
                <i data-lucide="file-text" class="w-4 h-4 text-sky-600"></i>
                <span>III. Catatan Perkembangan Klinis SOAP (Bidan)</span>
            </h4>

            <div class="space-y-3 text-xs">
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/40">
                    <span class="font-bold text-slate-700 block mb-1">Subjektif (S):</span>
                    <p class="text-slate-800 leading-relaxed">{{ $pemeriksaan?->subjektif ?? '-' }}</p>
                </div>

                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/40">
                    <span class="font-bold text-slate-700 block mb-1">Objek (O):</span>
                    <p class="text-slate-800 leading-relaxed">{{ $pemeriksaan?->objek ?? '-' }}</p>
                </div>

                <div class="p-3 rounded-lg border border-sky-200 bg-sky-50/30">
                    <span class="font-bold text-[#0B2B5C] block mb-1">Assessment / Penilaian Diagnosa (A):</span>
                    <p class="text-emerald-950 font-medium leading-relaxed">{{ $pemeriksaan?->assessment ?? '-' }}</p>
                </div>

                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/40">
                    <span class="font-bold text-slate-700 block mb-1">Planning / Rencana Asuhan &amp; Terapi (P):</span>
                    <p class="text-slate-800 leading-relaxed">{{ $pemeriksaan?->planning ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Footer Signature Block --}}
        <div class="pt-8 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-end gap-6 text-xs text-slate-600">
            <div>
                <p class="font-medium text-slate-700">Catatan:</p>
                <p class="text-xs text-slate-500 max-w-sm">
                    Rekam ini merupakan resume elektronik hasil pelayanan Posyandu Melati dan Buku KIA fisik tetap menjadi pegangan pasien.
                </p>
            </div>

            <div class="text-center sm:text-right min-w-[200px]">
                <p class="text-slate-500">Sukamaju, {{ $kunjungan->tgl_kunjungan }}</p>
                <p class="text-slate-500">Bidan Pemeriksa,</p>
                <div class="my-3 flex justify-center sm:justify-end">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-sky-100 text-[#0B2B5C] text-[11px] font-semibold border border-sky-300">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-sky-600"></i>
                        <span>Terverifikasi Elektronik</span>
                    </span>
                </div>
                <p class="font-bold text-slate-900 underline">Bd. Ratna Wulandari, Amd.Keb</p>
                <p class="text-xs text-slate-500 font-mono">NIP: 19850412 201001 2 003</p>
            </div>
        </div>
    </div>
</div>
@endsection

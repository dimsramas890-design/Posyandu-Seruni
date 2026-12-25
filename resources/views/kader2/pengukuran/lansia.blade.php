@extends('layouts.app')

@section('title', 'Form Pengukuran Lansia — PosyanduCare')

@section('content')
@php
    $pem = $selectedVisit?->pemeriksaan;
    $ln = $pem?->lansia;
@endphp

<div class="w-full space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between pb-4 border-b border-slate-200">
        <div class="flex items-center gap-3.5">
            <a href="{{ route('kader2.antrean') }}" class="p-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <span class="text-xs font-semibold text-indigo-700 uppercase tracking-wider flex items-center gap-1.5">
                    <i data-lucide="user-check" class="w-4 h-4 text-indigo-600"></i>
                    <span>Formulir Pengukuran Posyandu</span>
                </span>
                <h1 class="text-2xl font-extrabold text-[#0B2B5C] tracking-tight mt-1">
                    Form Pengukuran Lansia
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

    {{-- Visit Selector --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
        <div class="flex items-center justify-between gap-2 mb-3">
            <label class="block text-sm font-semibold text-slate-800">
                Pilih Pasien Lansia dalam Antrean:
            </label>
            <span class="text-xs font-medium text-slate-500">{{ $visits->count() }} antrean aktif</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3.5 max-h-56 overflow-y-auto pr-1">
            @forelse ($visits as $k)
                <a
                    href="{{ route('kader2.pengukuran.lansia', ['kunjunganId' => $k->id_kunjungan]) }}"
                    class="p-4 rounded-xl border transition-all text-xs block {{ $selectedVisit?->id_kunjungan === $k->id_kunjungan ? 'border-indigo-600 bg-indigo-50 text-indigo-950 ring-2 ring-indigo-500/20 font-medium' : 'border-slate-200 hover:bg-slate-50 text-slate-700' }}"
                >
                    <div class="flex items-center justify-between font-mono font-bold text-indigo-800">
                        <span class="text-sm">{{ $k->no_antrian }}</span>
                        <span class="text-[11px] font-sans px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">
                            {{ $k->status }}
                        </span>
                    </div>
                    <p class="text-[13px] font-semibold text-slate-800 mt-2">{{ $k->pasien?->nama_pasien }}</p>
                    <p class="text-xs text-slate-500 mt-1">Lahir: {{ $k->pasien?->tgl_lahir }}</p>
                </a>
            @empty
                <div class="col-span-full text-xs text-slate-400 py-4 text-center">
                    Belum ada kunjungan Poli Lansia yang terdaftar.
                </div>
            @endforelse
        </div>
    </div>

    @if ($selectedVisit)
        <div class="space-y-6">
            {{-- Patient Preview --}}
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-800 flex items-center justify-center font-bold">
                        <i data-lucide="user-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">{{ $selectedVisit->pasien?->nama_pasien }}</h3>
                        <p class="text-xs text-slate-500 font-mono">
                            NIK: {{ $selectedVisit->pasien?->nik }} • Lahir: {{ $selectedVisit->pasien?->tgl_lahir }} • {{ $selectedVisit->pasien?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-xs text-slate-400">Nomor Antrean:</span>
                    <div class="text-xl font-extrabold font-mono text-indigo-800">
                        {{ $selectedVisit->no_antrian }}
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('kader2.pengukuran.lansia.store') }}" data-ajax-submit class="space-y-6">
                @csrf
                <input type="hidden" name="id_kunjungan" value="{{ $selectedVisit->id_kunjungan }}">

                {{-- General Vitals --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-[#0B2B5C]">
                            1. Pengukuran Fisik Umum &amp; Tanda Vital
                        </h2>
                        <p class="text-xs text-slate-500">Pemantauan berat badan, tinggi badan, dan tekanan darah rutin lansia.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <label for="berat_badan" class="block text-[13px] font-semibold text-slate-700 mb-1.5">
                                Berat Badan (BB) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="berat_badan" name="berat_badan" type="number" step="0.01" required value="{{ old('berat_badan', $pem?->berat_badan ?? '65') }}" class="w-full px-3 py-2 pr-10 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">kg</span>
                            </div>
                        </div>

                        <div>
                            <label for="tinggi_badan" class="block text-[13px] font-semibold text-slate-700 mb-1.5">
                                Tinggi Badan (TB) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="tinggi_badan" name="tinggi_badan" type="number" step="0.1" required value="{{ old('tinggi_badan', $pem?->tinggi_badan ?? '162') }}" class="w-full px-3 py-2 pr-10 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">cm</span>
                            </div>
                        </div>

                        <div>
                            <label for="sistolik" class="block text-[13px] font-semibold text-slate-700 mb-1.5">
                                Sistolik (Tensi Atas) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="sistolik" name="sistolik" type="number" required value="{{ old('sistolik', $pem?->sistolik ?? '130') }}" class="w-full px-3 py-2 pr-14 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">mmHg</span>
                            </div>
                        </div>

                        <div>
                            <label for="diastolik" class="block text-[13px] font-semibold text-slate-700 mb-1.5">
                                Diastolik (Tensi Bawah) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="diastolik" name="diastolik" type="number" required value="{{ old('diastolik', $pem?->diastolik ?? '85') }}" class="w-full px-3 py-2 pr-14 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">mmHg</span>
                            </div>
                        </div>

                        <div>
                            <label for="suhu_tubuh" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Suhu Tubuh</label>
                            <div class="relative">
                                <input id="suhu_tubuh" name="suhu_tubuh" type="number" step="0.1" value="{{ old('suhu_tubuh', $pem?->suhu_tubuh ?? '36.5') }}" class="w-full px-3 py-2 pr-10 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">°C</span>
                            </div>
                        </div>

                        <div>
                            <label for="denyut_nadi" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Denyut Nadi</label>
                            <div class="relative">
                                <input id="denyut_nadi" name="denyut_nadi" type="number" value="{{ old('denyut_nadi', $pem?->denyut_nadi ?? '76') }}" class="w-full px-3 py-2 pr-14 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">x/mnt</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Specific Lansia --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                            <i data-lucide="user-check" class="w-4 h-4 text-indigo-700"></i>
                            <span>2. Pengukuran Spesifik Posyandu Lansia</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Data skrining Penyakit Tidak Menular (PTM) dan pemeriksaan laboratorium sederhana.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="lingkar_perut" class="block text-[13px] font-semibold text-slate-700 mb-1.5">
                                Lingkar Perut <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="lingkar_perut" name="lingkar_perut" type="number" step="0.1" required value="{{ old('lingkar_perut', $ln?->lingkar_perut) }}" placeholder="Contoh: 85.0" class="w-full px-3 py-2 pr-10 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">cm</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Skrining obesitas sentral.</p>
                        </div>

                        <div>
                            <label for="gula_darah" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Gula Darah Sewaktu (GDS)</label>
                            <div class="relative">
                                <input id="gula_darah" name="gula_darah" type="number" value="{{ old('gula_darah', $ln?->gula_darah) }}" placeholder="Contoh: 110" class="w-full px-3 py-2 pr-14 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">mg/dL</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Strip tes glukometer.</p>
                        </div>

                        <div>
                            <label for="kolesterol" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Kolesterol Total</label>
                            <div class="relative">
                                <input id="kolesterol" name="kolesterol" type="number" value="{{ old('kolesterol', $ln?->kolesterol) }}" placeholder="Contoh: 195" class="w-full px-3 py-2 pr-14 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">mg/dL</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Strip tes kolesterol.</p>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <span class="text-xs text-slate-500">
                        Data akan diteruskan ke antrean meja Bidan.
                    </span>
                    <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                        <button type="submit" name="action" value="draft" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            <span>Simpan Sementara</span>
                        </button>
                        <button type="submit" name="action" value="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-semibold shadow-sm cursor-pointer">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Kirim ke Antrean Bidan</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection

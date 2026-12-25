@extends('layouts.app')

@section('title', 'Form Pengukuran Ibu Hamil — PosyanduCare')

@section('content')
@php
    $pem = $selectedVisit?->pemeriksaan;
    $ih = $pem?->ibuHamil;
@endphp

<div class="w-full space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between pb-4 border-b border-slate-200">
        <div class="flex items-center gap-3.5">
            <a href="{{ route('kader2.antrean') }}" class="p-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <span class="text-xs font-semibold text-pink-700 uppercase tracking-wider flex items-center gap-1.5">
                    <i data-lucide="heart-handshake" class="w-4 h-4 text-pink-600"></i>
                    <span>Formulir Pengukuran Posyandu</span>
                </span>
                <h1 class="text-2xl font-extrabold text-[#0B2B5C] tracking-tight mt-1">
                    Form Pengukuran Ibu Hamil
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
                Pilih Pasien Ibu Hamil dalam Antrean:
            </label>
            <span class="text-xs font-medium text-slate-500">{{ $visits->count() }} antrean aktif</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3.5 max-h-56 overflow-y-auto pr-1">
            @forelse ($visits as $k)
                <a
                    href="{{ route('kader2.pengukuran.ibu-hamil', ['kunjunganId' => $k->id_kunjungan]) }}"
                    class="p-4 rounded-xl border transition-all text-xs block {{ $selectedVisit?->id_kunjungan === $k->id_kunjungan ? 'border-pink-600 bg-pink-50 text-pink-950 ring-2 ring-pink-500/20 font-medium' : 'border-slate-200 hover:bg-slate-50 text-slate-700' }}"
                >
                    <div class="flex items-center justify-between font-mono font-bold text-pink-800">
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
                    Belum ada kunjungan Poli Ibu Hamil yang terdaftar.
                </div>
            @endforelse
        </div>
    </div>

    @if ($selectedVisit)
        <div class="space-y-6">
            {{-- Patient Preview --}}
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-pink-100 text-pink-800 flex items-center justify-center font-bold">
                        <i data-lucide="heart-handshake" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">{{ $selectedVisit->pasien?->nama_pasien }}</h3>
                        <p class="text-xs text-slate-500 font-mono">
                            NIK: {{ $selectedVisit->pasien?->nik }} • Lahir: {{ $selectedVisit->pasien?->tgl_lahir }}
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-xs text-slate-400">Nomor Antrean:</span>
                    <div class="text-xl font-extrabold font-mono text-pink-800">
                        {{ $selectedVisit->no_antrian }}
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('kader2.pengukuran.ibu-hamil.store') }}" data-ajax-submit class="space-y-6">
                @csrf
                <input type="hidden" name="id_kunjungan" value="{{ $selectedVisit->id_kunjungan }}">

                {{-- General Vitals --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-[#0B2B5C]">
                            1. Pengukuran Fisik Umum
                        </h2>
                        <p class="text-xs text-slate-500">Tanda-tanda vital dan antropometri ibu hamil.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <label for="berat_badan" class="block text-[13px] font-semibold text-slate-700 mb-1.5">
                                Berat Badan (BB) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="berat_badan" name="berat_badan" type="number" step="0.01" required value="{{ old('berat_badan', $pem?->berat_badan) }}" placeholder="Contoh: 56.5" class="w-full px-3 py-2 pr-10 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">kg</span>
                            </div>
                        </div>

                        <div>
                            <label for="tinggi_badan" class="block text-[13px] font-semibold text-slate-700 mb-1.5">
                                Tinggi Badan (TB) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="tinggi_badan" name="tinggi_badan" type="number" step="0.1" required value="{{ old('tinggi_badan', $pem?->tinggi_badan) }}" placeholder="Contoh: 158.0" class="w-full px-3 py-2 pr-10 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">cm</span>
                            </div>
                        </div>

                        <div>
                            <label for="sistolik" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Tekanan Darah Sistolik</label>
                            <div class="relative">
                                <input id="sistolik" name="sistolik" type="number" value="{{ old('sistolik', $pem?->sistolik ?? '115') }}" class="w-full px-3 py-2 pr-14 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">mmHg</span>
                            </div>
                        </div>

                        <div>
                            <label for="diastolik" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Tekanan Darah Diastolik</label>
                            <div class="relative">
                                <input id="diastolik" name="diastolik" type="number" value="{{ old('diastolik', $pem?->diastolik ?? '75') }}" class="w-full px-3 py-2 pr-14 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">mmHg</span>
                            </div>
                        </div>

                        <div>
                            <label for="suhu_tubuh" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Suhu Tubuh</label>
                            <div class="relative">
                                <input id="suhu_tubuh" name="suhu_tubuh" type="number" step="0.1" value="{{ old('suhu_tubuh', $pem?->suhu_tubuh ?? '36.6') }}" class="w-full px-3 py-2 pr-10 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">°C</span>
                            </div>
                        </div>

                        <div>
                            <label for="denyut_nadi" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Denyut Nadi</label>
                            <div class="relative">
                                <input id="denyut_nadi" name="denyut_nadi" type="number" value="{{ old('denyut_nadi', $pem?->denyut_nadi ?? '80') }}" class="w-full px-3 py-2 pr-14 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">x/mnt</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Specific Ibu Hamil --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <h2 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                            <i data-lucide="heart-handshake" class="w-4 h-4 text-pink-700"></i>
                            <span>2. Pengukuran Spesifik Antenatal Care</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                            Data pemantauan kehamilan, LILA, DJJ, dan tafsiran persalinan.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <label for="lingkar_lengan_atas" class="block text-[13px] font-semibold text-slate-700 mb-1.5">
                                Lingkar Lengan Atas (LiLA) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="lingkar_lengan_atas" name="lingkar_lengan_atas" type="number" step="0.1" required value="{{ old('lingkar_lengan_atas', $ih?->lingkar_lengan_atas) }}" placeholder="Contoh: 24.5" class="w-full px-3 py-2 pr-10 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">cm</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Skrining status gizi ibu hamil (ambang batas 23.5 cm).</p>
                        </div>

                        <div>
                            <label for="usia_kehamilan" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Usia Kehamilan</label>
                            <div class="relative">
                                <input id="usia_kehamilan" name="usia_kehamilan" type="number" value="{{ old('usia_kehamilan', $ih?->usia_kehamilan) }}" placeholder="Contoh: 22" class="w-full px-3 py-2 pr-16 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">minggu</span>
                            </div>
                        </div>

                        <div>
                            <label for="tinggi_fundus_uteri" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Tinggi Fundus Uteri (TFU)</label>
                            <div class="relative">
                                <input id="tinggi_fundus_uteri" name="tinggi_fundus_uteri" type="number" step="0.1" value="{{ old('tinggi_fundus_uteri', $ih?->tinggi_fundus_uteri) }}" placeholder="Contoh: 20.0" class="w-full px-3 py-2 pr-10 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">cm</span>
                            </div>
                        </div>

                        <div>
                            <label for="denyut_jantung_janin" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Denyut Jantung Janin (DJJ)</label>
                            <div class="relative">
                                <input id="denyut_jantung_janin" name="denyut_jantung_janin" type="number" value="{{ old('denyut_jantung_janin', $ih?->denyut_jantung_janin) }}" placeholder="Contoh: 142" class="w-full px-3 py-2 pr-14 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none font-mono">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-medium">dpm</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Menggunakan alat dopler / laenec.</p>
                        </div>

                        <div>
                            <label for="HPHT" class="block text-[13px] font-semibold text-slate-700 mb-1.5">HPHT (Hari Pertama Haid Terakhir)</label>
                            <input
                                id="HPHT"
                                name="HPHT"
                                type="date"
                                value="{{ old('HPHT', $ih?->HPHT) }}"
                                onchange="calculateHpl(this.value)"
                                class="w-full px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="HPL" class="block text-[13px] font-semibold text-slate-700 mb-1.5">HPL (Hari Perkiraan Lahir)</label>
                            <input
                                id="HPL"
                                name="HPL"
                                type="date"
                                value="{{ old('HPL', $ih?->HPL) }}"
                                class="w-full px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/40 focus:ring-2 focus:ring-pink-500 focus:outline-none"
                            >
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
                        <button type="submit" name="action" value="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-pink-700 hover:bg-pink-800 text-white text-xs font-semibold shadow-sm cursor-pointer">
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

@push('scripts')
<script>
    function calculateHpl(hphtVal) {
        if (!hphtVal) return;
        const d = new Date(hphtVal);
        if (isNaN(d.getTime())) return;
        d.setDate(d.getDate() + 280);
        document.getElementById('HPL').value = d.toISOString().split('T')[0];
    }
</script>
@endpush

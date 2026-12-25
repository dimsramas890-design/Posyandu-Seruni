@extends('layouts.app')

@section('title', 'Tambah Pasien Baru — PosyanduCare')

@section('content')
<div class="w-full space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
        <div class="flex items-center gap-3">
            <a href="{{ route('kader1.pasien') }}" class="p-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-600 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
            <div>
                <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">
                    Formulir Pasien
                </span>
                <h1 class="text-xl font-bold text-slate-800 tracking-tight">
                    Tambah Pasien Baru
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

    {{-- Form Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
        <form method="POST" action="{{ route('kader1.pasien.store') }}" data-ajax-submit class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="nama_pasien" class="block text-[13px] font-semibold text-slate-700 mb-1">
                        Nama Lengkap Pasien <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="nama_pasien"
                        name="nama_pasien"
                        type="text"
                        required
                        value="{{ old('nama_pasien') }}"
                        placeholder="Contoh: Muhammad Rayyan / Ny. Siti Fatimah"
                        class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50/40"
                    >
                    <p class="text-xs text-slate-500 mt-1">Sesuai nama pada Kartu Keluarga (KK) atau KTP.</p>
                </div>

                <div>
                    <label for="nik" class="block text-[13px] font-semibold text-slate-700 mb-1">
                        Nomor Induk Kependudukan (NIK) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="nik"
                        name="nik"
                        type="text"
                        required
                        maxlength="16"
                        value="{{ old('nik') }}"
                        oninput="this.value = this.value.replace(/\D/g, '').slice(0,16); document.getElementById('nikCount').textContent = this.value.length + '/16 karakter';"
                        placeholder="16 digit angka NIK"
                        class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-xs font-mono focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50/40"
                    >
                    <p id="nikCount" class="text-xs text-slate-500 mt-1">{{ strlen(old('nik', '')) }}/16 karakter</p>
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-1">
                        Jenis Kelamin <span class="text-rose-500">*</span>
                    </label>
                    @php $jk = old('jenis_kelamin', 'L'); @endphp
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="L" class="peer sr-only" {{ $jk === 'L' ? 'checked' : '' }}>
                            <div class="py-2 px-3 text-xs font-semibold rounded-lg border border-slate-200 text-slate-600 text-center transition-all peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-800 peer-checked:ring-2 peer-checked:ring-blue-500/20">
                                Laki-laki (L)
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="P" class="peer sr-only" {{ $jk === 'P' ? 'checked' : '' }}>
                            <div class="py-2 px-3 text-xs font-semibold rounded-lg border border-slate-200 text-slate-600 text-center transition-all peer-checked:border-pink-600 peer-checked:bg-pink-50 peer-checked:text-pink-800 peer-checked:ring-2 peer-checked:ring-pink-500/20">
                                Perempuan (P)
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="tgl_lahir" class="block text-[13px] font-semibold text-slate-700 mb-1">
                        Tanggal Lahir <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="tgl_lahir"
                        name="tgl_lahir"
                        type="date"
                        required
                        value="{{ old('tgl_lahir') }}"
                        max="{{ date('Y-m-d') }}"
                        class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50/40"
                    >
                </div>

                <div class="md:col-span-2">
                    <label for="alamat" class="block text-[13px] font-semibold text-slate-700 mb-1">
                        Alamat Domisili <span class="text-rose-500">*</span>
                    </label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        required
                        rows="3"
                        placeholder="Dusun, RT/RW, Desa Sukamaju..."
                        class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50/40"
                    >{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route('kader1.pasien') }}" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" name="after_save" value="list" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold shadow-xs">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Data Pasien</span>
                </button>
                <button type="submit" name="after_save" value="register_visit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold shadow-xs">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    <span>Simpan &amp; Daftarkan Kunjungan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

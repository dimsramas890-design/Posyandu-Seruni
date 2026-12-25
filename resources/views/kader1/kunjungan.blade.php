@extends('layouts.app')

@section('title', 'Pendaftaran Kunjungan — PosyanduCare')

@section('content')
<div class="w-full space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">
                Registrasi Pasien
            </span>
            <h1 class="text-2xl font-extrabold text-[#0B2B5C] tracking-tight mt-0.5">
                Pendaftaran Kunjungan
            </h1>
        </div>
        <a href="{{ route('kader1.antrean') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs transition-colors">
            <i data-lucide="ticket" class="w-4 h-4 text-sky-600"></i>
            <span>Lihat Antrean Terdaftar</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
            <i data-lucide="circle-alert" class="w-4 h-4 shrink-0"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    @php
        $preSelected = $pasiens->firstWhere('id_pasien', old('id_pasien', $selectedPasienId));
        $initialPoli = old('poli', $selectedPoli);
        $initialDate = old('tgl_kunjungan', $today);
    @endphp

    <form method="POST" action="{{ route('kader1.kunjungan.store') }}" data-ajax-submit class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @csrf
        <input type="hidden" name="id_pasien" id="selected_pasien_id" value="{{ $preSelected?->id_pasien ?? '' }}">

        {{-- Left Column: Select Patient (2 Cols) --}}
        <div class="md:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 space-y-4">
                <h2 class="text-sm font-bold text-slate-800">
                    Langkah 1: Pilih Pasien Terdaftar
                </h2>

                {{-- Selected Pasien Banner --}}
                <div id="selectedPatientBanner" class="{{ $preSelected ? '' : 'hidden' }} p-4 rounded-xl bg-sky-50/70 border border-sky-200 flex items-start justify-between">
                    <div>
                        <span class="text-[11px] font-bold text-[#0B2B5C] uppercase tracking-wider block">
                            Pasien Terpilih:
                        </span>
                        <h3 id="selPasienNama" class="text-base font-bold text-slate-900 mt-0.5">
                            {{ $preSelected?->nama_pasien }}
                        </h3>
                        <div class="text-xs text-slate-600 space-x-2 mt-1 font-mono">
                            <span>NIK: <span id="selPasienNik">{{ $preSelected?->nik }}</span></span>
                            <span>•</span>
                            <span>Gender: <span id="selPasienGender">{{ $preSelected?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span></span>
                            <span>•</span>
                            <span>Lahir: <span id="selPasienLahir">{{ $preSelected?->tgl_lahir }}</span></span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1 truncate">
                            Alamat: <span id="selPasienAlamat">{{ $preSelected?->alamat }}</span>
                        </p>
                    </div>
                    <button
                        type="button"
                        onclick="clearSelectedPatient()"
                        class="text-xs text-sky-600 hover:text-[#0B2B5C] font-semibold underline shrink-0 ml-2"
                    >
                        Ganti Pasien
                    </button>
                </div>

                {{-- Patient Picker List --}}
                <div id="patientPickerBox" class="{{ $preSelected ? 'hidden' : '' }} space-y-3">
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input
                            type="text"
                            id="pasienSearchInput"
                            oninput="filterPasienRows()"
                            placeholder="Cari nama pasien atau NIK..."
                            class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-[13px] focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50/50"
                        >
                    </div>

                    <div id="pasienPickerList" class="max-h-56 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-lg">
                        @forelse ($pasiens as $p)
                            <div
                                data-search="{{ mb_strtolower($p->nama_pasien . ' ' . $p->nik) }}"
                                onclick="pickPatient({{ $p->id_pasien }}, {{ json_encode($p->nama_pasien) }}, {{ json_encode($p->nik) }}, {{ json_encode($p->jenis_kelamin) }}, {{ json_encode($p->tgl_lahir) }}, {{ json_encode($p->alamat) }})"
                                class="pasien-pick-row p-3 hover:bg-sky-50/60 cursor-pointer flex items-center justify-between text-xs transition-colors"
                            >
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $p->nama_pasien }}</p>
                                    <p class="text-xs text-slate-500 font-mono">
                                        NIK: {{ $p->nik }} • {{ $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} • Tgl Lahir: {{ $p->tgl_lahir }}
                                    </p>
                                </div>
                                <span class="text-[11px] text-sky-600 font-medium bg-sky-50 px-2.5 py-1 rounded-md border border-sky-200">
                                    Pilih
                                </span>
                            </div>
                        @empty
                            <div class="p-4 text-center text-xs text-slate-400">
                                Pasien belum terdaftar.
                                <a href="{{ route('kader1.pasien.create') }}" class="text-sky-600 font-semibold underline">
                                    Tambah pasien baru disini.
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Poli Selection --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 space-y-4">
                <h2 class="text-sm font-bold text-slate-800">
                    Langkah 2: Pilih Kategori Layanan Poli
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="poli" value="Balita" class="peer sr-only" onchange="updatePoliPreview('Balita')" {{ $initialPoli === 'Balita' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 peer-checked:border-emerald-600 peer-checked:bg-sky-50/70 peer-checked:ring-2 peer-checked:ring-emerald-500/20 transition-all">
                            <div class="flex items-center gap-2">
                                <i data-lucide="baby" class="w-5 h-5 text-sky-600"></i>
                                <span class="text-xs font-bold text-slate-800">Poli Balita</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Usia 0-5 tahun (panjang badan &amp; lingkar kepala)</p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="poli" value="Ibu Hamil" class="peer sr-only" onchange="updatePoliPreview('Ibu Hamil')" {{ $initialPoli === 'Ibu Hamil' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 peer-checked:border-pink-600 peer-checked:bg-pink-50/70 peer-checked:ring-2 peer-checked:ring-pink-500/20 transition-all">
                            <div class="flex items-center gap-2">
                                <i data-lucide="heart-handshake" class="w-5 h-5 text-pink-700"></i>
                                <span class="text-xs font-bold text-slate-800">Poli Ibu Hamil</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Pemeriksaan LiLA, DJJ, TFU, HPHT &amp; HPL</p>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="poli" value="Lansia" class="peer sr-only" onchange="updatePoliPreview('Lansia')" {{ $initialPoli === 'Lansia' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/70 peer-checked:ring-2 peer-checked:ring-indigo-500/20 transition-all">
                            <div class="flex items-center gap-2">
                                <i data-lucide="user-check" class="w-5 h-5 text-indigo-700"></i>
                                <span class="text-xs font-bold text-slate-800">Poli Lansia</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Usia lanjut (lingkar perut, gula darah, kolesterol)</p>
                        </div>
                    </label>
                </div>

                <div class="pt-2">
                    <label for="tgl_kunjungan" class="block text-[13px] font-semibold text-slate-700 mb-1">
                        Tanggal Kunjungan
                    </label>
                    <input
                        id="tgl_kunjungan"
                        name="tgl_kunjungan"
                        type="date"
                        required
                        value="{{ $initialDate }}"
                        onchange="document.getElementById('summaryDate').textContent = this.value;"
                        class="w-full sm:w-60 px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50"
                    >
                </div>
            </div>
        </div>

        {{-- Right Column: Ticket Card Summary & Submission --}}
        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
                <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">
                    Ringkasan Antrean Baru
                </h3>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center space-y-2">
                    <span class="text-xs text-slate-500 uppercase font-semibold">
                        Nomor Antrean Otomatis
                    </span>
                    <div id="previewQueueNumber" class="text-3xl font-mono font-extrabold text-[#0B2B5C] tracking-wider">
                        {{ $nextQueues[$initialPoli] ?? 'BLT-001' }}
                    </div>
                    <div class="pt-1">
                        <span id="previewPoliLabel" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-sky-100/70 text-[#0B2B5C] border border-sky-200">
                            Poli {{ $initialPoli }}
                        </span>
                    </div>
                </div>

                <div class="mt-4 space-y-2 text-xs text-slate-600 border-t border-slate-100 pt-3">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Tanggal:</span>
                        <span id="summaryDate" class="font-semibold text-slate-800">{{ $initialDate }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Status Awal:</span>
                        <span class="text-amber-700 font-semibold bg-amber-50 px-2 py-0.5 rounded text-[11px]">
                            Menunggu Pengukuran
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Penerima Alur:</span>
                        <span class="text-slate-800 font-medium">Kader 2 (Meja 2)</span>
                    </div>
                </div>

                <div class="mt-6">
                    <button
                        id="submitVisitBtn"
                        type="submit"
                        {{ $preSelected ? '' : 'disabled' }}
                        class="w-full justify-center inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-xs font-bold shadow-sm transition-colors cursor-pointer"
                    >
                        <i data-lucide="ticket" class="w-4 h-4"></i>
                        <span>Cetak &amp; Buat Tiket Kunjungan</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Ticket Success Modal --}}
@if ($ticketKunjungan)
<div id="ticketSuccessModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between no-print">
            <div>
                <h3 class="text-base font-bold text-slate-900">Tiket Antrean Kunjungan Berhasil Dibuat</h3>
                <p class="text-xs text-slate-500 mt-0.5">Tiket ini menjadi dasar bagi pasien menuju Pos Pengukuran (Kader 2).</p>
            </div>
            <button type="button" onclick="closeTicketModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-6 space-y-4">
            <div class="p-5 border-2 border-dashed border-sky-300 rounded-xl bg-sky-50/40 text-center space-y-3">
                <div class="flex items-center justify-center gap-1.5 text-xs font-bold text-slate-700">
                    <i data-lucide="building-2" class="w-4 h-4 text-sky-600"></i>
                    <span>POSYANDUCARE — POSYANDU SERUNI</span>
                </div>
                <p class="text-xs text-slate-500">Jl. Radar Baru Blok E 5 RT 04/RW 04</p>

                <div class="py-2">
                    <span class="text-xs text-slate-500 uppercase font-medium">Nomor Antrean Pasien</span>
                    <div class="text-4xl font-extrabold text-[#0B2B5C] font-mono tracking-wider">
                        {{ $ticketKunjungan->no_antrian }}
                    </div>
                    <div class="mt-1">
                        @include('components.poli-badge', ['poli' => $ticketKunjungan->poli])
                    </div>
                </div>

                <div class="border-t border-sky-200 pt-3 text-xs text-left space-y-1">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nama Pasien:</span>
                        <span class="font-bold text-slate-800">{{ $ticketKunjungan->pasien?->nama_pasien }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">NIK:</span>
                        <span class="font-mono text-slate-700">{{ $ticketKunjungan->pasien?->nik }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Waktu Cetak:</span>
                        <span class="text-slate-700">{{ $ticketKunjungan->created_at?->format('H:i:s') }} WIB</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 no-print">
                <button
                    type="button"
                    onclick="window.print()"
                    class="px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 border border-slate-200 rounded-lg flex items-center gap-1.5"
                >
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Bukti Fisik</span>
                </button>
                <a href="{{ route('kader1.antrean') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold">
                    <span>Lihat di Antrean</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const NEXT_QUEUES = @json($nextQueues);

    function filterPasienRows() {
        const q = (document.getElementById('pasienSearchInput').value || '').toLowerCase();
        document.querySelectorAll('.pasien-pick-row').forEach(row => {
            const match = (row.dataset.search || '').includes(q);
            row.style.display = match ? 'flex' : 'none';
        });
    }

    function pickPatient(id, nama, nik, jk, tglLahir, alamat) {
        document.getElementById('selected_pasien_id').value = id;
        document.getElementById('selPasienNama').textContent = nama;
        document.getElementById('selPasienNik').textContent = nik;
        document.getElementById('selPasienGender').textContent = jk === 'L' ? 'Laki-laki' : 'Perempuan';
        document.getElementById('selPasienLahir').textContent = tglLahir;
        document.getElementById('selPasienAlamat').textContent = alamat;

        document.getElementById('selectedPatientBanner').classList.remove('hidden');
        document.getElementById('patientPickerBox').classList.add('hidden');
        document.getElementById('submitVisitBtn').disabled = false;

        // Smart suggestion for poli
        const birthYear = new Date(tglLahir).getFullYear();
        const ageYears = new Date().getFullYear() - birthYear;
        let suggestedPoli = 'Balita';
        if (ageYears <= 5) suggestedPoli = 'Balita';
        else if (ageYears >= 55) suggestedPoli = 'Lansia';
        else if (jk === 'P') suggestedPoli = 'Ibu Hamil';

        const radio = document.querySelector(`input[name="poli"][value="${suggestedPoli}"]`);
        if (radio) {
            radio.checked = true;
            updatePoliPreview(suggestedPoli);
        }
    }

    function clearSelectedPatient() {
        document.getElementById('selected_pasien_id').value = '';
        document.getElementById('selectedPatientBanner').classList.add('hidden');
        document.getElementById('patientPickerBox').classList.remove('hidden');
        document.getElementById('submitVisitBtn').disabled = true;
    }

    function updatePoliPreview(poli) {
        document.getElementById('previewQueueNumber').textContent = NEXT_QUEUES[poli] || '---';
        const badge = document.getElementById('previewPoliLabel');
        badge.textContent = 'Poli ' + poli;
        if (poli === 'Balita') {
            badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-sky-100/70 text-[#0B2B5C] border border-sky-200';
        } else if (poli === 'Ibu Hamil') {
            badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-pink-100/70 text-pink-800 border border-pink-200';
        } else {
            badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-indigo-100/70 text-indigo-800 border border-indigo-200';
        }
    }

    function closeTicketModal() {
        const modal = document.getElementById('ticketSuccessModal');
        if (modal) modal.remove();
    }
</script>
@endpush

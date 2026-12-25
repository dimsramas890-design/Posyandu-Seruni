    @extends('layouts.app')

@section('title', 'Daftar Antrean — PosyanduCare')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200 no-print">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B2B5C] tracking-tight">
                Daftar Antrean Pendaftaran
            </h1>
        </div>
        <a href="{{ route('kader1.kunjungan') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold shadow-sm">
            <i data-lucide="calendar-plus" class="w-4 h-4"></i>
            <span>Pendaftaran Kunjungan Baru</span>
        </a>
    </div>

    {{-- Summary Strip --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 no-print">
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-500 block">Total Terdaftar</span>
            <span class="text-lg font-bold text-slate-800">{{ $counts['total'] }}</span>
        </div>
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-[11px] text-amber-700 block">Menunggu Ukur</span>
            <span class="text-lg font-bold text-amber-600">{{ $counts['menunggu'] }}</span>
        </div>
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-[11px] text-blue-700 block">Sedang Diproses</span>
            <span class="text-lg font-bold text-blue-600">{{ $counts['proses'] }}</span>
        </div>
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-500 block">Selesai</span>
            <span class="text-lg font-bold text-sky-600">{{ $counts['selesai'] }}</span>
        </div>
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-xs text-slate-500 block">Batal</span>
            <span class="text-lg font-bold text-rose-600">{{ $counts['batal'] }}</span>
        </div>
    </div>

    {{-- Filter and Search Bar --}}
    <form method="GET" action="{{ route('kader1.antrean') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs space-y-3 no-print">
        <div class="flex flex-col lg:flex-row gap-3 items-center justify-between">
            <div class="relative w-full lg:w-80">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nomor antrean atau nama pasien..."
                    class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-[13px] focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50/50"
                >
            </div>

            <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto">
                <input
                    type="date"
                    name="tgl"
                    value="{{ $dateFilter === 'semua' ? '' : $dateFilter }}"
                    class="px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50"
                >

                <select name="poli" onchange="this.form.submit()" class="px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50 text-slate-700">
                    <option value="Semua" {{ $poliFilter === 'Semua' ? 'selected' : '' }}>Semua Poli Layanan</option>
                    <option value="Balita" {{ $poliFilter === 'Balita' ? 'selected' : '' }}>Poli Balita</option>
                    <option value="Ibu Hamil" {{ $poliFilter === 'Ibu Hamil' ? 'selected' : '' }}>Poli Ibu Hamil</option>
                    <option value="Lansia" {{ $poliFilter === 'Lansia' ? 'selected' : '' }}>Poli Lansia</option>
                </select>

                <select name="status" onchange="this.form.submit()" class="px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50 text-slate-700">
                    <option value="Semua" {{ $statusFilter === 'Semua' ? 'selected' : '' }}>Semua Status</option>
                    @foreach (['Menunggu Pengukuran', 'Sedang Diukur', 'Menunggu Bidan', 'Sedang Ditinjau', 'Selesai', 'Batal'] as $st)
                        <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">
                    Filter
                </button>
                <a href="{{ route('kader1.antrean', ['tgl' => 'semua']) }}" class="px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-600 hover:bg-slate-50">
                    Semua Tanggal
                </a>
            </div>
        </div>
    </form>

    {{-- Table Data --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden no-print">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-semibold text-slate-500 uppercase">
                        <th class="py-3 px-4">No. Antrean</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">NIK</th>
                        <th class="py-3 px-4">Poli</th>
                        <th class="py-3 px-4">Status Alur</th>
                        <th class="py-3 px-4">Waktu Daftar</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @forelse ($kunjungans as $k)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-[#0B2B5C]">{{ $k->no_antrian }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $k->pasien?->nama_pasien ?? 'Pasien #' . $k->id_pasien }}</td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $k->pasien?->nik ?? '-' }}</td>
                            <td class="py-3 px-4">@include('components.poli-badge', ['poli' => $k->poli])</td>
                            <td class="py-3 px-4">@include('components.status-badge', ['status' => $k->status, 'size' => 'sm'])</td>
                            <td class="py-3 px-4 text-slate-500 text-[11px]">
                                {{ $k->tgl_kunjungan }} • {{ $k->created_at?->format('H:i') }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        onclick="openPrintSlip({
                                            no: {{ json_encode($k->no_antrian) }},
                                            poli: {{ json_encode($k->poli) }},
                                            nama: {{ json_encode($k->pasien?->nama_pasien ?? '-') }},
                                            nik: {{ json_encode($k->pasien?->nik ?? '-') }},
                                            tgl: {{ json_encode($k->tgl_kunjungan) }},
                                            status: {{ json_encode($k->status) }}
                                        })"
                                        title="Cetak Ulang Tiket"
                                        class="p-1.5 text-slate-700 hover:bg-slate-100 rounded-md border border-slate-200 transition-colors"
                                    >
                                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                                    </button>
                                    @if ($k->status !== 'Selesai' && $k->status !== 'Batal')
                                        <button
                                            type="button"
                                            onclick="openCancelModal({{ $k->id_kunjungan }}, {{ json_encode($k->no_antrian) }}, {{ json_encode($k->pasien?->nama_pasien ?? '-') }})"
                                            title="Batalkan Kunjungan"
                                            class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-md border border-rose-200 transition-colors"
                                        >
                                            <i data-lucide="circle-x" class="w-3.5 h-3.5"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Tidak ada data antrean pada filter tanggal dan status ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Ticket Slip Modal --}}
<div id="printTicketModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between no-print">
            <div>
                <h3 class="text-base font-bold text-slate-900">Tiket Antrean Pasien</h3>
                <p class="text-xs text-slate-500 mt-0.5">Bukti pendaftaran resmi Posyandu Seruni.</p>
            </div>
            <button type="button" onclick="closePrintSlip()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-6 space-y-4">
            <div class="p-6 border-2 border-dashed border-sky-300 rounded-xl bg-sky-50/30 text-center space-y-3">
                <div class="flex items-center justify-center gap-1.5 text-xs font-bold text-slate-700">
                    <i data-lucide="building-2" class="w-4 h-4 text-sky-600"></i>
                    <span>POSYANDUCARE — POSYANDU SERUNI</span>
                </div>
                <p class="text-xs text-slate-500">Jl. Radar Baru Blok E 5 RT 04/RW 04</p>

                <div class="py-3">
                    <span class="text-xs text-slate-500 uppercase font-medium">Nomor Antrean</span>
                    <div id="slipNo" class="text-4xl font-extrabold text-[#0B2B5C] font-mono tracking-wider">-</div>
                    <div id="slipPoli" class="mt-1 text-xs font-bold text-[#0B2B5C]">-</div>
                </div>

                <div class="border-t border-sky-200 pt-3 text-xs text-left space-y-1">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nama Pasien:</span>
                        <span id="slipNama" class="font-bold text-slate-800">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">NIK:</span>
                        <span id="slipNik" class="font-mono text-slate-700">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tanggal:</span>
                        <span id="slipTgl" class="text-slate-700">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Status Saat Ini:</span>
                        <span id="slipStatus" class="font-semibold text-[#0B2B5C]">-</span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 no-print">
                <button type="button" onclick="window.print()" class="px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 border border-slate-200 rounded-lg inline-flex items-center gap-1.5">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak Lembar</span>
                </button>
                <button type="button" onclick="closePrintSlip()" class="px-4 py-2 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold">
                    Selesai
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Cancel Confirmation Modal --}}
<div id="cancelVisitModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs no-print">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Konfirmasi Batalkan Kunjungan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Status kunjungan akan diubah menjadi 'Batal'.</p>
            </div>
            <button type="button" onclick="closeCancelModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="cancelVisitForm" method="POST" action="#" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="status" value="Batal">
            <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2.5">
                <i data-lucide="triangle-alert" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                <div>
                    <p class="font-semibold">Batalkan nomor antrean ini?</p>
                    <p class="mt-1">
                        No: <strong id="cancelNo">-</strong> — Pasien: <strong id="cancelNama">-</strong>
                    </p>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeCancelModal()" class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Kembali
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                    Ya, Batalkan Kunjungan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const CANCEL_BASE_URL = "{{ url('/kader1/antrean') }}";

    function openPrintSlip(data) {
        document.getElementById('slipNo').textContent = data.no;
        document.getElementById('slipPoli').textContent = 'Poli ' + data.poli;
        document.getElementById('slipNama').textContent = data.nama;
        document.getElementById('slipNik').textContent = data.nik;
        document.getElementById('slipTgl').textContent = data.tgl;
        document.getElementById('slipStatus').textContent = data.status;

        const modal = document.getElementById('printTicketModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePrintSlip() {
        const modal = document.getElementById('printTicketModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openCancelModal(id, no, nama) {
        document.getElementById('cancelNo').textContent = no;
        document.getElementById('cancelNama').textContent = nama;
        document.getElementById('cancelVisitForm').action = CANCEL_BASE_URL + '/' + id + '/status';
        const modal = document.getElementById('cancelVisitModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCancelModal() {
        const modal = document.getElementById('cancelVisitModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush

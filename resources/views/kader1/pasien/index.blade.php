@extends('layouts.app')

@section('title', 'Data Pasien — PosyanduCare')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B2B5C] tracking-tight">
                Data Pasien Posyandu
            </h1>
        </div>
        <a href="{{ route('kader1.pasien.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold transition-colors shadow-sm">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pasien Baru</span>
        </a>
    </div>

    {{-- Filter and Search Bar --}}
    <form method="GET" action="{{ route('kader1.pasien') }}" class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs flex flex-col md:flex-row gap-3 items-center justify-between">
        <div class="relative w-full md:w-96">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari berdasarkan nama pasien, NIK, atau alamat..."
                class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-lg text-[13px] focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50/50"
            >
        </div>

        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <i data-lucide="filter" class="w-4 h-4 text-slate-400 shrink-0"></i>
            <select
                name="jk"
                onchange="this.form.submit()"
                class="px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50 focus:ring-sky-500 text-slate-700"
            >
                <option value="Semua" {{ $gender === 'Semua' ? 'selected' : '' }}>Semua Jenis Kelamin</option>
                <option value="L" {{ $gender === 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ $gender === 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            <select
                name="umur"
                onchange="this.form.submit()"
                class="px-3 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50 focus:ring-sky-500 text-slate-700"
            >
                <option value="Semua" {{ $ageFilter === 'Semua' ? 'selected' : '' }}>Semua Umur</option>
                <option value="balita" {{ $ageFilter === 'balita' ? 'selected' : '' }}>Balita (0–5 th)</option>
                <option value="anak_remaja" {{ $ageFilter === 'anak_remaja' ? 'selected' : '' }}>Anak &amp; Remaja (6–17 th)</option>
                <option value="dewasa" {{ $ageFilter === 'dewasa' ? 'selected' : '' }}>Dewasa (18–59 th)</option>
                <option value="lansia" {{ $ageFilter === 'lansia' ? 'selected' : '' }}>Lansia (&ge; 60 th)</option>
            </select>
            <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">
                Cari
            </button>
            @if ($search !== '' || $gender !== 'Semua' || $ageFilter !== 'Semua')
                <a href="{{ route('kader1.pasien') }}" class="px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif
            <span class="text-xs text-slate-500 ml-1">
                Total: <strong>{{ $pasiens->count() }}</strong> Pasien
            </span>
        </div>
    </form>

    {{-- Table Data --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[11px] font-semibold text-slate-500 uppercase">
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">NIK</th>
                        <th class="py-3 px-4">Gender &amp; Usia</th>
                        <th class="py-3 px-4">Alamat Domisili</th>
                        <th class="py-3 px-4 text-right">Aksi Operasional</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-[13px] text-slate-700">
                    @forelse ($pasiens as $p)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono text-slate-600 font-semibold">{{ $p->id_pasien }}</td>
                            <td class="py-3 px-4 font-medium text-slate-900">
                                <div>{{ $p->nama_pasien }}</div>
                                <div class="text-[11px] text-slate-600 flex items-center gap-1 mt-0.5">
                                    <i data-lucide="calendar" class="w-3 h-3 text-slate-400"></i>
                                    <span>Lahir: {{ \Carbon\Carbon::parse($p->tgl_lahir)->format('Y-m-d') }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-700">{{ $p->nik }}</td>
                            <td class="py-3 px-4">
                                <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold mr-1.5 {{ $p->jenis_kelamin === 'L' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-pink-50 text-pink-700 border border-pink-200' }}">
                                    {{ $p->jenis_kelamin }}
                                </span>
                                <span class="text-xs text-slate-500">{{ $p->usiaLabel() }}</span>
                            </td>
                            <td class="py-3 px-4 max-w-xs truncate text-slate-600">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                                    <span class="truncate">{{ $p->alamat }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('kader1.kunjungan', ['pasienId' => $p->id_pasien]) }}"
                                        title="Daftarkan Kunjungan Hari Ini"
                                        class="p-1.5 text-sky-600 hover:bg-sky-50 rounded-md border border-sky-200 transition-colors inline-flex items-center gap-1 text-[11px] font-medium"
                                    >
                                        <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
                                        <span class="hidden xl:inline">Kunjungan</span>
                                    </a>
                                    <a
                                        href="{{ route('kader1.pasien.edit', ['id' => $p->id_pasien]) }}"
                                        title="Ubah Data Pasien"
                                        class="p-1.5 text-slate-600 hover:bg-slate-100 rounded-md border border-slate-200 transition-colors"
                                    >
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </a>
                                    <button
                                        type="button"
                                        onclick="openDeleteModal({{ $p->id_pasien }}, {{ json_encode($p->nama_pasien) }}, {{ json_encode($p->nik) }})"
                                        title="Hapus Pasien"
                                        class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-md border border-rose-200 transition-colors"
                                    >
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Tidak ditemukan data pasien yang sesuai pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Confirmation Modal Delete --}}
<div id="deletePasienModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Data Pasien</h3>
                <p class="text-xs text-slate-500 mt-0.5">Tindakan ini akan menghapus data pasien secara permanen.</p>
            </div>
            <button type="button" onclick="closeDeleteModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="deletePasienForm" method="POST" action="#" class="p-6 space-y-4">
            @csrf
            @method('DELETE')
            <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2.5">
                <i data-lucide="circle-alert" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                <div>
                    <p class="font-semibold">Apakah Anda yakin ingin menghapus data pasien ini?</p>
                    <p class="mt-1">
                        Nama: <strong id="delPasienName">-</strong> (NIK: <span id="delPasienNik">-</span>)
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeDeleteModal()" class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Batalkan
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                    Ya, Hapus Data Pasien
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const DELETE_BASE_URL = "{{ url('/kader1/pasien') }}";

    function openDeleteModal(id, nama, nik) {
        document.getElementById('delPasienName').textContent = nama;
        document.getElementById('delPasienNik').textContent = nik;
        document.getElementById('deletePasienForm').action = DELETE_BASE_URL + '/' + id;
        const modal = document.getElementById('deletePasienModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deletePasienModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush

@php
    $counters = $navCounters ?? [
        'totalPasien' => 0,
        'waitingMeasurementCount' => 0,
        'inMeasurementCount' => 0,
        'waitingBidanCount' => 0,
    ];
    $activeLink = 'bg-white/15 text-white shadow-sm border border-sky-400/25';
    $idleLink = 'text-blue-100/80 hover:bg-white/10 hover:text-white border border-transparent';
    $activeIconWrap = 'bg-sky-500 text-white shadow-xs';
    $idleIconWrap = 'bg-white/10 text-blue-200';
@endphp

<div id="sidebarBackdrop" onclick="closeSidebar()" class="hidden fixed inset-0 z-40 bg-slate-900/50 lg:hidden no-print"></div>

<aside
    id="appSidebar"
    class="fixed top-0 bottom-0 left-0 z-40 w-64 bg-gradient-to-b from-[#0C3066] to-[#08224A] text-white border-r border-slate-900/20 transition-all duration-200 ease-in-out -translate-x-full lg:static lg:translate-x-0 flex flex-col shrink-0 no-print"
>
    {{-- Top Brand Header --}}
    <div class="px-4 pt-4 pb-3.5 border-b border-white/10 relative shrink-0">
        <button
            type="button"
            onclick="closeSidebar()"
            class="lg:hidden absolute top-3.5 right-3.5 p-1.5 rounded-lg text-blue-200 hover:text-white hover:bg-white/10"
        >
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>

        <div class="sidebar-brand-wrap flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-white to-sky-50 text-sky-600 flex items-center justify-center shadow-md shadow-sky-950/20 ring-2 ring-white/20 shrink-0">
                <i data-lucide="heart-pulse" class="w-5 h-5"></i>
            </div>
            <div class="sidebar-label min-w-0">
                <span class="block text-base font-extrabold tracking-tight text-white truncate">
                    Posyandu<span class="text-sky-300">Care</span>
                </span>
            </div>
        </div>
    </div>

    {{-- Scrollable Navigation --}}
    <nav class="flex-1 px-3 py-3 overflow-y-auto space-y-1">
        @if ($activeRole === 'Kader 1')
            @php $isDash = request()->routeIs('kader1.dashboard'); @endphp
            <a href="{{ route('kader1.dashboard') }}" title="Dashboard" class="sidebar-nav-item flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isDash ? $activeLink : $idleLink }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isDash ? $activeIconWrap : $idleIconWrap }}">
                    <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                </span>
                <span class="sidebar-label truncate">Dashboard</span>
            </a>

            @php $isPasien = request()->routeIs('kader1.pasien') || request()->routeIs('kader1.pasien.edit'); @endphp
            <a href="{{ route('kader1.pasien') }}" title="Data Pasien" class="sidebar-nav-item flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isPasien ? $activeLink : $idleLink }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isPasien ? $activeIconWrap : $idleIconWrap }}">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                    </span>
                    <span class="sidebar-label truncate">Data Pasien</span>
                </div>
                <span class="sidebar-label text-[11px] px-2 py-0.5 rounded-full font-bold bg-sky-500/25 text-sky-100">
                    {{ $counters['totalPasien'] }}
                </span>
            </a>

            @php $isCreate = request()->routeIs('kader1.pasien.create'); @endphp
            <a href="{{ route('kader1.pasien.create') }}" title="Tambah Pasien" class="sidebar-nav-item flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isCreate ? $activeLink : $idleLink }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isCreate ? $activeIconWrap : $idleIconWrap }}">
                    <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                </span>
                <span class="sidebar-label truncate">Tambah Pasien</span>
            </a>

            @php $isKunjungan = request()->routeIs('kader1.kunjungan'); @endphp
            <a href="{{ route('kader1.kunjungan') }}" title="Pendaftaran Kunjungan" class="sidebar-nav-item flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isKunjungan ? $activeLink : $idleLink }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isKunjungan ? $activeIconWrap : $idleIconWrap }}">
                    <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i>
                </span>
                <span class="sidebar-label truncate">Pendaftaran Kunjungan</span>
            </a>

            @php $isAntrean = request()->routeIs('kader1.antrean'); @endphp
            <a href="{{ route('kader1.antrean') }}" title="Daftar Antrean" class="sidebar-nav-item flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isAntrean ? $activeLink : $idleLink }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isAntrean ? $activeIconWrap : $idleIconWrap }}">
                        <i data-lucide="list-ordered" class="w-3.5 h-3.5"></i>
                    </span>
                    <span class="sidebar-label truncate">Daftar Antrean</span>
                </div>
                <span class="sidebar-label text-[11px] px-2 py-0.5 rounded-full font-bold bg-sky-500/25 text-sky-100">
                    {{ $counters['waitingMeasurementCount'] }}
                </span>
            </a>
        @elseif ($activeRole === 'Kader 2')
            @php $isDash2 = request()->routeIs('kader2.dashboard'); @endphp
            <a href="{{ route('kader2.dashboard') }}" title="Dashboard" class="sidebar-nav-item flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isDash2 ? $activeLink : $idleLink }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isDash2 ? $activeIconWrap : $idleIconWrap }}">
                    <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                </span>
                <span class="sidebar-label truncate">Dashboard</span>
            </a>

            @php $isAntrean2 = request()->routeIs('kader2.antrean'); @endphp
            <a href="{{ route('kader2.antrean') }}" title="Antrean Pengukuran" class="sidebar-nav-item flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isAntrean2 ? $activeLink : $idleLink }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isAntrean2 ? $activeIconWrap : $idleIconWrap }}">
                        <i data-lucide="scale" class="w-3.5 h-3.5"></i>
                    </span>
                    <span class="sidebar-label truncate">Antrean Pengukuran</span>
                </div>
                <span class="sidebar-label text-[11px] px-2 py-0.5 rounded-full font-bold bg-sky-500/25 text-sky-100">
                    {{ $counters['waitingMeasurementCount'] + $counters['inMeasurementCount'] }}
                </span>
            </a>

            <div class="sidebar-label pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-blue-300/70">
                Formulir Pengukuran
            </div>

            @php $isBalita = request()->routeIs('kader2.pengukuran.balita'); @endphp
            <a href="{{ route('kader2.pengukuran.balita') }}" title="Pengukuran Balita" class="sidebar-nav-item flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isBalita ? $activeLink : $idleLink }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isBalita ? $activeIconWrap : $idleIconWrap }}">
                    <i data-lucide="baby" class="w-3.5 h-3.5"></i>
                </span>
                <span class="sidebar-label truncate">Pengukuran Balita</span>
            </a>

            @php $isIbu = request()->routeIs('kader2.pengukuran.ibu-hamil'); @endphp
            <a href="{{ route('kader2.pengukuran.ibu-hamil') }}" title="Pengukuran Ibu Hamil" class="sidebar-nav-item flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isIbu ? $activeLink : $idleLink }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isIbu ? $activeIconWrap : $idleIconWrap }}">
                    <i data-lucide="heart-handshake" class="w-3.5 h-3.5"></i>
                </span>
                <span class="sidebar-label truncate">Pengukuran Ibu Hamil</span>
            </a>

            @php $isLansia = request()->routeIs('kader2.pengukuran.lansia'); @endphp
            <a href="{{ route('kader2.pengukuran.lansia') }}" title="Pengukuran Lansia" class="sidebar-nav-item flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isLansia ? $activeLink : $idleLink }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isLansia ? $activeIconWrap : $idleIconWrap }}">
                    <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                </span>
                <span class="sidebar-label truncate">Pengukuran Lansia</span>
            </a>
        @elseif ($activeRole === 'Bidan')
            @php $isDashBidan = request()->routeIs('bidan.dashboard'); @endphp
            <a href="{{ route('bidan.dashboard') }}" title="Dashboard" class="sidebar-nav-item flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isDashBidan ? $activeLink : $idleLink }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isDashBidan ? $activeIconWrap : $idleIconWrap }}">
                    <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                </span>
                <span class="sidebar-label truncate">Dashboard</span>
            </a>

            @php $isPeriksa = request()->routeIs('bidan.pemeriksaan*'); @endphp
            <a href="{{ route('bidan.pemeriksaan') }}" title="Daftar Pemeriksaan" class="sidebar-nav-item flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isPeriksa ? $activeLink : $idleLink }}">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isPeriksa ? $activeIconWrap : $idleIconWrap }}">
                        <i data-lucide="stethoscope" class="w-3.5 h-3.5"></i>
                    </span>
                    <span class="sidebar-label truncate">Daftar Pemeriksaan</span>
                </div>
                <span class="sidebar-label text-[11px] px-2 py-0.5 rounded-full font-bold bg-sky-500/25 text-sky-100">
                    {{ $counters['waitingBidanCount'] }}
                </span>
            </a>

            @php $isRiwayat = request()->routeIs('bidan.riwayat*'); @endphp
            <a href="{{ route('bidan.riwayat') }}" title="Riwayat Pemeriksaan" class="sidebar-nav-item flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-semibold transition-all {{ $isRiwayat ? $activeLink : $idleLink }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ $isRiwayat ? $activeIconWrap : $idleIconWrap }}">
                    <i data-lucide="file-clock" class="w-3.5 h-3.5"></i>
                </span>
                <span class="sidebar-label truncate">Riwayat Pemeriksaan</span>
            </a>
        @endif
    </nav>

    {{-- Bottom Decorative Info Card --}}
    <div class="p-3 shrink-0">
        <div class="sidebar-footer-card p-3 rounded-2xl bg-white/10 border border-white/15 relative overflow-hidden">
            <div class="relative z-10">
                <div class="sidebar-footer-icon w-7 h-7 rounded-lg bg-sky-500 text-white flex items-center justify-center mb-1.5 shadow-xs">
                    <i data-lucide="heart" class="w-3.5 h-3.5"></i>
                </div>
                <p class="sidebar-label text-xs font-bold text-white">PosyanduCare</p>
                <p class="sidebar-label text-[11px] text-blue-100/80 leading-snug mt-0.5">
                    untuk pelayanan kesehatan ibu, anak &amp; lansia Indonesia
                </p>
            </div>
            <div class="sidebar-label absolute -bottom-4 -right-4 w-20 h-20 rounded-full bg-sky-400/10 pointer-events-none"></div>
        </div>
    </div>
</aside>

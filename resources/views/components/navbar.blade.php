@php
    $roleBadgeClasses = match ($activeRole) {
        'Kader 1' => 'bg-sky-50 text-[#0B2B5C] border-sky-200',
        'Kader 2' => 'bg-sky-50 text-sky-800 border-sky-200',
        'Bidan' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $avatarCircleClasses = match ($activeRole) {
        'Kader 1' => 'bg-sky-100 text-[#0B2B5C] border-sky-200',
        'Kader 2' => 'bg-sky-100 text-sky-800 border-sky-200',
        'Bidan' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        default => 'bg-slate-100 text-slate-800 border-slate-200',
    };

    $avatarSolidClasses = match ($activeRole) {
        'Kader 1' => 'bg-sky-600 text-white',
        'Kader 2' => 'bg-sky-600 text-white',
        default => 'bg-indigo-600 text-white',
    };

    $userName = $currentUser->nama_user ?? 'Petugas';
    $userEmail = $currentUser->email_user ?? '';
    $userAddress = $currentUser->alamat_user ?? '';
    $initial = strtoupper(mb_substr($userName, 0, 1));
@endphp

<header class="h-16 shrink-0 bg-white/95 backdrop-blur border-b border-slate-200/70 px-4 sm:px-6 flex items-center justify-between z-30 no-print">
    {{-- Sidebar Toggle & Location Info --}}
    <div class="flex items-center gap-3">
        <button
            type="button"
            onclick="toggleSidebar()"
            class="p-2 rounded-xl text-slate-600 hover:bg-sky-50 hover:text-blue-700 transition-colors cursor-pointer"
            aria-label="Toggle Menu"
        >
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>

        <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500">
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-blue-700 border border-sky-200">
                {{ $activeRole }}
            </span>
            <span class="text-slate-300">•</span>
            <span class="font-medium text-slate-500">Posyandu Seruni, RW 04 Radar Baru</span>
        </div>
    </div>

    {{-- Role-Isolated Officer Profile Menu --}}
    <div class="relative">
        <button
            type="button"
            onclick="toggleProfileDropdown()"
            class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl border border-slate-200/90 hover:border-sky-300 bg-white hover:bg-slate-50/70 transition-all shadow-xs"
        >
            <div class="w-8 h-8 rounded-full border font-bold text-xs flex items-center justify-center {{ $avatarCircleClasses }}">
                {{ $initial }}
            </div>
            <div class="hidden sm:block text-left leading-tight">
                <p class="text-xs font-bold text-slate-800 max-w-[170px] truncate">{{ $userName }}</p>
                <p class="text-[11px] font-semibold flex items-center gap-1 {{ $activeRole === 'Kader 1' ? 'text-sky-600' : ($activeRole === 'Kader 2' ? 'text-sky-700' : 'text-indigo-700') }}">
                    <i data-lucide="shield-check" class="w-3 h-3"></i>
                    <span>{{ $activeRole }}</span>
                </p>
            </div>
            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 ml-1"></i>
        </button>

        {{-- Dropdown Menu --}}
        <div
            id="profileDropdownBackdrop"
            onclick="closeProfileDropdown()"
            class="hidden fixed inset-0 z-40"
        ></div>

        <div
            id="profileDropdownMenu"
            class="hidden absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-xl border border-slate-200/80 p-2.5 z-50"
        >
            <div class="p-3.5 bg-[#F4F7FB] rounded-xl border border-slate-200/70 mb-2">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl font-bold flex items-center justify-center text-sm shadow-xs shrink-0 {{ $avatarSolidClasses }}">
                        {{ $initial }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-[13px] font-bold text-[#0B2B5C] truncate">{{ $userName }}</p>
                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full font-semibold border text-[11px] {{ $roleBadgeClasses }}">
                            {{ $activeRole }}
                        </span>
                    </div>
                </div>

                <div class="pt-2.5 mt-2.5 border-t border-slate-200/70 flex items-start gap-1.5 text-slate-600 text-xs">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-sky-600 shrink-0 mt-0.5"></i>
                    <span class="leading-snug">{{ $userAddress ?: 'Jl. Radar Baru Blok E 5 RT 04/RW 04' }}</span>
                </div>
            </div>

            <div class="space-y-1">
                <button
                    type="button"
                    onclick="openChangePasswordModal()"
                    class="w-full text-left px-3 py-2.5 text-[13px] font-medium text-slate-700 hover:bg-slate-100 rounded-xl flex items-center gap-2.5 transition-colors cursor-pointer"
                >
                    <i data-lucide="key-round" class="w-4 h-4 text-sky-600"></i>
                    <span>Ubah Kata Sandi</span>
                </button>

                <div class="border-t border-slate-100 my-1"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full text-left px-3 py-2.5 text-[13px] font-semibold text-rose-600 hover:bg-rose-50 rounded-xl flex items-center gap-2.5 transition-colors cursor-pointer"
                    >
                        <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

{{-- Modal Ubah Kata Sandi --}}
@php
    $openPasswordModal = session('password_success') || $errors->has('new_password');
@endphp
<div
    id="changePasswordModal"
    class="{{ $openPasswordModal ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs no-print"
>
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Ubah Kata Sandi Petugas</h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui kata sandi untuk akun {{ $userName }} ({{ $activeRole }}).</p>
            </div>
            <button type="button" onclick="closeChangePasswordModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('password.change') }}" class="p-6 space-y-4">
            @csrf

            @if ($errors->has('new_password'))
                <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                    <i data-lucide="circle-alert" class="w-4 h-4 shrink-0"></i>
                    <span>{{ $errors->first('new_password') }}</span>
                </div>
            @endif

            @if (session('password_success'))
                <div class="p-3 rounded-lg bg-sky-50 border border-sky-200 text-[#0B2B5C] text-xs flex items-center gap-2">
                    <i data-lucide="circle-check" class="w-4 h-4 shrink-0 text-sky-600"></i>
                    <span>{{ session('password_success') }}</span>
                </div>
            @endif

            <div>
                <label for="nav_new_password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                <div class="relative">
                    <input
                        id="nav_new_password"
                        name="new_password"
                        type="password"
                        required
                        minlength="6"
                        placeholder="Minimal 6 karakter"
                        class="w-full px-3.5 py-2 pr-10 border border-slate-200 rounded-lg text-xs bg-slate-50/50 focus:ring-2 focus:ring-sky-500 focus:outline-none"
                    >
                    <button
                        type="button"
                        onclick="toggleNavPasswordVisibility()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                    >
                        <i id="navEyeIcon" data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <div>
                <label for="nav_new_password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                <input
                    id="nav_new_password_confirmation"
                    name="new_password_confirmation"
                    type="password"
                    required
                    minlength="6"
                    placeholder="Ulangi kata sandi baru"
                    class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-xs bg-slate-50/50 focus:ring-2 focus:ring-sky-500 focus:outline-none"
                >
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button
                    type="button"
                    onclick="closeChangePasswordModal()"
                    class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold shadow-xs"
                >
                    <i data-lucide="circle-check" class="w-4 h-4"></i>
                    <span>Simpan Sandi Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — PosyanduCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('components.assets')
</head>
<body class="h-screen overflow-hidden flex flex-col bg-gradient-to-br from-slate-50 via-sky-50/70 to-blue-100/50 text-slate-800 relative">
    @php
        $openForgotModal = session('open_forgot_modal', false);
    @endphp

    {{-- Ambient Decorative Glow Orbs (Pure Tailwind) --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-28 -left-28 w-96 h-96 rounded-full bg-sky-300/25 blur-3xl"></div>
        <div class="absolute top-1/3 -right-32 w-[28rem] h-[28rem] rounded-full bg-blue-300/25 blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/3 w-96 h-96 rounded-full bg-indigo-200/25 blur-3xl"></div>
    </div>

    {{-- Top Navy Header Bar --}}
    <header class="w-full shrink-0 bg-[#0B2B5C] text-white shadow-md relative z-10">
        <div class="w-full px-5 sm:px-8 h-14 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <i data-lucide="heart-pulse" class="w-5 h-5 text-sky-400"></i>
                </div>
                <div class="leading-tight">
                    <span class="block text-sm font-extrabold tracking-wide uppercase">POSYANDUCARE</span>
                    <span class="block text-[10px] font-medium tracking-wider text-blue-200 uppercase">Posyandu Seruni, RW 04</span>
                </div>
            </div>

            <div class="flex items-center gap-2 text-xs font-medium text-blue-100 bg-white/10 px-3 py-1.5 rounded-full border border-white/15">
                <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                <span class="hidden sm:inline">Sistem Pelayanan Posyandu Terpadu</span>
                <span class="sm:hidden">Posyandu Seruni</span>
            </div>
        </div>
    </header>

    {{-- Main Centered Attractive Login Card --}}
    <main class="flex-1 overflow-y-auto flex items-center justify-center p-4 sm:p-6 relative z-10">
        <div class="w-full max-w-[430px] bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl shadow-blue-950/10 border border-white overflow-hidden">
            {{-- Top Accent Gradient Strip --}}
            <div class="h-1.5 w-full bg-gradient-to-r from-[#0B2B5C] via-sky-500 to-indigo-500"></div>

            <div class="p-7 sm:p-8">
                {{-- Elevated Brand Icon & Title --}}
                <div class="text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#0C3066] to-sky-500 text-white flex items-center justify-center mx-auto mb-4 shadow-lg shadow-sky-500/25 ring-4 ring-sky-50">
                        <i data-lucide="heart-handshake" class="w-8 h-8"></i>
                    </div>
                    <h1 class="text-2xl font-extrabold text-[#0B2B5C] tracking-tight">Selamat Datang</h1>
                    <p class="text-xs sm:text-[13px] text-slate-500 mt-1.5">
                        Masuk ke portal petugas <span class="font-semibold text-slate-700">PosyanduCare</span>
                    </p>
                </div>

                {{-- Error Alert --}}
                @if (session('login_error'))
                    <div class="mt-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                        <i data-lucide="circle-alert" class="w-4 h-4 shrink-0"></i>
                        <span>{{ session('login_error') }}</span>
                    </div>
                @endif

                @if ($errors->has('email_user') || $errors->has('password'))
                    <div class="mt-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                        <i data-lucide="circle-alert" class="w-4 h-4 shrink-0"></i>
                        <span>{{ $errors->first('email_user') ?: $errors->first('password') }}</span>
                    </div>
                @endif

                {{-- Standard Login Form --}}
                <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email_user" class="block text-[13px] font-semibold text-slate-700 mb-1.5">
                            Email
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-sky-600 transition-colors">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input
                                id="email_user"
                                name="email_user"
                                type="email"
                                required
                                autofocus
                                value="{{ old('email_user') }}"
                                placeholder="nama@posyanducare.id"
                                class="block w-full pl-10 pr-3.5 py-2.5 border border-slate-200 rounded-xl text-[13px] font-medium text-slate-800 placeholder:text-slate-400 bg-slate-50/70 focus:bg-white focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500 focus:outline-none transition-all"
                            >
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-[13px] font-semibold text-slate-700">
                                Password
                            </label>
                            <button
                                type="button"
                                onclick="openForgotModal()"
                                class="text-xs font-semibold text-sky-600 hover:text-[#0B2B5C] hover:underline cursor-pointer transition-colors"
                            >
                                Lupa kata sandi?
                            </button>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-sky-600 transition-colors">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                placeholder="Masukkan password Anda"
                                class="block w-full pl-10 pr-10 py-2.5 border border-slate-200 rounded-xl text-[13px] font-medium text-slate-800 placeholder:text-slate-400 bg-slate-50/70 focus:bg-white focus:ring-4 focus:ring-sky-500/15 focus:border-sky-500 focus:outline-none transition-all"
                            >
                            <button
                                type="button"
                                onclick="toggleLoginPassword()"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-sky-600 cursor-pointer transition-colors"
                                title="Lihat / Sembunyikan Password"
                            >
                                <i id="loginEyeIcon" data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-[#0B2B5C] to-[#13428A] hover:from-[#08224A] hover:to-[#0B2B5C] text-white text-sm font-bold shadow-lg shadow-blue-950/20 active:scale-[0.99] transition-all cursor-pointer flex items-center justify-center gap-2"
                        >
                            <span>Masuk</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    {{-- Modal Lupa Kata Sandi --}}
    <div
        id="forgotPasswordModal"
        class="{{ $openForgotModal ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
    >
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-[#0B2B5C]">Pemulihan Kata Sandi Petugas</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Masukkan email dinas Anda dan buat kata sandi baru untuk memulihkan akses.</p>
                </div>
                <button type="button" onclick="closeForgotModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('password.forgot') }}" class="p-6 space-y-4">
                @csrf

                @if (session('forgot_error'))
                    <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                        <i data-lucide="circle-alert" class="w-4 h-4 shrink-0"></i>
                        <span>{{ session('forgot_error') }}</span>
                    </div>
                @endif

                @if ($errors->has('forgot_email') || $errors->has('new_password'))
                    <div class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2">
                        <i data-lucide="circle-alert" class="w-4 h-4 shrink-0"></i>
                        <span>{{ $errors->first('forgot_email') ?: $errors->first('new_password') }}</span>
                    </div>
                @endif

                @if (session('forgot_success'))
                    <div class="p-3 rounded-lg bg-sky-50 border border-sky-200 text-[#0B2B5C] text-xs flex items-center gap-2">
                        <i data-lucide="circle-check" class="w-4 h-4 shrink-0 text-sky-600"></i>
                        <span>{{ session('forgot_success') }}</span>
                    </div>
                @endif

                <div>
                    <label for="forgot_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Petugas</label>
                    <input
                        id="forgot_email"
                        name="forgot_email"
                        type="email"
                        required
                        value="{{ session('forgot_email', old('forgot_email')) }}"
                        placeholder="nama@posyanducare.id"
                        class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50 focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="forgot_new_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                    <input
                        id="forgot_new_password"
                        name="new_password"
                        type="password"
                        required
                        minlength="6"
                        placeholder="Minimal 6 karakter"
                        class="w-full px-3.5 py-2 border border-slate-200 rounded-lg text-[13px] bg-slate-50/50 focus:ring-2 focus:ring-sky-500/30 focus:border-sky-500 focus:outline-none"
                    >
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        onclick="closeForgotModal()"
                        class="px-3.5 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#0B2B5C] hover:bg-[#08224A] text-white text-xs font-semibold shadow-xs"
                    >
                        <i data-lucide="key-round" class="w-4 h-4"></i>
                        <span>Reset Sandi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleLoginPassword() {
            const pwdInput = document.getElementById('password');
            const eyeIcon = document.getElementById('loginEyeIcon');
            const isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            if (eyeIcon) {
                eyeIcon.setAttribute('data-lucide', isHidden ? 'eye-off' : 'eye');
                if (typeof window.initLucideIcons === 'function') {
                    window.initLucideIcons();
                }
            }
        }

        function openForgotModal() {
            const forgotEmail = document.getElementById('forgot_email');
            const loginEmail = document.getElementById('email_user');
            if (forgotEmail && loginEmail && !forgotEmail.value) {
                forgotEmail.value = loginEmail.value;
            }
            const modal = document.getElementById('forgotPasswordModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeForgotModal() {
            const modal = document.getElementById('forgotPasswordModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>

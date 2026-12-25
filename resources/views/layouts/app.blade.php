<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PosyanduCare — Sistem Informasi Pelayanan Posyandu')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('components.assets')
    <style>
        @media (min-width: 1024px) {
            #appSidebar.sidebar-collapsed {
                width: 5rem;
            }
            #appSidebar.sidebar-collapsed .sidebar-label {
                display: none;
            }
            #appSidebar.sidebar-collapsed .sidebar-nav-item {
                justify-content: center;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            #appSidebar.sidebar-collapsed .sidebar-brand-wrap {
                justify-content: center;
            }
            #appSidebar.sidebar-collapsed .sidebar-footer-card {
                padding: 0.75rem;
                display: flex;
                justify-content: center;
            }
            #appSidebar.sidebar-collapsed .sidebar-footer-icon {
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body class="bg-[#F4F7FB] text-slate-900 antialiased overflow-hidden print:overflow-visible">
    <div class="h-screen overflow-hidden flex bg-[#F4F7FB] print:h-auto print:overflow-visible">
        @include('components.sidebar')

        <div class="flex-1 flex flex-col min-w-0 h-full overflow-hidden print:h-auto print:overflow-visible">
            @include('components.navbar')

            <main class="flex-1 overflow-y-auto overflow-x-hidden p-4 sm:p-5 lg:p-6 print:overflow-visible">
                <div class="max-w-7xl mx-auto">
                    @if (session('success'))
                        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm flex items-center justify-between gap-3 no-print shadow-xs">
                            <div class="flex items-center gap-2.5">
                                <i data-lucide="circle-check" class="w-5 h-5 text-emerald-700 shrink-0"></i>
                                <span class="font-semibold">{{ session('success') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between gap-3 no-print shadow-xs">
                            <div class="flex items-center gap-2.5">
                                <i data-lucide="circle-alert" class="w-5 h-5 text-rose-600 shrink-0"></i>
                                <span class="font-semibold">{{ session('error') }}</span>
                            </div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (!sidebar) return;

            if (window.innerWidth >= 1024) {
                const isCollapsed = sidebar.classList.toggle('sidebar-collapsed');
                try {
                    localStorage.setItem('posyanducare_sidebar_collapsed', isCollapsed ? '1' : '0');
                } catch (e) {}
                if (backdrop) backdrop.classList.add('hidden');
            } else {
                sidebar.classList.toggle('-translate-x-full');
                if (backdrop) backdrop.classList.toggle('hidden');
            }
        }

        function closeSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (!sidebar) return;

            if (window.innerWidth >= 1024) {
                sidebar.classList.add('sidebar-collapsed');
                try {
                    localStorage.setItem('posyanducare_sidebar_collapsed', '1');
                } catch (e) {}
            } else {
                sidebar.classList.add('-translate-x-full');
                if (backdrop) backdrop.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('appSidebar');
            if (!sidebar) return;
            try {
                if (window.innerWidth >= 1024 && localStorage.getItem('posyanducare_sidebar_collapsed') === '1') {
                    sidebar.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        });

        function toggleProfileDropdown() {
            const menu = document.getElementById('profileDropdownMenu');
            const backdrop = document.getElementById('profileDropdownBackdrop');
            if (!menu || !backdrop) return;
            menu.classList.toggle('hidden');
            backdrop.classList.toggle('hidden');
        }

        function closeProfileDropdown() {
            const menu = document.getElementById('profileDropdownMenu');
            const backdrop = document.getElementById('profileDropdownBackdrop');
            if (!menu || !backdrop) return;
            menu.classList.add('hidden');
            backdrop.classList.add('hidden');
        }

        function openChangePasswordModal() {
            closeProfileDropdown();
            const modal = document.getElementById('changePasswordModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeChangePasswordModal() {
            const modal = document.getElementById('changePasswordModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function toggleNavPasswordVisibility() {
            const input1 = document.getElementById('nav_new_password');
            const input2 = document.getElementById('nav_new_password_confirmation');
            const isHidden = input1.type === 'password';
            input1.type = isHidden ? 'text' : 'password';
            input2.type = isHidden ? 'text' : 'password';
        }

        function showSuccessAlertAndRedirect(title, message, redirectUrl, seconds = 2) {
            const modal = document.getElementById('globalSuccessModal');
            if (!modal) {
                window.location.href = redirectUrl;
                return;
            }

            const titleEl = document.getElementById('globalSuccessTitle');
            const msgEl = document.getElementById('globalSuccessMessage');
            const countdownEl = document.getElementById('globalSuccessCountdown');
            const barEl = document.getElementById('globalSuccessProgressBar');
            const actionBtn = document.getElementById('globalSuccessActionBtn');

            if (titleEl && title) titleEl.textContent = title;
            if (msgEl && message) msgEl.textContent = message;
            if (actionBtn) {
                actionBtn.onclick = function() {
                    window.location.href = redirectUrl;
                };
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            if (window.lucide) window.lucide.createIcons();

            let timeLeft = seconds;
            if (countdownEl) countdownEl.textContent = timeLeft;
            if (barEl) {
                barEl.style.transition = 'none';
                barEl.style.width = '100%';
                setTimeout(() => {
                    barEl.style.transition = `width ${seconds}s linear`;
                    barEl.style.width = '0%';
                }, 40);
            }

            const interval = setInterval(() => {
                timeLeft -= 1;
                if (countdownEl && timeLeft >= 0) {
                    countdownEl.textContent = timeLeft;
                }
                if (timeLeft <= 0) {
                    clearInterval(interval);
                    window.location.href = redirectUrl;
                }
            }, 1000);
        }

        document.addEventListener('submit', function (e) {
            const form = e.target.closest('form[data-ajax-submit]');
            if (!form) return;

            e.preventDefault();

            const submitter = e.submitter;
            const originalHtml = submitter ? submitter.innerHTML : '';
            if (submitter) {
                submitter.disabled = true;
                submitter.classList.add('opacity-75', 'cursor-wait');
                submitter.innerHTML = `
                    <svg class="animate-spin -ml-0.5 mr-1.5 h-3.5 w-3.5 text-white inline shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Menyimpan...</span>
                `;
            }

            const formData = new FormData(form);
            if (submitter && submitter.name && !formData.has(submitter.name)) {
                formData.append(submitter.name, submitter.value);
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            const formAction = form.getAttribute('action') || window.location.href;
            const formMethod = (form.getAttribute('method') || 'POST').toUpperCase();

            fetch(formAction, {
                method: formMethod,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            })
            .then(async response => {
                const data = await response.json().catch(() => null);
                if (!response.ok) {
                    let errorMsg = 'Terjadi kesalahan saat memproses data.';
                    if (response.status === 422 && data && data.errors) {
                        const list = Object.values(data.errors).flat();
                        errorMsg = list.join('\n');
                    } else if (data && data.message) {
                        errorMsg = data.message;
                    }
                    alert(errorMsg);
                    if (submitter) {
                        submitter.disabled = false;
                        submitter.classList.remove('opacity-75', 'cursor-wait');
                        submitter.innerHTML = originalHtml;
                        if (window.lucide) window.lucide.createIcons();
                    }
                    return;
                }

                if (data && data.redirect) {
                    showSuccessAlertAndRedirect(
                        data.title || 'Data Berhasil Disimpan!',
                        data.message || 'Perubahan berhasil disimpan ke dalam sistem.',
                        data.redirect,
                        2
                    );
                } else {
                    window.location.reload();
                }
            })
            .catch(err => {
                console.error('AJAX submit error:', err);
                form.removeAttribute('data-ajax-submit');
                form.submit();
            });
        });
    </script>

    {{-- Global Success & Redirect Alert Modal --}}
    <div id="globalSuccessModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 w-full max-w-sm p-6 text-center transform transition-all">
            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4 ring-8 ring-emerald-50">
                <i data-lucide="check-circle-2" class="w-9 h-9 stroke-[2.2]"></i>
            </div>
            <h3 id="globalSuccessTitle" class="text-lg font-bold text-slate-800">
                Data Berhasil Disimpan!
            </h3>
            <p id="globalSuccessMessage" class="text-xs text-slate-500 mt-2 leading-relaxed">
                Perubahan berhasil disimpan ke dalam sistem.
            </p>

            <div class="mt-5 w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div id="globalSuccessProgressBar" class="bg-emerald-600 h-1.5 rounded-full" style="width: 100%;"></div>
            </div>

            <div class="mt-3 flex items-center justify-between text-[11px] text-slate-400">
                <span>Mengalihkan otomatis...</span>
                <span class="font-semibold text-emerald-700 font-mono"><span id="globalSuccessCountdown">2</span> detik</span>
            </div>

            <div class="mt-5">
                <button
                    type="button"
                    id="globalSuccessActionBtn"
                    class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                >
                    <span>Lanjut Sekarang</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </div>
    </div>

    @if (session('play_chime'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (typeof window.playClinicChime === 'function') {
                    window.playClinicChime();
                }
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>

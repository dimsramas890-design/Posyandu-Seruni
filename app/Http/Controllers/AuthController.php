<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function home(): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $role = session('active_role') ?? Auth::user()->primaryRoleName();

        return $this->redirectToRoleDashboard($role);
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            $role = session('active_role') ?? Auth::user()->primaryRoleName();

            return $this->redirectToRoleDashboard($role);
        }

        // Ambil daftar petugas terjadwal untuk informasi kartu peran di halaman login
        $officers = [];
        foreach (['Kader 1', 'Kader 2', 'Bidan'] as $roleName) {
            $role = Role::where('nama_role', $roleName)->with('users')->first();
            $user = $role?->users->first();
            $officers[$roleName] = [
                'name' => $user?->nama_user ?? $roleName,
                'email' => $user?->email_user ?? '',
            ];
        }

        return view('auth.login', [
            'officers' => $officers,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email_user' => ['required', 'email'],
            'password' => ['required', 'string'],
            'selected_role' => ['nullable', 'string'],
        ], [
            'email_user.required' => 'Email kedinasan wajib diisi.',
            'email_user.email' => 'Format email kedinasan tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = strtolower(trim($validated['email_user']));
        $user = User::where('email_user', $email)->with('roles')->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('email_user', 'selected_role'))
                ->with('login_error', 'Email atau kata sandi tidak sesuai dengan catatan sistem.');
        }

        $userRoles = $user->roles->pluck('nama_role')->toArray();
        $selectedRole = $validated['selected_role'] ?? null;

        if ($selectedRole && ! in_array($selectedRole, $userRoles, true)) {
            $actualRole = $userRoles[0] ?? 'Petugas';

            return back()
                ->withInput($request->only('email_user', 'selected_role'))
                ->with('login_error', "Akun ini terdaftar sebagai {$actualRole}, bukan {$selectedRole}. Silakan pilih tab peran yang sesuai.");
        }

        $activeRole = $selectedRole ?: ($userRoles[0] ?? 'Kader 1');

        Auth::login($user);
        $request->session()->regenerate();
        session(['active_role' => $activeRole]);

        return $this->redirectToRoleDashboard($activeRole);
    }

    public function forgotPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'forgot_email' => ['required', 'email'],
            'new_password' => ['required', 'string', 'min:6'],
        ], [
            'forgot_email.required' => 'Email petugas wajib diisi.',
            'forgot_email.email' => 'Format email petugas tidak valid.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 6 karakter.',
        ]);

        $user = User::where('email_user', strtolower(trim($validated['forgot_email'])))->first();

        if (! $user) {
            return back()
                ->with('open_forgot_modal', true)
                ->with('forgot_email', $validated['forgot_email'])
                ->with('forgot_error', 'Email petugas tidak ditemukan dalam database sistem.');
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()
            ->with('open_forgot_modal', true)
            ->with('forgot_email', $user->email_user)
            ->with('forgot_success', 'Kata sandi baru berhasil diperbarui! Silakan login kembali.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->string('new_password')->toString()),
        ]);

        return back()->with('password_success', 'Kata sandi berhasil diperbarui! Gunakan sandi baru pada sesi berikutnya.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectToRoleDashboard(?string $role): RedirectResponse
    {
        return match ($role) {
            'Kader 1' => redirect()->route('kader1.dashboard'),
            'Kader 2' => redirect()->route('kader2.dashboard'),
            'Bidan' => redirect()->route('bidan.dashboard'),
            default => redirect()->route('login'),
        };
    }
}

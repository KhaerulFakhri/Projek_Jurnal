<?php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\PengajuanPembiayaan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['bail', 'required', 'string', 'max:255'],
            'nik' => ['bail', 'required', 'digits:16', 'unique:pengguna,nik'],
            'no_hp' => 'nullable|string|max:255',
            'email' => ['bail', 'required', 'string', 'email:filter', 'max:255', 'unique:pengguna,email'],
            'password' => ['bail', 'required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK (Nomor Induk Kependudukan) wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar. Gunakan NIK lain atau hubungi admin.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk atau gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $nasabahRoleId = Role::where('nama_role', RoleName::Nasabah->value)->value('id');

        if (! $nasabahRoleId) {
            return back()->withErrors(['email' => 'Registrasi nasabah belum tersedia.'])->withInput();
        }

        try {
            $user = DB::transaction(function () use ($validated, $nasabahRoleId) {
                // Password di-hash otomatis oleh cast 'hashed' pada model User.
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role_id' => $nasabahRoleId,
                    'status' => 'aktif',
                    'nik' => $validated['nik'],
                    'no_hp' => $validated['no_hp'] ?? null,
                ]);

                // Hubungkan otomatis formulir yang sudah ada berdasarkan NIK.
                PengajuanPembiayaan::query()
                    ->where('no_ktp_pemohon', $validated['nik'])
                    ->whereNull('user_id')
                    ->update(['user_id' => $user->id]);

                return $user;
            });
        } catch (\Throwable $e) {
            Log::error('REGISTER_GAGAL', ['email' => $validated['email'], 'error' => $e->getMessage()]);

            return back()->withErrors(['email' => 'Registrasi gagal. Silakan coba beberapa saat lagi.'])->withInput();
        }

        Auth::login($user);
        $request->session()->regenerate();

        $route = $user->roleName()?->dashboardRoute() ?? 'nasabah.dashboard';

        return redirect()->route($route)
            ->with('success', 'Registrasi berhasil. Selamat datang di portal nasabah BSI.');
    }
}

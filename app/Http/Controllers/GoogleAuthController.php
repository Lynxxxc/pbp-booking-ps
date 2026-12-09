<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /** Arahkan pengunjung ke halaman persetujuan Google. */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Terima balik dari Google. Urutan pencarian akun:
     * 1) cocokkan google_id (pernah login Google sebelumnya),
     * 2) cocokkan email lalu kaitkan google_id ke akun lama itu
     *    (booking & poin tidak dobel),
     * 3) buat akun pengguna baru.
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Login Google gagal: ' . $e->getMessage());

            return redirect()->route('login')
                ->withErrors(['email' => 'Login dengan Google dibatalkan atau gagal. Silakan coba lagi.']);
        }

        if (! $googleUser->getEmail()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Google tidak membagikan alamat email. Login dibatalkan.']);
        }

        $user = User::where('google_id', $googleUser->getId())->first();

        if (! $user) {
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                $user->google_id = $googleUser->getId();
                $user->save();
            }
        }

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->getName() ?: 'Pengguna Save Point',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                // Akun Google tidak memakai password lokal; diisi acak
                // (model meng-hash otomatis) agar kolom tetap terisi.
                'password' => Str::random(40),
                'role' => 'pengguna',
                'poin' => 0,
            ]);
        }

        Auth::login($user, true);

        request()->session()->regenerate();

        return redirect()->intended($this->dashboardUrl($user));
    }

    private function dashboardUrl(User $user): string
    {
        return match ($user->role) {
            'admin' => route('dashboard.admin'),
            'pegawai' => route('dashboard.pegawai'),
            default => route('dashboard.pengguna'),
        };
    }
}

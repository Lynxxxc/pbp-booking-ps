<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordLink;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    /** Link reset berlaku 60 menit. */
    private const EXPIRE_MINUTES = 60;

    /** Form minta link reset. */
    public function showLinkRequest(): View
    {
        return view('auth.lupa-password');
    }

    /**
     * Buat token & kirim link reset lewat email.
     * Demi keamanan, respons selalu sama baik email terdaftar atau tidak,
     * supaya tidak bisa dipakai menebak email yang terdaftar.
     */
    public function sendLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

        // Akun tamu bersama (@savepoint.local) tidak bisa reset password.
        if ($user && ! Str::endsWith($user->email, '.local')) {
            $plainToken = Str::random(64);

            PasswordResetToken::where('email', $user->email)->delete();
            PasswordResetToken::create([
                'email' => $user->email,
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]);

            $url = route('password.reset', [
                'token' => $plainToken,
                'email' => $user->email,
            ]);

            try {
                Mail::to($user->email)->send(new ResetPasswordLink($user, $url));
            } catch (\Throwable $e) {
                Log::warning('Email reset password gagal terkirim: ' . $e->getMessage());

                return back()->withErrors([
                    'email' => 'Email gagal dikirim. Coba lagi beberapa saat lagi.',
                ]);
            }
        }

        return back()->with('status', 'Jika email itu terdaftar, link reset password sudah dikirim ke email tersebut. Cek inbox atau folder spam kamu.');
    }

    /** Form ganti password dari link email. */
    public function showReset(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    /** Simpan password baru bila token cocok & belum kedaluwarsa. */
    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:100'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $record = PasswordResetToken::where('email', $data['email'])
            ->latest('created_at')
            ->first();

        $tokenValid = $record
            && Hash::check($data['token'], $record->token)
            && $record->created_at->gt(now()->subMinutes(self::EXPIRE_MINUTES));

        if (! $tokenValid) {
            return back()->withErrors([
                'email' => 'Link reset tidak valid atau sudah kedaluwarsa. Minta link baru ya.',
            ]);
        }

        $user = User::where('email', $data['email'])->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Akun dengan email itu tidak ditemukan.',
            ]);
        }

        // Model meng-hash password otomatis (sama seperti register).
        $user->password = $data['password'];
        $user->save();

        PasswordResetToken::where('email', $data['email'])->delete();

        return redirect()->route('login')
            ->with('status', 'Password berhasil diubah. Silakan login dengan password baru kamu.');
    }
}

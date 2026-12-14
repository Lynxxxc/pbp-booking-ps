<?php

namespace App\Http\Controllers;

use App\Mail\KodeOtp;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    /** Masa berlaku kode OTP (detik). */
    private const EXPIRY_SECONDS = 600;

    /** Jeda minimal sebelum boleh kirim ulang (detik). */
    private const RESEND_COOLDOWN = 60;

    /** Percobaan salah maksimal sebelum kode hangus. */
    private const MAX_ATTEMPTS = 5;

    /**
     * Buat kode OTP baru untuk user dan kirim ke emailnya.
     * Kode hanya disimpan sebagai hash SHA-256.
     */
    public static function kirimKode(User $user): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::updateOrCreate(
            ['email' => $user->email],
            [
                'code' => hash('sha256', $code),
                'attempts' => 0,
                'expires_at_ts' => time() + self::EXPIRY_SECONDS,
                'sent_at_ts' => time(),
            ]
        );

        try {
            Mail::to($user->email)->send(new KodeOtp($user, $code));
        } catch (\Throwable $e) {
            Log::warning('Gagal kirim OTP: '.$e->getMessage());
        }
    }

    public function show(Request $request)
    {
        $email = $request->session()->get('otp_email');

        if (! $email) {
            return redirect()->route('login');
        }

        return view('auth.otp', ['email' => $email]);
    }

    public function verify(Request $request)
    {
        $email = $request->session()->get('otp_email');

        if (! $email) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus 6 digit angka.',
        ]);

        $record = OtpCode::where('email', $email)->first();

        if (! $record || time() > (int) $record->expires_at_ts) {
            $record?->delete();

            return back()->withErrors([
                'otp' => 'Kode sudah kedaluwarsa. Kirim ulang kode untuk mendapatkan kode baru.',
            ]);
        }

        if ((int) $record->attempts >= self::MAX_ATTEMPTS) {
            $record->delete();

            return back()->withErrors([
                'otp' => 'Terlalu banyak percobaan salah. Kirim ulang kode untuk mendapatkan kode baru.',
            ]);
        }

        if (! hash_equals((string) $record->code, hash('sha256', $data['otp']))) {
            $record->increment('attempts');

            return back()->withErrors(['otp' => 'Kode OTP salah.']);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $record->delete();
            $request->session()->forget('otp_email');

            return redirect()->route('register')
                ->withErrors(['email' => 'Akun tidak ditemukan. Silakan daftar ulang.']);
        }

        $record->delete();

        $user->forceFill([
            'email_verified_at' => now(),
            'otp_pending' => false,
        ])->save();

        $request->session()->forget('otp_email');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard.pengguna'))
            ->with('status', 'Email berhasil diverifikasi. Selamat datang di Save Point PlayStation!');
    }

    public function resend(Request $request)
    {
        $email = $request->session()->get('otp_email');

        if (! $email) {
            return redirect()->route('login');
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $request->session()->forget('otp_email');

            return redirect()->route('register')
                ->withErrors(['email' => 'Akun tidak ditemukan. Silakan daftar ulang.']);
        }

        $record = OtpCode::where('email', $email)->first();

        if ($record) {
            $elapsed = time() - (int) $record->sent_at_ts;

            if ($elapsed < self::RESEND_COOLDOWN) {
                $sisa = self::RESEND_COOLDOWN - $elapsed;

                return back()->withErrors([
                    'otp' => "Tunggu {$sisa} detik lagi sebelum kirim ulang kode.",
                ]);
            }
        }

        self::kirimKode($user);

        return back()->with('status', 'Kode OTP baru sudah dikirim ke email kamu.');
    }
}

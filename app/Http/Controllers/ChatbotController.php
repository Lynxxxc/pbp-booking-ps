<?php

namespace App\Http\Controllers;

use App\Models\PsUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * Chatbot AI (Gemini) untuk halaman landing.
     *
     * Kunci API dibaca dari .env (GEMINI_API_KEY) lewat config/services.php.
     * Kalau kunci belum diisi atau Gemini tidak bisa dihubungi, endpoint ini
     * menjawab 503 dan sisi browser otomatis kembali ke jawaban kata kunci,
     * jadi panel chat tidak pernah rusak di depan pengunjung.
     */
    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'history' => ['nullable', 'array', 'max:6'],
            'history.*.role' => ['required_with:history', 'in:user,bot'],
            'history.*.text' => ['required_with:history', 'string', 'max:500'],
        ]);

        $apiKey = config('services.gemini.key');
        if (!$apiKey) {
            return response()->json(['error' => 'ai_unavailable'], 503);
        }

        $unitLines = PsUnit::all()
            ->map(function ($unit) {
                $harga = 'Rp' . number_format($unit->price_per_hour, 0, ',', '.');
                $status = $unit->status === 'available' ? 'tersedia' : 'sedang dipakai';

                return "- {$unit->name}: {$harga}/jam ({$status})";
            })
            ->implode("\n");

        $system = <<<PROMPT
        Kamu adalah "Bot Save Point", asisten virtual Save Point PlayStation, tempat rental PS4 dan PS5 per jam.
        Jawab dalam Bahasa Indonesia yang ramah dan singkat, maksimal sekitar 3 kalimat kecuali saat merinci daftar harga.
        Tulis teks biasa saja tanpa format markdown (tanpa tanda bintang, tanpa heading).

        Daftar unit dan harga saat ini:
        {$unitLines}

        Cara booking: pengunjung login atau daftar dulu (mode tamu hanya untuk melihat-lihat), pilih unit yang tersedia di katalog, tentukan tanggal, jam mulai, dan durasi 1 sampai 12 jam, lalu kirim booking. Booking menunggu konfirmasi pegawai. Setelah dikonfirmasi, pengunjung datang sesuai jadwal untuk check-in dan membayar di kasir, lalu unit siap dimainkan.
        Pembayaran dilakukan di kasir saat check-in: tunai, QRIS, atau e-wallet.
        Poin loyalitas: pelanggan mendapat 1 poin untuk setiap Rp10.000 dari booking yang selesai.
        Makanan dan minuman bisa dipesan dari halaman Menu setelah login, dibayar di kasir.
        Pendaftaran akun memakai email dan nomor HP. Login dengan Google belum tersedia.

        Aturan menjawab: hanya jawab pertanyaan seputar Save Point PlayStation. Kalau pertanyaan di luar topik, tolak dengan sopan dan arahkan kembali ke topik sewa PS. Jangan mengarang harga, unit, atau jadwal di luar data di atas. Kalau tidak tahu jawabannya, akui saja dan sarankan bertanya langsung ke pegawai di lokasi.
        PROMPT;

        $contents = [];
        foreach ($validated['history'] ?? [] as $item) {
            $contents[] = [
                'role' => $item['role'] === 'bot' ? 'model' : 'user',
                'parts' => [['text' => $item['text']]],
            ];
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $validated['message']]]];

        try {
            $response = Http::timeout(25)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent', [
                    'system_instruction' => ['parts' => [['text' => $system]]],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 1024,
                        'thinkingConfig' => ['thinkingBudget' => 0],
                    ],
                ]);
        } catch (\Throwable $e) {
            Log::warning('Chatbot Gemini tidak terjangkau: ' . $e->getMessage());

            return response()->json(['error' => 'ai_unavailable'], 503);
        }

        $reply = $response->json('candidates.0.content.parts.0.text');
        if (!$response->successful() || !$reply) {
            Log::warning('Chatbot Gemini menjawab tidak valid', ['status' => $response->status()]);

            return response()->json(['error' => 'ai_unavailable'], 503);
        }

        return response()->json(['reply' => trim($reply)]);
    }
}

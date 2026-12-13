<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        abort_unless((string) $booking->user_id === (string) auth()->id(), 403);

        if ($booking->status !== 'done') {
            return back()->withErrors(['review' => 'Review hanya bisa diberikan setelah sesi selesai.']);
        }
        if (Review::where('booking_id', (string) $booking->_id)->exists()) {
            return back()->withErrors(['review' => 'Booking ini sudah kamu review.']);
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string', 'max:500'],
        ]);

        Review::create([
            'booking_id' => (string) $booking->_id,
            'user_id' => (string) auth()->id(),
            'ps_unit_id' => (string) $booking->ps_unit_id,
            'rating' => (int) $data['rating'],
            'komentar' => $data['komentar'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih! Review kamu sudah terkirim.');
    }
}

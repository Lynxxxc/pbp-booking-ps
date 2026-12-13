<?php

namespace App\Http\Controllers;

use App\Models\PsUnit;
use App\Models\Review;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $units = PsUnit::orderBy('price_per_hour', 'asc')->get();
        $reviews = Review::orderByDesc('created_at')->get();
        $users = User::all()->keyBy(fn ($u) => (string) $u->_id);

        // Rekomendasi: unit dengan rata-rata rating tertinggi.
        $ratingPerUnit = $reviews->groupBy('ps_unit_id')->map(fn ($r) => (object) [
            'rata' => round($r->avg('rating'), 1),
            'jumlah' => $r->count(),
        ]);
        $topUnits = $units
            ->filter(fn ($u) => $ratingPerUnit->has((string) $u->_id))
            ->sortByDesc(fn ($u) => $ratingPerUnit->get((string) $u->_id)->rata)
            ->take(3)
            ->values();

        $reviewTerbaru = $reviews->take(6)->map(fn ($r) => (object) [
            'nama' => $users->get((string) $r->user_id)->name ?? 'Pengguna',
            'rating' => (int) $r->rating,
            'komentar' => $r->komentar,
            'unit' => $units->first(fn ($u) => (string) $u->_id === (string) $r->ps_unit_id)->name ?? 'Unit',
        ]);

        return view('landing', compact('units', 'ratingPerUnit', 'topUnits', 'reviewTerbaru'));
    }
}

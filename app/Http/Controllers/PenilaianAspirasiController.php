<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\PenilaianAspirasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PenilaianAspirasiController extends Controller
{
    public function store(Request $request, Aspirasi $aspirasi): RedirectResponse
    {
        abort_unless($aspirasi->user_id === $request->user()->id, 403);

        if ($aspirasi->status !== 'Selesai') {
            return redirect()
                ->route('aspirasi-saya')
                ->with('error', 'Penilaian hanya dapat diberikan setelah aspirasi berstatus Selesai.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Silakan pilih rating bintang terlebih dahulu.',
            'rating.integer' => 'Nilai rating tidak valid.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.max' => 'Ulasan maksimal 1.000 karakter.',
        ]);

        PenilaianAspirasi::updateOrCreate(
            [
                'aspirasi_id' => $aspirasi->id,
                'user_id' => $request->user()->id,
            ],
            [
                'rating' => (int) $validated['rating'],
                'komentar' => isset($validated['komentar']) && trim($validated['komentar']) !== ''
                    ? trim($validated['komentar'])
                    : null,
            ]
        );

        return redirect()
            ->route('aspirasi-saya')
            ->with('success', 'Terima kasih! Rating dan ulasan kamu berhasil disimpan.');
    }
}

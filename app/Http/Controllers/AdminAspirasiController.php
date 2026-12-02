<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAspirasiController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'aspirasis' => Aspirasi::with(['user', 'kategori'])->latest()->paginate(15),
            'counts' => Aspirasi::query()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }

    public function update(Request $request, Aspirasi $aspirasi): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['Dikirim', 'Diproses', 'Selesai'])],
            'tanggapan' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Pilih status aspirasi.',
            'status.in' => 'Status aspirasi tidak valid.',
            'tanggapan.max' => 'Tanggapan maksimal 2.000 karakter.',
        ]);

        $hasChanged = $aspirasi->status !== $validated['status']
            || $aspirasi->tanggapan !== ($validated['tanggapan'] ?? null);

        $aspirasi->update($validated);

        if ($hasChanged) {
            Notifikasi::create([
                'user_id' => $aspirasi->user_id,
                'aspirasi_id' => $aspirasi->id,
                'judul' => 'Pembaruan aspirasi',
                'pesan' => 'Status aspirasi "' . $aspirasi->judul . '" sekarang ' . $aspirasi->status . '.'
                    . ($aspirasi->tanggapan ? ' Tanggapan sekolah: ' . $aspirasi->tanggapan : ''),
            ]);
        }

        return back()->with('success', 'Pembaruan aspirasi berhasil disimpan.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Notifikasi;
use App\Models\User;
use App\Services\AspirasiPdfGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAspirasiController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->toString();
        $kategoriFilter = $request->integer('kategori_id');
        $search = trim($request->string('q')->toString());

        $query = Aspirasi::with(['user', 'kategori', 'penilaian'])->latest();

        if (in_array($statusFilter, ['Dikirim', 'Diproses', 'Selesai'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($kategoriFilter > 0) {
            $query->where('kategori_id', $kategoriFilter);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('judul', 'like', "%{$search}%")
                    ->orWhere('isi_aspirasi', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search): void {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $counts = Aspirasi::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'aspirasis' => $query->paginate(12)->withQueryString(),
            'counts' => $counts,
            'totalAspirasi' => (int) $counts->sum(),
            'totalStudents' => User::where('role', 'user')->count(),
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
            'filters' => [
                'status' => $statusFilter,
                'kategori_id' => $kategoriFilter,
                'q' => $search,
            ],
        ]);
    }

    public function update(Request $request, Aspirasi $aspirasi): RedirectResponse
    {
        if ($aspirasi->status === 'Selesai') {
            return back()->with('error', 'Aspirasi yang sudah selesai tidak dapat diubah lagi.');
        }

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
                'jenis_notifikasi' => 'status_update',
                'judul' => 'Pembaruan aspirasi',
                'pesan' => 'Status aspirasi "' . $aspirasi->judul . '" sekarang ' . $aspirasi->status . '.'
                    . ($aspirasi->tanggapan ? ' Tanggapan sekolah: ' . $aspirasi->tanggapan : ''),
            ]);
        }

        return back()->with('success', 'Pembaruan aspirasi berhasil disimpan.');
    }

    public function destroy(Aspirasi $aspirasi): RedirectResponse
    {
        if ($aspirasi->foto) {
            Storage::disk('public')->delete($aspirasi->foto);
        }

        $aspirasi->delete();

        return back()->with('success', 'Aspirasi berhasil dihapus.');
    }

    public function exportPdf(Request $request, AspirasiPdfGenerator $pdf): Response
    {
        $kategoriFilter = $request->integer('kategori_id');
        $search = trim($request->string('q')->toString());

        $query = Aspirasi::with(['user', 'kategori', 'penilaian'])
            ->where('status', 'Selesai')
            ->latest();

        $filterParts = ['Status: Selesai'];

        if ($kategoriFilter > 0) {
            $query->where('kategori_id', $kategoriFilter);
            $kategoriName = Kategori::find($kategoriFilter)?->nama_kategori;
            if ($kategoriName) {
                $filterParts[] = 'Kategori: ' . $kategoriName;
            }
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('judul', 'like', "%{$search}%")
                    ->orWhere('isi_aspirasi', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search): void {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
            $filterParts[] = 'Cari: ' . $search;
        }

        $content = $pdf->generateAdminRecap($query->get(), implode(' | ', $filterParts));
        $filename = 'rekap-aspirasi-selesai-' . now()->format('Y-m-d') . '.pdf';

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportSinglePdf(Aspirasi $aspirasi, AspirasiPdfGenerator $pdf): Response|RedirectResponse
    {
        if ($aspirasi->status !== 'Selesai') {
            return back()->with('error', 'Download PDF hanya tersedia untuk aspirasi berstatus Selesai.');
        }

        $aspirasi->loadMissing(['user', 'kategori', 'penilaian']);
        $content = $pdf->generateSingle($aspirasi);
        $filename = 'aspirasi-' . Str::slug($aspirasi->judul) . '-' . $aspirasi->id . '.pdf';

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}

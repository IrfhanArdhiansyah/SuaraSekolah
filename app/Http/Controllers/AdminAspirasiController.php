<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Notifikasi;
use App\Models\PenugasanAspirasi;
use App\Models\UnitPenanganan;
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
        $unitFilter = $request->integer('unit_id');
        $search = trim($request->string('q')->toString());
        $sort = $request->string('sort')->toString();
        $requestedPerPage = $request->integer('per_page', 10);
        $perPage = in_array($requestedPerPage, [10, 25, 50, 100], true) ? $requestedPerPage : 10;

        $query = Aspirasi::with(['user', 'kategori', 'penilaian', 'penugasan.unit']);

        if (in_array($sort, ['tanggal_asc', 'tanggal_desc'], true)) {
            $direction = $sort === 'tanggal_asc' ? 'asc' : 'desc';
            $query->orderBy('tanggal', $direction)->orderBy('id', $direction);
        } else {
            $query->latest();
        }

        if (in_array($statusFilter, ['Dikirim', 'Diproses', 'Selesai'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($kategoriFilter > 0) {
            $query->where('kategori_id', $kategoriFilter);
        }

        if ($unitFilter > 0) {
            $query->whereHas('penugasan', function ($penugasanQuery) use ($unitFilter): void {
                $penugasanQuery->where('unit_id', $unitFilter);
            });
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
            'aspirasis' => $query->paginate($perPage)->withQueryString()->onEachSide(1),
            'counts' => $counts,
            'totalAspirasi' => (int) $counts->sum(),
            'totalStudents' => User::where('role', 'user')->count(),
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
            'units' => UnitPenanganan::orderBy('nama_unit')->get(),
            'filters' => [
                'status' => $statusFilter,
                'kategori_id' => $kategoriFilter,
                'unit_id' => $unitFilter,
                'q' => $search,
                'sort' => $sort,
                'per_page' => $perPage,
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
            'unit_id' => ['nullable', 'integer', 'exists:unit_penanganans,id'],
            'tanggapan' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Pilih status aspirasi.',
            'status.in' => 'Status aspirasi tidak valid.',
            'unit_id.exists' => 'Unit penanganan tidak ditemukan.',
            'tanggapan.max' => 'Tanggapan maksimal 2.000 karakter.',
        ]);

        $currentUnitId = $aspirasi->penugasan?->unit_id;
        $newUnitId = isset($validated['unit_id']) && $validated['unit_id'] !== ''
            ? (int) $validated['unit_id']
            : null;

        $hasChanged = $aspirasi->status !== $validated['status']
            || $aspirasi->tanggapan !== ($validated['tanggapan'] ?? null)
            || $currentUnitId !== $newUnitId;

        $aspirasi->update([
            'status' => $validated['status'],
            'tanggapan' => $validated['tanggapan'] ?? null,
        ]);

        if ($newUnitId !== null) {
            PenugasanAspirasi::updateOrCreate(
                ['aspirasi_id' => $aspirasi->id],
                [
                    'unit_id' => $newUnitId,
                    'ditugaskan_pada' => now(),
                ]
            );
        } elseif ($currentUnitId !== null) {
            PenugasanAspirasi::where('aspirasi_id', $aspirasi->id)->delete();
        }

        $unitName = $newUnitId !== null ? UnitPenanganan::find($newUnitId)?->nama_unit : null;

        if ($hasChanged) {
            Notifikasi::create([
                'user_id' => $aspirasi->user_id,
                'aspirasi_id' => $aspirasi->id,
                'jenis_notifikasi' => 'status_update',
                'judul' => 'Pembaruan aspirasi',
                'pesan' => 'Status aspirasi "' . $aspirasi->judul . '" sekarang ' . $aspirasi->status . '.'
                    . ($unitName ? ' Ditugaskan ke unit: ' . $unitName . '.' : '')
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

    public function exportSelectedPdf(Request $request, AspirasiPdfGenerator $pdf): Response|RedirectResponse
    {
        $validated = $request->validate([
            'aspirasi_ids' => ['required', 'array', 'min:1'],
            'aspirasi_ids.*' => ['required', 'integer', 'distinct'],
        ]);

        $aspirasis = Aspirasi::with(['user', 'kategori', 'penilaian'])
            ->whereIn('id', $validated['aspirasi_ids'])
            ->where('status', 'Selesai')
            ->latest()
            ->get();

        if ($aspirasis->isEmpty()) {
            return back()->with('error', 'Pilih minimal satu aspirasi berstatus Selesai untuk direkap.');
        }

        $content = $pdf->generateAdminRecap(
            $aspirasis,
            'Status: Selesai | Dipilih: ' . $aspirasis->count() . ' laporan'
        );
        $filename = 'rekap-aspirasi-terpilih-' . now()->format('Y-m-d') . '.pdf';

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

    public function kategoriIndex(): View
    {
        return view('admin.kategori', [
            'kategoris' => Kategori::withCount('aspirasis')->orderBy('nama_kategori')->get(),
        ]);
    }

    public function kategoriStore(Request $request): RedirectResponse
    {
        if (Kategori::count() >= 9) {
            return back()
                ->withInput()
                ->with('error', 'Batas maksimal kategori hanya 9. Hapus kategori yang tidak digunakan sebelum menambahkan kategori baru.');
        }

        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'min:2', 'max:100', 'unique:kategoris,nama_kategori'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.min' => 'Nama kategori minimal 2 karakter.',
            'nama_kategori.unique' => 'Kategori tersebut sudah ada.',
        ]);

        Kategori::create($validated);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function kategoriUpdate(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('kategoris', 'nama_kategori')->ignore($kategori->id),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update($validated);

        return back()->with('success', 'Nama kategori berhasil diperbarui.');
    }

    public function kategoriDestroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->aspirasis()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki aspirasi terkait.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function penggunaIndex(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $role = $request->string('role')->toString();

        $query = User::withCount('aspirasis')->latest();

        if (in_array($role, ['admin', 'user'], true)) {
            $query->where('role', $role);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('admin.pengguna', [
            'users' => $query->paginate(15)->withQueryString(),
            'totalAdmin' => User::where('role', 'admin')->count(),
            'totalUser' => User::where('role', 'user')->count(),
            'filters' => [
                'q' => $search,
                'role' => $role,
            ],
        ]);
    }

    public function penggunaUpdateRole(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'user'])],
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('success', 'Role pengguna ' . $user->name . ' berhasil diubah menjadi ' . $validated['role'] . '.');
    }

    public function penggunaDestroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function unitIndex(): View
    {
        return view('admin.unit-penanganan', [
            'units' => UnitPenanganan::withCount('penugasanAspirasis')->orderBy('nama_unit')->get(),
        ]);
    }

    public function unitStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_unit' => ['required', 'string', 'min:2', 'max:100', 'unique:unit_penanganans,nama_unit'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_unit.required' => 'Nama unit penanganan wajib diisi.',
            'nama_unit.min' => 'Nama unit minimal 2 karakter.',
            'nama_unit.unique' => 'Unit penanganan tersebut sudah ada.',
            'deskripsi.max' => 'Deskripsi maksimal 500 karakter.',
        ]);

        UnitPenanganan::create($validated);

        return back()->with('success', 'Unit penanganan baru berhasil ditambahkan.');
    }

    public function unitUpdate(Request $request, UnitPenanganan $unit): RedirectResponse
    {
        $validated = $request->validate([
            'nama_unit' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('unit_penanganans', 'nama_unit')->ignore($unit->id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_unit.required' => 'Nama unit penanganan wajib diisi.',
            'nama_unit.unique' => 'Nama unit sudah digunakan.',
        ]);

        $unit->update($validated);

        return back()->with('success', 'Unit penanganan berhasil diperbarui.');
    }

    public function unitDestroy(UnitPenanganan $unit): RedirectResponse
    {
        if ($unit->penugasanAspirasis()->exists()) {
            return back()->with('error', 'Unit tidak dapat dihapus karena sedang ditugaskan pada aspirasi.');
        }

        $unit->delete();

        return back()->with('success', 'Unit penanganan berhasil dihapus.');
    }
}

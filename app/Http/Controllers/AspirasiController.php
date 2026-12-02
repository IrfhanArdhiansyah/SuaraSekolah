<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Notifikasi;
use App\Services\AspirasiPdfGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AspirasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $terkirim = Aspirasi::with(['kategori', 'penilaian'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn (Aspirasi $aspirasi) => self::presentAspirasi($aspirasi))
            ->all();

        return view('aspirasi-saya', [
            'aspirasis' => $terkirim,
            'aspirasiBaruId' => session('aspirasi_baru_id'),
            'categories' => KategoriController::formOptions(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('kirim-aspirasi', [
            'categories' => KategoriController::formOptions(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' => ['required', 'string', Rule::in(KategoriController::formValues())],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:120'],
            'judul' => ['required', 'string', 'max:120'],
            'isi_aspirasi' => ['required', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'kategori.required' => 'Silakan pilih kategori aspirasi terlebih dahulu.',
            'kategori.in' => 'Kategori aspirasi tidak dikenali.',
            'tanggal.required' => 'Tanggal kejadian wajib diisi.',
            'tanggal.date' => 'Tanggal kejadian tidak valid.',
            'lokasi.required' => 'Lokasi spesifik wajib diisi.',
            'lokasi.max' => 'Lokasi spesifik maksimal 120 karakter.',
            'judul.required' => 'Judul aspirasi wajib diisi.',
            'judul.max' => 'Judul aspirasi maksimal 120 karakter.',
            'isi_aspirasi.required' => 'Deskripsi aspirasi wajib diisi.',
            'isi_aspirasi.max' => 'Deskripsi aspirasi maksimal 500 karakter.',
            'foto.image' => 'Lampiran harus berupa file gambar.',
            'foto.mimes' => 'Lampiran harus berformat JPG, PNG, atau WebP.',
            'foto.max' => 'Lampiran maksimal 5MB.',
        ]);

        $kategori = Kategori::firstOrCreate([
            'nama_kategori' => KategoriController::labelFor($validated['kategori']),
        ]);

        $aspirasi = Aspirasi::create([
            'user_id' => $request->user()->id,
            'kategori_id' => $kategori->id,
            'judul' => $validated['judul'],
            'lokasi' => $validated['lokasi'],
            'isi_aspirasi' => $validated['isi_aspirasi'],
            'foto' => $request->hasFile('foto')
                ? $request->file('foto')->store('aspirasi', 'public')
                : null,
            'tanggal' => $validated['tanggal'],
            'status' => 'Dikirim',
        ]);

        Notifikasi::create([
            'user_id' => $aspirasi->user_id,
            'aspirasi_id' => $aspirasi->id,
            'judul' => 'Aspirasi berhasil dikirim',
            'pesan' => 'Aspirasi "' . $aspirasi->judul . '" sudah diterima dan menunggu tindak lanjut sekolah.',
        ]);

        return redirect()
            ->route('aspirasi-saya')
            ->with('success', 'Aspirasi kamu berhasil dikirim dan sedang menunggu verifikasi admin.')
            ->with('aspirasi_baru_id', $aspirasi->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        return redirect()->route('aspirasi-saya');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aspirasi $aspirasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Aspirasi $aspirasi): RedirectResponse
    {
        abort_unless($aspirasi->user_id === $request->user()->id, 403);

        if ($aspirasi->status !== 'Dikirim') {
            return redirect()
                ->route('aspirasi-saya')
                ->with('error', 'Aspirasi hanya bisa diedit selama menunggu verifikasi.');
        }

        $validated = $request->validate([
            'kategori' => ['required', 'string', Rule::in(KategoriController::formValues())],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:120'],
            'judul' => ['required', 'string', 'max:120'],
            'isi_aspirasi' => ['required', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'kategori.required' => 'Silakan pilih kategori aspirasi terlebih dahulu.',
            'kategori.in' => 'Kategori aspirasi tidak dikenali.',
            'tanggal.required' => 'Tanggal kejadian wajib diisi.',
            'tanggal.date' => 'Tanggal kejadian tidak valid.',
            'lokasi.required' => 'Lokasi spesifik wajib diisi.',
            'lokasi.max' => 'Lokasi spesifik maksimal 120 karakter.',
            'judul.required' => 'Judul aspirasi wajib diisi.',
            'judul.max' => 'Judul aspirasi maksimal 120 karakter.',
            'isi_aspirasi.required' => 'Deskripsi aspirasi wajib diisi.',
            'isi_aspirasi.max' => 'Deskripsi aspirasi maksimal 500 karakter.',
            'foto.image' => 'Lampiran harus berupa file gambar.',
            'foto.mimes' => 'Lampiran harus berformat JPG, PNG, atau WebP.',
            'foto.max' => 'Lampiran maksimal 5MB.',
        ]);

        $kategori = Kategori::firstOrCreate([
            'nama_kategori' => KategoriController::labelFor($validated['kategori']),
        ]);

        $attributes = [
            'kategori_id' => $kategori->id,
            'judul' => $validated['judul'],
            'lokasi' => $validated['lokasi'],
            'isi_aspirasi' => $validated['isi_aspirasi'],
            'tanggal' => $validated['tanggal'],
        ];

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->store('aspirasi', 'public');

            if ($fotoBaru === false) {
                return redirect()
                    ->route('aspirasi-saya')
                    ->with('error', 'Foto gagal diunggah. Silakan coba lagi.');
            }

            $fotoLama = $aspirasi->foto;
            $attributes['foto'] = $fotoBaru;
        }

        $aspirasi->update($attributes);

        if (isset($fotoBaru) && $fotoLama) {
            if (!Storage::disk('public')->delete($fotoLama)) {
                logger()->warning('Foto aspirasi lama gagal dihapus setelah pembaruan.', [
                    'aspirasi_id' => $aspirasi->id,
                ]);
            }
        }

        return redirect()
            ->route('aspirasi-saya')
            ->with('success', 'Aspirasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Aspirasi $aspirasi): RedirectResponse
    {
        abort_unless($aspirasi->user_id === $request->user()->id, 403);

        if ($aspirasi->status !== 'Dikirim') {
            return redirect()
                ->route('aspirasi-saya')
                ->with('error', 'Aspirasi hanya bisa dihapus selama menunggu verifikasi.');
        }

        $foto = $aspirasi->foto;
        $aspirasi->delete();

        if ($foto && !Storage::disk('public')->delete($foto)) {
            logger()->warning('Foto aspirasi gagal dihapus setelah aspirasi dihapus.', [
                'aspirasi_id' => $aspirasi->id,
            ]);

            return redirect()
                ->route('aspirasi-saya')
                ->with('error', 'Aspirasi terhapus, tetapi foto lampiran gagal dibersihkan.');
        }

        return redirect()
            ->route('aspirasi-saya')
            ->with('success', 'Aspirasi berhasil dihapus.');
    }

    /**
     * Sesuaikan record database dengan bentuk array yang dipakai view daftar.
     *
     * @return array<string, mixed>
     */
    private static function presentAspirasi(Aspirasi $aspirasi): array
    {
        $namaKategori = $aspirasi->kategori->nama_kategori ?? 'Lainnya';
        $opsiKategori = collect(KategoriController::formOptions())
            ->firstWhere('label', $namaKategori);

        return [
            'id' => $aspirasi->id,
            'slug' => 'aspirasi-' . $aspirasi->id,
            'judul' => $aspirasi->judul,
            'kategori' => $namaKategori,
            'kategori_value' => $opsiKategori['value'] ?? 'lainnya',
            'icon' => KategoriController::iconForLabel($namaKategori),
            'status' => $aspirasi->status,
            'status_class' => self::statusClass($aspirasi->status),
            'tanggal' => $aspirasi->tanggal->toDateString(),
            'lokasi' => $aspirasi->lokasi,
            'deskripsi' => $aspirasi->isi_aspirasi,
            'foto' => $aspirasi->foto ? Storage::url($aspirasi->foto) : null,
            'tanggapan' => $aspirasi->tanggapan,
            'rating' => $aspirasi->penilaian?->rating,
            'ulasan' => $aspirasi->penilaian?->komentar,
        ];
    }

    public function exportPdf(Request $request, AspirasiPdfGenerator $pdf): Response
    {
        $user = $request->user();
        $aspirasis = Aspirasi::with(['kategori', 'penilaian'])
            ->where('user_id', $user->id)
            ->where('status', 'Selesai')
            ->latest()
            ->get();

        $content = $pdf->generateStudentHistory($aspirasis, $user->name, $user->email);
        $filename = 'riwayat-aspirasi-selesai-' . now()->format('Y-m-d') . '.pdf';

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportSinglePdf(Request $request, Aspirasi $aspirasi, AspirasiPdfGenerator $pdf): Response|RedirectResponse
    {
        abort_unless($aspirasi->user_id === $request->user()->id, 403);

        if ($aspirasi->status !== 'Selesai') {
            return redirect()
                ->route('aspirasi-saya')
                ->with('error', 'Download PDF hanya tersedia untuk aspirasi berstatus Selesai.');
        }

        $aspirasi->loadMissing(['user', 'kategori', 'penilaian']);
        $content = $pdf->generateSingle($aspirasi);
        $filename = 'aspirasi-' . Str::slug($aspirasi->judul) . '-' . $aspirasi->id . '.pdf';

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private static function statusClass(string $status): string
    {
        return match ($status) {
            'Selesai' => 'status-complete',
            'Diproses' => 'status-progress',
            default => 'status-sent',
        };
    }

    public static function sampleAspirations(): array
    {
        return [
            'jaringan-sering-lag' => [
                'slug' => 'jaringan-sering-lag',
                'judul' => 'Jaringan sering lag',
                'kategori' => 'Teknologi',
                'icon' => 'fa-wifi',
                'status' => 'Selesai',
                'status_class' => 'status-complete',
                'tanggal' => '2026-09-20',
                'lokasi' => 'Ruang kelas lantai 2',
                'deskripsi' => 'Koneksi internet di beberapa ruang kelas sering melambat, sehingga kegiatan belajar yang membutuhkan akses internet menjadi terganggu.',
                'foto' => null,
                'tanggapan' => 'Perangkat jaringan sudah diperiksa dan koneksi internet telah diperbaiki.',
            ],
            'lampu-sering-mati' => [
                'slug' => 'lampu-sering-mati',
                'judul' => 'Lampu sering mati di kelas',
                'kategori' => 'Fasilitas',
                'icon' => 'fa-lightbulb',
                'status' => 'Dikirim',
                'status_class' => 'status-sent',
                'tanggal' => '2026-09-20',
                'lokasi' => 'Kelas XI RPL 1',
                'deskripsi' => 'Lampu di beberapa ruang kelas sering mengalami mati secara tiba-tiba, terutama saat proses pembelajaran berlangsung. Mohon untuk segera ditindaklanjuti agar kondisi kelas tetap terang dan kegiatan belajar mengajar dapat berjalan dengan nyaman.',
                'foto' => null,
                'tanggapan' => null,
            ],
            'kipas-tidak-berputar' => [
                'slug' => 'kipas-tidak-berputar',
                'judul' => 'Kipas tidak berputar',
                'kategori' => 'Fasilitas',
                'icon' => 'fa-fan',
                'status' => 'Dikirim',
                'status_class' => 'status-sent',
                'tanggal' => '2026-09-20',
                'lokasi' => 'Kelas X TKJ 2',
                'deskripsi' => 'Kipas angin di ruang kelas tidak berputar sehingga suasana belajar terasa panas. Mohon dilakukan pemeriksaan dan perbaikan.',
                'foto' => null,
                'tanggapan' => null,
            ],
            'toilet-lantai-dua' => [
                'slug' => 'toilet-lantai-dua',
                'judul' => 'Toilet lantai 2 putra mampet',
                'kategori' => 'Fasilitas',
                'icon' => 'fa-toilet',
                'status' => 'Diproses',
                'status_class' => 'status-progress',
                'tanggal' => '2026-09-20',
                'lokasi' => 'Toilet putra lantai 2',
                'deskripsi' => 'Toilet putra di lantai dua mengalami mampet dan belum dapat digunakan dengan baik. Mohon segera diperiksa agar fasilitas kembali nyaman digunakan.',
                'foto' => null,
                'tanggapan' => 'Laporan sudah diteruskan kepada petugas sarana dan prasarana.',
            ],
        ];
    }
}

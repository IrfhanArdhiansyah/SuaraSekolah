<?php

namespace Tests\Feature;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_recap_and_single_completed_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Teknologi & Wi-Fi']);

        $completed = Aspirasi::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Jaringan ruang 323 lambat',
            'lokasi' => 'Ruang 323',
            'isi_aspirasi' => 'Jaringan lambat saat jam pelajaran.',
            'tanggal' => '2026-12-02',
            'status' => 'Selesai',
            'tanggapan' => 'Router sudah diperbaiki.',
        ]);

        $pending = Aspirasi::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Kipas rusak',
            'lokasi' => 'Ruang 101',
            'isi_aspirasi' => 'Kipas mati.',
            'tanggal' => '2026-12-02',
            'status' => 'Diproses',
        ]);

        $recapResponse = $this->actingAs($admin)->get(route('admin.aspirasi.export-pdf'));
        $recapResponse->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $recapResponse->getContent());
        $this->assertStringContainsString('Jaringan ruang 323 lambat', $recapResponse->getContent());

        $singleResponse = $this->actingAs($admin)->get(route('admin.aspirasi.pdf', $completed));
        $singleResponse->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $singleResponse->getContent());

        $this->actingAs($admin)
            ->get(route('admin.aspirasi.pdf', $pending))
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_student_can_export_own_completed_history_and_single_pdf(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Fasilitas & Kelas']);

        $completed = Aspirasi::create([
            'user_id' => $owner->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Lampu kelas diganti',
            'lokasi' => 'Ruang XII 1',
            'isi_aspirasi' => 'Lampu sudah terang kembali.',
            'tanggal' => '2026-12-02',
            'status' => 'Selesai',
            'tanggapan' => 'Sudah diganti.',
        ]);

        $historyResponse = $this->actingAs($owner)->get(route('aspirasi-saya.export-pdf'));
        $historyResponse->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $historyResponse->getContent());

        $singleResponse = $this->actingAs($owner)->get(route('aspirasi.pdf', $completed));
        $singleResponse->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->actingAs($other)
            ->get(route('aspirasi.pdf', $completed))
            ->assertForbidden();
    }
}

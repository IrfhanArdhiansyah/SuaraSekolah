<?php

namespace Tests\Feature;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenilaianAspirasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_submit_and_update_rating_for_completed_aspirasi(): void
    {
        $student = User::factory()->create(['role' => 'user']);
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Fasilitas & Kelas']);

        $aspirasi = Aspirasi::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'AC kelas diperbaiki',
            'lokasi' => 'Ruang XI RPL 1',
            'isi_aspirasi' => 'AC sudah dingin kembali.',
            'tanggal' => '2026-12-01',
            'status' => 'Selesai',
            'tanggapan' => 'AC telah diservis.',
        ]);

        $this->actingAs($student)
            ->withSession(['_token' => 'test-token'])
            ->post(route('aspirasi.penilaian.store', $aspirasi), [
                '_token' => 'test-token',
                'rating' => 5,
                'komentar' => 'Penanganan sangat cepat dan rapi.',
            ])
            ->assertRedirect(route('aspirasi-saya'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('penilaian_aspirasis', [
            'aspirasi_id' => $aspirasi->id,
            'user_id' => $student->id,
            'rating' => 5,
            'komentar' => 'Penanganan sangat cepat dan rapi.',
        ]);

        // Updating existing rating works cleanly
        $this->actingAs($student)
            ->withSession(['_token' => 'test-token'])
            ->post(route('aspirasi.penilaian.store', $aspirasi), [
                '_token' => 'test-token',
                'rating' => 4,
                'komentar' => 'Sudah baik.',
            ])
            ->assertRedirect(route('aspirasi-saya'));

        $this->assertDatabaseCount('penilaian_aspirasis', 1);
        $this->assertDatabaseHas('penilaian_aspirasis', [
            'aspirasi_id' => $aspirasi->id,
            'rating' => 4,
            'komentar' => 'Sudah baik.',
        ]);
    }

    public function test_owner_cannot_rate_aspirasi_that_is_not_completed(): void
    {
        $student = User::factory()->create(['role' => 'user']);
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Teknologi & Wi-Fi']);

        $aspirasi = Aspirasi::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Wi-Fi lambat',
            'lokasi' => 'Lab 1',
            'isi_aspirasi' => 'Koneksi lambat saat ujian.',
            'tanggal' => '2026-12-01',
            'status' => 'Diproses',
        ]);

        $this->actingAs($student)
            ->withSession(['_token' => 'test-token'])
            ->post(route('aspirasi.penilaian.store', $aspirasi), [
                '_token' => 'test-token',
                'rating' => 5,
            ])
            ->assertRedirect(route('aspirasi-saya'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('penilaian_aspirasis', 0);
    }

    public function test_another_user_cannot_rate_someone_elses_aspirasi(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Fasilitas & Kelas']);

        $aspirasi = Aspirasi::create([
            'user_id' => $owner->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Pintu kelas rusak',
            'lokasi' => 'Ruang X 2',
            'isi_aspirasi' => 'Engsel pintu lepas.',
            'tanggal' => '2026-12-01',
            'status' => 'Selesai',
        ]);

        $this->actingAs($otherUser)
            ->withSession(['_token' => 'test-token'])
            ->post(route('aspirasi.penilaian.store', $aspirasi), [
                '_token' => 'test-token',
                'rating' => 1,
            ])
            ->assertForbidden();
    }
}

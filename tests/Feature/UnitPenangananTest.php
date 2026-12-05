<?php

namespace Tests\Feature;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\UnitPenanganan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitPenangananTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_assign_unit_penanganan_when_updating_aspirasi(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Fasilitas & Kelas']);
        $unit = UnitPenanganan::create([
            'nama_unit' => 'Sarpras',
            'deskripsi' => 'Sarana dan prasarana sekolah.',
        ]);

        $aspirasi = Aspirasi::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Kipas kelas mati',
            'lokasi' => 'Ruang X RPL 2',
            'isi_aspirasi' => 'Kipas angin tidak menyala.',
            'tanggal' => '2026-12-04',
            'status' => 'Dikirim',
        ]);

        $this->actingAs($admin)
            ->withSession(['_token' => 'test-token'])
            ->patch(route('admin.aspirasi.update', $aspirasi), [
                '_token' => 'test-token',
                'status' => 'Diproses',
                'unit_id' => $unit->id,
                'tanggapan' => 'Diteruskan ke tim Sarpras.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('penugasan_aspirasis', [
            'aspirasi_id' => $aspirasi->id,
            'unit_id' => $unit->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['unit_id' => $unit->id]))
            ->assertOk()
            ->assertSee('Kipas kelas mati')
            ->assertSee('Sarpras');
    }

    public function test_admin_can_crud_unit_penanganan(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->withSession(['_token' => 'test-token'])
            ->post(route('admin.unit.store'), [
                '_token' => 'test-token',
                'nama_unit' => 'Tata Usaha',
                'deskripsi' => 'Administrasi sekolah.',
            ])
            ->assertRedirect();

        $unit = UnitPenanganan::where('nama_unit', 'Tata Usaha')->firstOrFail();

        $this->actingAs($admin)
            ->withSession(['_token' => 'test-token'])
            ->patch(route('admin.unit.update', $unit), [
                '_token' => 'test-token',
                'nama_unit' => 'Tata Usaha & Umum',
                'deskripsi' => 'Layanan administrasi.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('unit_penanganans', [
            'id' => $unit->id,
            'nama_unit' => 'Tata Usaha & Umum',
        ]);

        $this->actingAs($admin)
            ->withSession(['_token' => 'test-token'])
            ->delete(route('admin.unit.destroy', $unit), [
                '_token' => 'test-token',
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('unit_penanganans', ['id' => $unit->id]);
    }
}

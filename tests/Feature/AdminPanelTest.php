<?php

namespace Tests\Feature;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_user_cannot_access_admin_panel(): void
    {
        $student = User::factory()->create(['role' => 'user']);

        $this->actingAs($student)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('admin.kategori.index'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('admin.pengguna.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_dashboard_and_update_aspirasi_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Fasilitas & Kelas']);

        $aspirasi = Aspirasi::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Proyektor kelas redup',
            'lokasi' => 'Ruang X RPL 1',
            'isi_aspirasi' => 'Lampu proyektor sudah mulai redup.',
            'tanggal' => '2026-12-01',
            'status' => 'Dikirim',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Proyektor kelas redup');

        $this->actingAs($admin)
            ->withSession(['_token' => 'test-token'])
            ->patch(route('admin.aspirasi.update', $aspirasi), [
                '_token' => 'test-token',
                'status' => 'Selesai',
                'tanggapan' => 'Lampu proyektor sudah diganti baru.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('aspirasis', [
            'id' => $aspirasi->id,
            'status' => 'Selesai',
            'tanggapan' => 'Lampu proyektor sudah diganti baru.',
        ]);

        $this->assertDatabaseHas('notifikasis', [
            'user_id' => $student->id,
            'aspirasi_id' => $aspirasi->id,
        ]);

        // Once status is Selesai, admin dashboard hides the update form and rejects further updates
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Simpan pembaruan')
            ->assertSee('Penanganan selesai');

        $this->actingAs($admin)
            ->withSession(['_token' => 'test-token'])
            ->patch(route('admin.aspirasi.update', $aspirasi), [
                '_token' => 'test-token',
                'status' => 'Diproses',
                'tanggapan' => 'Diubah lagi',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('aspirasis', [
            'id' => $aspirasi->id,
            'status' => 'Selesai',
        ]);
    }

    public function test_admin_can_manage_categories_and_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->withSession(['_token' => 'test-token'])
            ->post(route('admin.kategori.store'), [
                '_token' => 'test-token',
                'nama_kategori' => 'Kantin Sekolah',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('kategoris', ['nama_kategori' => 'Kantin Sekolah']);

        $this->actingAs($admin)
            ->withSession(['_token' => 'test-token'])
            ->patch(route('admin.pengguna.role', $student), [
                '_token' => 'test-token',
                'role' => 'admin',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_sort_aspirations_by_event_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'user']);
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Fasilitas & Kelas']);

        Aspirasi::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Aspirasi tertua',
            'lokasi' => 'Ruang X RPL 1',
            'isi_aspirasi' => 'Laporan kejadian paling awal.',
            'tanggal' => '2026-01-05',
            'status' => 'Dikirim',
        ]);

        Aspirasi::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Aspirasi tengah',
            'lokasi' => 'Ruang X RPL 1',
            'isi_aspirasi' => 'Laporan kejadian di tengah.',
            'tanggal' => '2026-06-15',
            'status' => 'Dikirim',
        ]);

        Aspirasi::create([
            'user_id' => $student->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Aspirasi terbaru',
            'lokasi' => 'Ruang X RPL 1',
            'isi_aspirasi' => 'Laporan kejadian paling akhir.',
            'tanggal' => '2026-11-20',
            'status' => 'Dikirim',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['sort' => 'tanggal_asc']))
            ->assertOk()
            ->assertSeeInOrder(['Aspirasi tertua', 'Aspirasi tengah', 'Aspirasi terbaru']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['sort' => 'tanggal_desc']))
            ->assertOk()
            ->assertSeeInOrder(['Aspirasi terbaru', 'Aspirasi tengah', 'Aspirasi tertua']);
    }
}

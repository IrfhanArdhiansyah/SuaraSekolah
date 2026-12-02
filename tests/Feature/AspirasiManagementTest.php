<?php

namespace Tests\Feature;

use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AspirasiManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_update_an_aspirasi_that_is_waiting_for_verification(): void
    {
        $user = User::factory()->create();
        $aspirasi = $this->createAspirasi($user);

        $this->actingAs($user)
            ->patch(route('aspirasi.update', $aspirasi), [
                'kategori' => 'teknologi',
                'tanggal' => '2026-11-20',
                'lokasi' => 'Lab komputer',
                'judul' => 'Wi-Fi sering terputus',
                'isi_aspirasi' => 'Koneksi Wi-Fi terputus selama pelajaran.',
            ])
            ->assertRedirect(route('aspirasi-saya'))
            ->assertSessionHas('success', 'Aspirasi berhasil diperbarui.');

        $this->assertDatabaseHas('aspirasis', [
            'id' => $aspirasi->id,
            'user_id' => $user->id,
            'judul' => 'Wi-Fi sering terputus',
            'lokasi' => 'Lab komputer',
            'isi_aspirasi' => 'Koneksi Wi-Fi terputus selama pelajaran.',
            'status' => 'Dikirim',
        ]);
        $this->assertDatabaseHas('kategoris', [
            'id' => $aspirasi->fresh()->kategori_id,
            'nama_kategori' => 'Teknologi & Wi-Fi',
        ]);
    }

    public function test_pending_aspirasi_modal_shows_edit_and_delete_actions(): void
    {
        $user = User::factory()->create();
        $aspirasi = $this->createAspirasi($user);

        $this->actingAs($user)
            ->get(route('aspirasi-saya'))
            ->assertOk()
            ->assertSee('id="aspirationModalEditButton"', false)
            ->assertSee('id="aspirationModalDeleteButton"', false)
            ->assertSee('data-update-url="' . route('aspirasi.update', $aspirasi) . '"', false);
    }

    public function test_user_cannot_update_another_users_aspirasi(): void
    {
        $owner = User::factory()->create();
        $anotherUser = User::factory()->create();
        $aspirasi = $this->createAspirasi($owner);

        $this->actingAs($anotherUser)
            ->patch(route('aspirasi.update', $aspirasi), [
                'kategori' => 'fasilitas',
                'tanggal' => '2026-11-20',
                'lokasi' => 'Kelas 1',
                'judul' => 'Aspirasi milik orang lain',
                'isi_aspirasi' => 'Perubahan tidak boleh disimpan.',
            ])
            ->assertForbidden();

        $this->delete(route('aspirasi.destroy', $aspirasi))
            ->assertForbidden();

        $this->assertDatabaseHas('aspirasis', [
            'id' => $aspirasi->id,
            'judul' => 'Kipas kelas tidak berfungsi',
        ]);
    }

    public function test_user_cannot_edit_or_delete_an_aspirasi_after_it_is_being_processed(): void
    {
        $user = User::factory()->create();
        $aspirasi = $this->createAspirasi($user, ['status' => 'Diproses']);

        $this->actingAs($user)
            ->patch(route('aspirasi.update', $aspirasi), [])
            ->assertRedirect(route('aspirasi-saya'))
            ->assertSessionHas('error');

        $this->delete(route('aspirasi.destroy', $aspirasi))
            ->assertRedirect(route('aspirasi-saya'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('aspirasis', ['id' => $aspirasi->id]);
    }

    public function test_owner_can_delete_a_pending_aspirasi_and_its_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('aspirasi/bukti.jpg', 'foto');

        $user = User::factory()->create();
        $aspirasi = $this->createAspirasi($user, ['foto' => 'aspirasi/bukti.jpg']);

        $this->actingAs($user)
            ->delete(route('aspirasi.destroy', $aspirasi))
            ->assertRedirect(route('aspirasi-saya'))
            ->assertSessionHas('success', 'Aspirasi berhasil dihapus.');

        $this->assertDatabaseMissing('aspirasis', ['id' => $aspirasi->id]);
        Storage::disk('public')->assertMissing('aspirasi/bukti.jpg');
    }

    private function createAspirasi(User $user, array $attributes = []): Aspirasi
    {
        $kategori = Kategori::firstOrCreate([
            'nama_kategori' => 'Fasilitas & Kelas',
        ]);

        return Aspirasi::create(array_merge([
            'user_id' => $user->id,
            'kategori_id' => $kategori->id,
            'judul' => 'Kipas kelas tidak berfungsi',
            'lokasi' => 'Kelas 1',
            'isi_aspirasi' => 'Kipas kelas tidak berfungsi sejak pagi.',
            'tanggal' => '2026-11-20',
            'status' => 'Dikirim',
        ], $attributes));
    }
}

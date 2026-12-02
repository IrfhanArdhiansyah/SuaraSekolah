<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AspirasiStoreTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(): array
    {
        return [
            'kategori' => 'fasilitas',
            'tanggal' => '2026-11-20',
            'lokasi' => 'Lab RPL 2 lantai 2',
            'judul' => 'AC laboratorium tidak dingin',
            'isi_aspirasi' => 'AC di lab RPL 2 mati sejak pagi sehingga kelas praktikum terasa panas.',
        ];
    }

    public function test_guest_is_redirected_to_login_when_submitting(): void
    {
        $this->post('/aspirasi', $this->validPayload())->assertRedirect('/login');
    }

    public function test_missing_fields_are_rejected_with_indonesian_messages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/kirim-aspirasi')
            ->post('/aspirasi', [])
            ->assertRedirect('/kirim-aspirasi')
            ->assertSessionHasErrors([
                'kategori' => 'Silakan pilih kategori aspirasi terlebih dahulu.',
                'tanggal' => 'Tanggal kejadian wajib diisi.',
                'lokasi' => 'Lokasi spesifik wajib diisi.',
                'judul' => 'Judul aspirasi wajib diisi.',
                'isi_aspirasi' => 'Deskripsi aspirasi wajib diisi.',
            ]);
    }

    public function test_submitted_aspirasi_is_saved_and_shown_as_the_newest_card(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/aspirasi', $this->validPayload())
            ->assertRedirect('/aspirasi-saya')
            ->assertSessionHas('success')
            ->assertSessionHas('aspirasi_baru_id');

        $this->assertDatabaseHas('aspirasis', [
            'user_id' => $user->id,
            'judul' => 'AC laboratorium tidak dingin',
            'lokasi' => 'Lab RPL 2 lantai 2',
            'status' => 'Dikirim',
        ]);

        $response = $this->actingAs($user)->get('/aspirasi-saya');

        $response->assertOk()
            ->assertSee('AC laboratorium tidak dingin')
            ->assertSee('Lab RPL 2 lantai 2')
            ->assertSee('data-judul="AC laboratorium tidak dingin"', false);

        $this->assertLessThan(
            strpos($response->getContent(), 'AC laboratorium tidak dingin'),
            strpos($response->getContent(), 'Jaringan sering lag'),
            'Aspirasi terbaru harus tampil di atas data contoh.'
        );
    }

    public function test_list_renders_modal_dialog_for_aspirasi_detail(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/aspirasi-saya')
            ->assertOk()
            ->assertSee('role="dialog"', false)
            ->assertSee('aria-modal="true"', false)
            ->assertSee('id="aspirationModal"', false);
    }
}

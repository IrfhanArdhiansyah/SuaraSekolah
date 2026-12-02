<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationAlertsTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_creation_message_is_shown_on_login_page(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswa@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Akun berhasil dibuat. Silahkan login!');
    }

    public function test_successful_login_message_is_shown_on_dashboard(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                'untuk kemajuan sekolah kita bersama.',
                'Berhasil Login!',
            ]);
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Silahkan login terlebih dahulu!');
    }

    public function test_logout_message_is_shown_on_home_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Anda telah logout!');
    }

    public function test_failed_login_message_is_shown_on_login_page(): void
    {
        $this->post(route('login.store'), [
            'email' => 'unknown@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Email dan password tidak sesuai. Silahkan coba lagi!');
    }
}
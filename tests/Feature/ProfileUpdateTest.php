<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_update_name(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'password' => 'password123',
        ]);

        $this->actingAs($user)
            ->patch(route('profil.update'), [
                'name' => 'Nama Baru',
            ])
            ->assertRedirect(route('profil'))
            ->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
        ]);
    }

    public function test_student_can_update_password_with_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $this->actingAs($user)
            ->patch(route('profil.update'), [
                'name' => $user->name,
                'current_password' => 'password123',
                'password' => 'password456',
                'password_confirmation' => 'password456',
            ])
            ->assertRedirect(route('profil'))
            ->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $this->assertTrue(Hash::check('password456', $user->fresh()->password));
    }

    public function test_student_cannot_update_password_with_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $this->actingAs($user)
            ->from(route('profil'))
            ->patch(route('profil.update'), [
                'name' => $user->name,
                'current_password' => 'password-salah',
                'password' => 'password456',
                'password_confirmation' => 'password456',
            ])
            ->assertRedirect(route('profil'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password123', $user->fresh()->password));
    }

    public function test_password_confirmation_must_match(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $this->actingAs($user)
            ->patch(route('profil.update'), [
                'name' => $user->name,
                'current_password' => 'password123',
                'password' => 'password456',
                'password_confirmation' => 'password789',
            ])
            ->assertSessionHasErrors('password');
    }
}

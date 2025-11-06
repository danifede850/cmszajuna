<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = Volt::test('auth.register')
            ->set('adminPassword', 'admin123')
            ->call('validateAdminPassword')
            ->set('name', 'Test User')
            ->set('email', 'test@example.com')
            ->set('documentType', 'CC')
            ->set('document', '12345678')
            ->set('password', 'Password123')
            ->set('password_confirmation', 'Password123')
            ->call('register');

        $response
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
    }
}

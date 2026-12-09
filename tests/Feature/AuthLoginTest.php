<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_login_and_register_is_not_available(): void
    {
        $this->get('/')->assertRedirect('/login');

        $this->get('/login')
            ->assertOk()
            ->assertSee('SIAP')
            ->assertSee('Selamat Datang!')
            ->assertDontSee('Belum punya akun?');

        $this->get('/register')->assertNotFound();
    }

    public function test_migration_creates_default_admin_with_hashed_password(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertSame('aktif', $admin->status);
        $this->assertNotSame('password123', $admin->password);
        $this->assertTrue(Hash::check('password123', $admin->password));
    }

    public function test_admin_can_login_with_username_or_email_and_logout(): void
    {
        $this->post('/login', [
            'login' => 'admin',
            'password' => 'password123',
        ])->assertRedirect('/beranda');

        $this->assertAuthenticated();

        $this->get('/beranda')
            ->assertOk()
            ->assertSee('Admin SIAP');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', [
            'login' => 'admin@siap.test',
            'password' => 'password123',
        ])->assertRedirect('/beranda');

        $this->assertAuthenticated();
    }

    public function test_login_rejects_wrong_password_and_inactive_user(): void
    {
        $this->post('/login', [
            'login' => 'admin',
            'password' => 'salah',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();

        User::factory()->create([
            'username' => 'nonaktif.user',
            'password' => 'password123',
            'status' => 'nonaktif',
        ]);

        $this->post('/login', [
            'login' => 'nonaktif.user',
            'password' => 'password123',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function testRootRedirectsToLoginAndRegisterIsNotAvailable(): void
    {
        $this->get('/')->assertRedirect('/login');

        $this->get('/login')
            ->assertOk()
            ->assertSee('SIAP')
            ->assertSee('Selamat Datang!')
            ->assertDontSee('Belum punya akun?');

        $this->get('/register')->assertNotFound();
    }

    public function testMigrationCreatesDefaultAdminWithHashedPassword(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertSame('aktif', $admin->status);
        $this->assertNotSame('password123', $admin->password);
        $this->assertTrue(Hash::check('password123', $admin->password));
    }

    public function testAllThreeRolesCanLoginWithUsernameAndEmail(): void
    {
        $this->seed();

        $skenario = [
            ['admin', 'admin@siap.test', 'password123', '/admin/beranda'],
            ['sarah.amelia', 'sarah@siap.test', 'password', '/karyawan/beranda'],
            ['owner', 'owner@siap.test', 'password', '/pemilik/beranda'],
        ];

        foreach ($skenario as [$username, $email, $password, $tujuan]) {
            $this->post('/login', ['login' => $username, 'password' => $password])
                ->assertRedirect($tujuan);
            $this->assertAuthenticated();
            $this->get('/')->assertRedirect($tujuan);
            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();

            $this->post('/login', ['login' => $email, 'password' => $password])
                ->assertRedirect($tujuan);
            $this->assertAuthenticated();
            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function testLoginRejectsWrongPasswordAndInactiveAccount(): void
    {
        $this->seed();

        $this->post('/login', [
            'login' => 'admin',
            'password' => 'salah',
        ])->assertSessionHasErrors('login');
        $this->assertGuest();

        $this->post('/login', [
            'login' => 'gede.putra',
            'password' => 'password',
        ])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function testCrossRoleAccessReturnsForbiddenAndDeactivatedUserIsLoggedOut(): void
    {
        $this->seed();

        $karyawan = User::where('username', 'sarah.amelia')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();
        $pemilik = User::where('username', 'owner')->firstOrFail();

        $this->actingAs($karyawan)->get('/admin/beranda')->assertForbidden();
        $this->actingAs($karyawan)->get('/pemilik/beranda')->assertForbidden();

        $this->actingAs($admin)->get('/karyawan/beranda')->assertForbidden();
        $this->actingAs($admin)->get('/pemilik/beranda')->assertForbidden();

        $this->actingAs($pemilik)->get('/admin/beranda')->assertForbidden();
        $this->actingAs($pemilik)->get('/karyawan/beranda')->assertForbidden();

        $karyawan->update(['status' => 'nonaktif']);

        $this->actingAs($karyawan->fresh())
            ->get('/karyawan/beranda')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function testThreeRoleDashboardsRenderRealSeededData(): void
    {
        $this->seed();

        $karyawan = User::where('username', 'sarah.amelia')->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();
        $pemilik = User::where('username', 'owner')->firstOrFail();

        $this->actingAs($karyawan)
            ->get('/karyawan/beranda')
            ->assertOk()
            ->assertSee('Halo, Sarah')
            ->assertSee('Sudah Absen')
            ->assertSee('Sesi 1')
            ->assertSee('Sedang Berlangsung')
            ->assertSee('Rp240.000');

        $this->actingAs($admin)
            ->get('/admin/beranda')
            ->assertOk()
            ->assertSee('Halo, Admin')
            ->assertSee('67%')
            ->assertSee('6 Produk')
            ->assertSee('4.721 Item')
            ->assertSee('Rp240.000')
            ->assertSee('Penjualan Serum Booster')
            ->assertSee('Barang Masuk');

        $this->actingAs($pemilik)
            ->get('/pemilik/beranda')
            ->assertOk()
            ->assertSee('Halo, Pemilik Usaha!')
            ->assertSee('67%')
            ->assertSee('Rp240.000')
            ->assertSee('4.721')
            ->assertSee('Sunscreen SPF 50')
            ->assertSee('Cleansing Balm')
            ->assertSee('Face Mask');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\RiwayatStok;
use App\Models\SesiLive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function testAdminCanManageKaryawanAndMonitorAbsensi(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        // Tambah karyawan baru
        $this->actingAs($admin)
            ->post('/admin/karyawan', [
                'nama' => 'Ayu Nia',
                'username' => 'ayu.nia',
                'email' => 'ayu@siap.test',
                'password' => 'rahasia123',
                'role' => 'karyawan',
                'status' => 'aktif',
            ])
            ->assertRedirect('/admin/karyawan')
            ->assertSessionHas('sukses');

        $ayu = User::where('username', 'ayu.nia')->firstOrFail();
        $this->assertTrue(Hash::check('rahasia123', $ayu->password));
        $this->assertSame('aktif', $ayu->status);

        // Search karyawan
        $this->actingAs($admin)
            ->get('/admin/karyawan?cari=Ayu')
            ->assertOk()
            ->assertSee('Ayu Nia')
            ->assertSee('ayu.nia');

        // Edit & soft-disable tanpa ubah password
        $this->actingAs($admin)
            ->put('/admin/karyawan/'.$ayu->id_user, [
                'nama' => 'Ayu Nia Putri',
                'username' => 'ayu.nia',
                'email' => 'ayu@siap.test',
                'password' => '',
                'role' => 'karyawan',
                'status' => 'nonaktif',
            ])
            ->assertRedirect('/admin/karyawan')
            ->assertSessionHas('sukses');

        $ayu->refresh();
        $this->assertSame('Ayu Nia Putri', $ayu->nama);
        $this->assertSame('nonaktif', $ayu->status);
        $this->assertTrue(Hash::check('rahasia123', $ayu->password));

        // Admin tidak bisa menonaktifkan akun sendiri
        $this->actingAs($admin)
            ->put('/admin/karyawan/'.$admin->id_user, [
                'nama' => $admin->nama,
                'username' => $admin->username,
                'email' => $admin->email,
                'role' => 'admin',
                'status' => 'nonaktif',
            ])
            ->assertRedirect('/admin/karyawan')
            ->assertSessionHas('error');
        $this->assertSame('aktif', $admin->fresh()->status);

        // Pantau absensi per tanggal
        Absensi::create([
            'id_user' => $ayu->id_user,
            'tanggal' => '2026-11-23',
            'jam_masuk' => '08:55:00',
            'jam_pulang' => '17:00:00',
            'status_kehadiran' => 'hadir',
        ]);

        $this->actingAs($admin)
            ->get('/admin/karyawan/absensi?tanggal=2026-11-23')
            ->assertOk()
            ->assertSee('Ayu Nia Putri')
            ->assertSee('08:55')
            ->assertSee('17:00');
    }

    public function testAdminCanManageSesiLiveAndPreventsDuplicateOrderOnSameDate(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/sesiLive', [
                'tanggal' => '2026-12-15',
                'urutanSesi' => 1,
                'jamMulai' => '10:00',
                'jamSelesai' => '12:00',
                'status' => 'aktif',
            ])
            ->assertRedirect('/admin/sesiLive?tanggal=2026-12-15')
            ->assertSessionHas('sukses');

        $sesi = SesiLive::where('tanggal', '2026-12-15')->where('urutan_sesi', 1)->firstOrFail();

        // Duplikat urutan di tanggal sama ditolak
        $this->actingAs($admin)
            ->post('/admin/sesiLive', [
                'tanggal' => '2026-12-15',
                'urutanSesi' => 1,
                'jamMulai' => '13:00',
                'jamSelesai' => '15:00',
                'status' => 'aktif',
            ])
            ->assertSessionHasErrors('urutanSesi');

        // Jam selesai <= jam mulai ditolak
        $this->actingAs($admin)
            ->post('/admin/sesiLive', [
                'tanggal' => '2026-12-15',
                'urutanSesi' => 2,
                'jamMulai' => '15:00',
                'jamSelesai' => '14:00',
                'status' => 'aktif',
            ])
            ->assertSessionHasErrors('jamSelesai');

        // Update sesi live ke selesai
        $this->actingAs($admin)
            ->put('/admin/sesiLive/'.$sesi->id_sesi, [
                'tanggal' => '2026-12-15',
                'urutanSesi' => 1,
                'jamMulai' => '10:00',
                'jamSelesai' => '12:30',
                'status' => 'selesai',
            ])
            ->assertRedirect('/admin/sesiLive?tanggal=2026-12-15')
            ->assertSessionHas('sukses');

        $this->assertSame('selesai', $sesi->fresh()->status);

        $this->actingAs($admin)
            ->get('/admin/sesiLive?tanggal=2026-12-15')
            ->assertOk()
            ->assertSee('Sesi 1')
            ->assertSee('2 Jam 30 Menit');
    }

    public function testAdminCanManageProdukUploadImageAndSoftDisable(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin')->firstOrFail();

        $gambar = UploadedFile::fake()->create('serum.jpg', 100, 'image/jpeg');

        $this->actingAs($admin)
            ->post('/admin/produk', [
                'kodeProduk' => 'PRD-NEW1',
                'namaProduk' => 'Night Cream',
                'harga' => 75000,
                'stok' => 50,
                'status' => 'aktif',
                'gambar' => $gambar,
            ])
            ->assertRedirect('/admin/produk')
            ->assertSessionHas('sukses');

        $produk = Produk::where('kode_produk', 'PRD-NEW1')->firstOrFail();
        $this->assertNotNull($produk->gambar);
        Storage::disk('public')->assertExists($produk->gambar);

        // Edit produk & soft-disable
        $this->actingAs($admin)
            ->put('/admin/produk/'.$produk->id_produk, [
                'kodeProduk' => 'PRD-NEW1',
                'namaProduk' => 'Night Cream Gold',
                'harga' => 85000,
                'status' => 'aktif',
            ])
            ->assertRedirect('/admin/produk')
            ->assertSessionHas('sukses');

        $this->assertSame('Night Cream Gold', $produk->fresh()->nama_produk);
        $this->assertSame('85000.00', (string) $produk->fresh()->harga);

        $this->actingAs($admin)
            ->patch('/admin/produk/'.$produk->id_produk.'/status')
            ->assertRedirect('/admin/produk');

        $this->assertSame('nonaktif', $produk->fresh()->status);

        $this->actingAs($admin)
            ->get('/admin/produk?cari=Night')
            ->assertOk()
            ->assertSee('Night Cream Gold');
    }

    public function testAdminBarangMasukAndPenyesuaianStokEnforceIntegrity(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $produk = Produk::create([
            'kode_produk' => 'PRD-STK1',
            'nama_produk' => 'Toner Glow',
            'harga' => 45000,
            'stok' => 10,
            'status' => 'aktif',
        ]);

        // Barang masuk +25
        $this->actingAs($admin)
            ->post('/admin/stok/barangMasuk', [
                'tanggal' => '2026-12-10',
                'idProduk' => $produk->id_produk,
                'jumlah' => 25,
                'keterangan' => 'Restok Mingguan',
            ])
            ->assertRedirect('/admin/stok')
            ->assertSessionHas('sukses');

        $this->assertSame(35, $produk->fresh()->stok);
        $this->assertDatabaseHas('riwayat_stok', [
            'id_produk' => $produk->id_produk,
            'jenis_mutasi' => 'masuk',
            'jumlah' => 25,
            'alasan_keterangan' => 'Restok Mingguan',
        ]);

        // Penyesuaian tanpa alasan wajib ditolak
        $this->actingAs($admin)
            ->post('/admin/stok/penyesuaianStok', [
                'tanggal' => '2026-12-10',
                'idProduk' => $produk->id_produk,
                'jumlah' => 5,
                'jenisMutasi' => 'kurang',
                'alasan' => '',
            ])
            ->assertSessionHasErrors('alasan');

        // Pengurangan melebihi stok ditolak (stok tidak boleh negatif)
        $this->actingAs($admin)
            ->post('/admin/stok/penyesuaianStok', [
                'tanggal' => '2026-12-10',
                'idProduk' => $produk->id_produk,
                'jumlah' => 100,
                'jenisMutasi' => 'kurang',
                'alasan' => 'Salah hitung',
            ])
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(35, $produk->fresh()->stok);

        // Pengurangan valid -5
        $this->actingAs($admin)
            ->post('/admin/stok/penyesuaianStok', [
                'tanggal' => '2026-12-10',
                'idProduk' => $produk->id_produk,
                'jumlah' => 5,
                'jenisMutasi' => 'kurang',
                'alasan' => 'Produk kadaluwarsa',
            ])
            ->assertRedirect('/admin/stok')
            ->assertSessionHas('sukses');

        $this->assertSame(30, $produk->fresh()->stok);
        $this->assertSame(2, RiwayatStok::where('id_produk', $produk->id_produk)->count());

        $this->actingAs($admin)
            ->get('/admin/stok')
            ->assertOk()
            ->assertSee('Barang Masuk')
            ->assertSee('Penyesuaian Stok')
            ->assertSee('Produk kadaluwarsa');
    }

    public function testAdminCanMonitorPenjualanAndNonAdminIsForbidden(): void
    {
        $this->seed();

        $admin = User::where('username', 'admin')->firstOrFail();
        $sarah = User::where('username', 'sarah.amelia')->firstOrFail();
        $owner = User::where('username', 'owner')->firstOrFail();
        $sesi = SesiLive::where('urutan_sesi', 1)->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/penjualan?karyawan='.$sarah->id_user.'&periode='.now()->format('Y-m'))
            ->assertOk()
            ->assertSee('Sarah Amelia')
            ->assertSee('Sesi 1')
            ->assertSee('Rp240.000');

        $this->actingAs($admin)
            ->get('/admin/penjualan/detail/'.$sesi->id_sesi.'/'.$sarah->id_user)
            ->assertOk()
            ->assertSee('Serum Booster')
            ->assertSee('Toner Glow')
            ->assertSee('Rp240.000');

        $this->assertGreaterThan(0, DetailPenjualan::count());

        foreach ([$sarah, $owner] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get('/admin/karyawan')->assertForbidden();
            $this->actingAs($nonAdmin)->get('/admin/karyawan/absensi')->assertForbidden();
            $this->actingAs($nonAdmin)->get('/admin/sesiLive')->assertForbidden();
            $this->actingAs($nonAdmin)->get('/admin/produk')->assertForbidden();
            $this->actingAs($nonAdmin)->get('/admin/stok')->assertForbidden();
            $this->actingAs($nonAdmin)->get('/admin/penjualan')->assertForbidden();
        }
    }
}

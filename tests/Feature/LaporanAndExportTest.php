<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\SesiLive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanAndExportTest extends TestCase
{
    use RefreshDatabase;

    public function testAdminAndPemilikCanViewAllThreeReportTabsWithCorrectAccess(): void
    {
        $this->seed();

        $admin = User::where('username', 'admin')->firstOrFail();
        $pemilik = User::where('username', 'owner')->firstOrFail();
        $karyawan = User::where('username', 'sarah.amelia')->firstOrFail();
        $periode = now()->format('Y-m');

        // Admin melihat 3 tab + tombol Unduh Laporan
        $this->actingAs($admin)
            ->get('/admin/laporan?tab=penjualan&periode='.$periode)
            ->assertOk()
            ->assertSee('Rincian Penjualan Per Sesi')
            ->assertSee('Rp240.000')
            ->assertSee('5 Unit')
            ->assertSee('Unduh Laporan');

        $this->actingAs($admin)
            ->get('/admin/laporan?tab=absensi&periode='.$periode)
            ->assertOk()
            ->assertSee('Rincian Absensi Karyawan')
            ->assertSee('Sarah Amelia')
            ->assertSee('Unduh Laporan');

        $this->actingAs($admin)
            ->get('/admin/laporan?tab=stok&periode='.$periode)
            ->assertOk()
            ->assertSee('Rincian Stok Barang')
            ->assertSee('Produk dengan Stok Menipis')
            ->assertSee('Sunscreen SPF 50')
            ->assertSee('Unduh Laporan');

        // Pemilik Usaha melihat 3 tab secara read-only (tanpa tombol Unduh Laporan)
        foreach (['penjualan', 'absensi', 'stok'] as $tab) {
            $this->actingAs($pemilik)
                ->get('/pemilik/laporan?tab='.$tab.'&periode='.$periode)
                ->assertOk()
                ->assertDontSee('Unduh Laporan');
        }

        // Pemilik Usaha diblokir akses ekspor CSV & route laporan admin (tampil halaman custom 403)
        $this->actingAs($pemilik)
            ->get('/admin/laporan')
            ->assertForbidden()
            ->assertSee('Akses Ditolak')
            ->assertSee('Kembali ke Beranda');
        $this->actingAs($pemilik)->get('/admin/laporan/export?tab=penjualan')->assertForbidden();

        // Karyawan diblokir di seluruh route laporan
        $this->actingAs($karyawan)->get('/admin/laporan')->assertForbidden();
        $this->actingAs($karyawan)->get('/admin/laporan/export?tab=penjualan')->assertForbidden();
        $this->actingAs($karyawan)->get('/pemilik/laporan')->assertForbidden();
    }

    public function testAdminCanExportCsvWithUtf8BomForAllThreeTabs(): void
    {
        $this->seed();

        $admin = User::where('username', 'admin')->firstOrFail();
        $periode = now()->format('Y-m');

        $ekspektasi = [
            'penjualan' => ['Tanggal,"Sesi Live","Jam WITA","Produk Terjual","Total Penjualan (Rp)"', '240000'],
            'absensi' => ['"Nama Karyawan",Tanggal,"Jam Masuk (WITA)","Jam Pulang (WITA)","Status Kehadiran"', 'Sarah Amelia'],
            'stok' => ['"Kode Produk","Nama Produk","Stok Awal",Masuk,Terjual,"Stok Akhir","Status Stok"', 'Sunscreen SPF 50'],
        ];

        foreach ($ekspektasi as $tab => [$headerCsv, $isiBaris]) {
            $response = $this->actingAs($admin)
                ->get('/admin/laporan/export?tab='.$tab.'&periode='.$periode);

            $response->assertOk();
            $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));

            $konten = $response->streamedContent();
            $this->assertStringStartsWith("\xEF\xBB\xBF", $konten, "CSV tab {$tab} wajib diawali UTF-8 BOM.");
            $this->assertStringContainsString($headerCsv, $konten);
            $this->assertStringContainsString($isiBaris, $konten);
        }
    }

    public function testEndToEndThreeRoleOperationalToReportFlow(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $karyawan = User::factory()->create([
            'nama' => 'Budi Santoso',
            'username' => 'budi.santoso',
            'role' => 'karyawan',
            'status' => 'aktif',
        ]);
        $pemilik = User::factory()->create([
            'nama' => 'Owner Utama',
            'username' => 'owner.utama',
            'role' => 'pemilik_usaha',
            'status' => 'aktif',
        ]);

        $hariIni = now()->toDateString();
        $periode = now()->format('Y-m');

        // 1. Admin tambah produk, tambah barang masuk, dan buat sesi live
        $this->actingAs($admin)->post('/admin/produk', [
            'kodeProduk' => 'PRD-E2E',
            'namaProduk' => 'Lip Tint Cherry',
            'harga' => 60000,
            'stok' => 5,
            'status' => 'aktif',
        ])->assertRedirect('/admin/produk');

        $produk = Produk::where('kode_produk', 'PRD-E2E')->firstOrFail();

        $this->actingAs($admin)->post('/admin/stok/barangMasuk', [
            'tanggal' => $hariIni,
            'idProduk' => $produk->id_produk,
            'jumlah' => 10,
            'keterangan' => 'Stok awal live',
        ])->assertRedirect('/admin/stok');

        $this->actingAs($admin)->post('/admin/sesiLive', [
            'tanggal' => $hariIni,
            'urutanSesi' => 1,
            'jamMulai' => '10:00',
            'jamSelesai' => '12:00',
            'status' => 'aktif',
        ])->assertRedirect('/admin/sesiLive?tanggal='.$hariIni);

        $sesi = SesiLive::where('tanggal', $hariIni)->where('urutan_sesi', 1)->firstOrFail();

        // 2. Karyawan absen masuk lalu mencatat penjualan 6 unit (stok 15 -> 9, masuk kategori menipis <= 10)
        $this->actingAs($karyawan)->post('/karyawan/absensi/masuk')
            ->assertRedirect('/karyawan/absensi');

        $this->actingAs($karyawan)->post('/karyawan/penjualan', [
            'idSesi' => $sesi->id_sesi,
            'items' => [
                ['idProduk' => $produk->id_produk, 'jumlah' => 6],
            ],
        ])->assertRedirect('/karyawan/penjualan/berhasil');

        $this->assertSame(9, $produk->fresh()->stok);

        // 3. Pemilik Usaha memverifikasi Beranda & 3 Tab Laporan (read-only)
        $this->actingAs($pemilik)
            ->get('/pemilik/beranda')
            ->assertOk()
            ->assertSee('Rp360.000')
            ->assertSee('Lip Tint Cherry')
            ->assertSee('9 Unit');

        $this->actingAs($pemilik)
            ->get('/pemilik/laporan?tab=penjualan&periode='.$periode)
            ->assertOk()
            ->assertSee('Rp360.000')
            ->assertSee('6 Unit');

        $this->actingAs($pemilik)
            ->get('/pemilik/laporan?tab=absensi&periode='.$periode)
            ->assertOk()
            ->assertSee('Budi Santoso');

        $this->actingAs($pemilik)
            ->get('/pemilik/laporan?tab=stok&periode='.$periode)
            ->assertOk()
            ->assertSee('Lip Tint Cherry')
            ->assertSee('9 Unit');
    }
}

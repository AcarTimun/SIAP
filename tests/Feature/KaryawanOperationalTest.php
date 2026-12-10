<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\SesiLive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class KaryawanOperationalTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function testCheckInHadirTerlambatDoubleCheckInAndCheckOutFlow(): void
    {
        $karyawanTepatWaktu = User::factory()->create(['role' => 'karyawan', 'status' => 'aktif']);
        $karyawanTerlambat = User::factory()->create(['role' => 'karyawan', 'status' => 'aktif']);

        // Check-out sebelum check-in wajib ditolak
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 8, 30, 0, 'Asia/Makassar'));

        $this->actingAs($karyawanTepatWaktu)
            ->post('/karyawan/absensi/pulang')
            ->assertRedirect('/karyawan/absensi')
            ->assertSessionHas('error');

        // Check-in <= 09:00:00 WITA -> hadir
        $this->actingAs($karyawanTepatWaktu)
            ->post('/karyawan/absensi/masuk')
            ->assertRedirect('/karyawan/absensi')
            ->assertSessionHas('sukses');

        $absensi1 = Absensi::where('id_user', $karyawanTepatWaktu->id_user)
            ->where('tanggal', '2026-12-10')
            ->firstOrFail();

        $this->assertSame('hadir', $absensi1->status_kehadiran);
        $this->assertSame('08:30:00', $absensi1->jam_masuk);
        $this->assertNull($absensi1->jam_pulang);

        // Dobel check-in ditolak
        $this->actingAs($karyawanTepatWaktu)
            ->post('/karyawan/absensi/masuk')
            ->assertRedirect('/karyawan/absensi')
            ->assertSessionHas('error');

        $this->assertSame(1, Absensi::where('id_user', $karyawanTepatWaktu->id_user)->count());

        // Check-out normal
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 17, 5, 0, 'Asia/Makassar'));

        $this->actingAs($karyawanTepatWaktu)
            ->post('/karyawan/absensi/pulang')
            ->assertRedirect('/karyawan/absensi')
            ->assertSessionHas('sukses');

        $this->assertSame('17:05:00', $absensi1->fresh()->jam_pulang);

        // Dobel check-out ditolak
        $this->actingAs($karyawanTepatWaktu)
            ->post('/karyawan/absensi/pulang')
            ->assertRedirect('/karyawan/absensi')
            ->assertSessionHas('error');

        // Check-in > 09:00:00 WITA -> terlambat
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 9, 15, 0, 'Asia/Makassar'));

        $this->actingAs($karyawanTerlambat)
            ->post('/karyawan/absensi/masuk')
            ->assertRedirect('/karyawan/absensi')
            ->assertSessionHas('sukses');

        $absensi2 = Absensi::where('id_user', $karyawanTerlambat->id_user)
            ->where('tanggal', '2026-12-10')
            ->firstOrFail();

        $this->assertSame('terlambat', $absensi2->status_kehadiran);

        $this->actingAs($karyawanTepatWaktu)
            ->get('/karyawan/absensi')
            ->assertOk()
            ->assertSee('Sudah Absen Pulang')
            ->assertSee('Absen Masuk')
            ->assertSee('Absen Pulang');
    }

    public function testKaryawanCanSelectActiveLiveSession(): void
    {
        $karyawan = User::factory()->create(['role' => 'karyawan', 'status' => 'aktif']);
        $hariIni = now()->toDateString();

        $sesiAktif = SesiLive::create([
            'tanggal' => $hariIni,
            'urutan_sesi' => 1,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'status' => 'aktif',
            'total_penjualan' => 0,
        ]);

        SesiLive::create([
            'tanggal' => $hariIni,
            'urutan_sesi' => 2,
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '15:00:00',
            'status' => 'selesai',
            'total_penjualan' => 0,
        ]);

        $this->actingAs($karyawan)
            ->get('/karyawan/sesiLive')
            ->assertOk()
            ->assertSee('Sesi 1')
            ->assertDontSee('Sesi 2');

        $this->actingAs($karyawan)
            ->get('/karyawan/penjualan/create?sesi='.$sesiAktif->id_sesi)
            ->assertOk()
            ->assertSee('Sesi 1');
    }

    public function testMultiProductSaleDeductsStockUpdatesSessionAndShowsHistoryDetail(): void
    {
        $karyawan = User::factory()->create(['role' => 'karyawan', 'status' => 'aktif']);
        $karyawanLain = User::factory()->create(['role' => 'karyawan', 'status' => 'aktif']);

        $sesi = SesiLive::create([
            'tanggal' => now()->toDateString(),
            'urutan_sesi' => 1,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'status' => 'aktif',
            'total_penjualan' => 0,
        ]);

        $produk1 = Produk::create([
            'kode_produk' => 'PRD-T01',
            'nama_produk' => 'Serum Booster',
            'harga' => 50000,
            'stok' => 20,
            'status' => 'aktif',
        ]);

        $produk2 = Produk::create([
            'kode_produk' => 'PRD-T02',
            'nama_produk' => 'Toner Glow',
            'harga' => 45000,
            'stok' => 15,
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($karyawan)->post('/karyawan/penjualan', [
            'idSesi' => $sesi->id_sesi,
            'items' => [
                ['idProduk' => $produk1->id_produk, 'jumlah' => 2],
                ['idProduk' => $produk2->id_produk, 'jumlah' => 3],
            ],
        ]);

        $response->assertRedirect('/karyawan/penjualan/berhasil');

        $this->assertSame(18, $produk1->fresh()->stok);
        $this->assertSame(12, $produk2->fresh()->stok);
        $this->assertSame('235000.00', (string) $sesi->fresh()->total_penjualan);
        $this->assertSame(2, DetailPenjualan::where('id_sesi', $sesi->id_sesi)->count());

        $this->actingAs($karyawan)
            ->get('/karyawan/penjualan/berhasil')
            ->assertOk()
            ->assertSee('Penjualan Berhasil!')
            ->assertSee('Rp235.000');

        $this->actingAs($karyawan)
            ->get('/karyawan/penjualan/riwayat?periode='.now()->format('Y-m'))
            ->assertOk()
            ->assertSee('Sesi 1')
            ->assertSee('5 Produk')
            ->assertSee('Rp235.000');

        $this->actingAs($karyawan)
            ->get('/karyawan/penjualan/detail/'.$sesi->id_sesi)
            ->assertOk()
            ->assertSee('Serum Booster')
            ->assertSee('Toner Glow')
            ->assertSee('Rp235.000');

        // Karyawan lain tidak boleh mengakses detail sesi yang bukan miliknya
        $this->actingAs($karyawanLain)
            ->get('/karyawan/penjualan/detail/'.$sesi->id_sesi)
            ->assertNotFound();
    }

    public function testSaleRollsBackAtomicallyWhenAnyProductHasInsufficientStock(): void
    {
        $karyawan = User::factory()->create(['role' => 'karyawan', 'status' => 'aktif']);

        $sesi = SesiLive::create([
            'tanggal' => now()->toDateString(),
            'urutan_sesi' => 1,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'status' => 'aktif',
            'total_penjualan' => 100000,
        ]);

        $produkCukup = Produk::create([
            'kode_produk' => 'PRD-R01',
            'nama_produk' => 'Serum Aman',
            'harga' => 50000,
            'stok' => 10,
            'status' => 'aktif',
        ]);

        $produkKurang = Produk::create([
            'kode_produk' => 'PRD-R02',
            'nama_produk' => 'Sunscreen Terbatas',
            'harga' => 65000,
            'stok' => 3,
            'status' => 'aktif',
        ]);

        $this->actingAs($karyawan)
            ->from('/karyawan/penjualan/create?sesi='.$sesi->id_sesi)
            ->post('/karyawan/penjualan', [
                'idSesi' => $sesi->id_sesi,
                'items' => [
                    ['idProduk' => $produkCukup->id_produk, 'jumlah' => 2],
                    ['idProduk' => $produkKurang->id_produk, 'jumlah' => 5],
                ],
            ])
            ->assertSessionHasErrors('items');

        // Rollback atomik: stok produk pertama tidak berkurang & tidak ada detail tercatat
        $this->assertSame(10, $produkCukup->fresh()->stok);
        $this->assertSame(3, $produkKurang->fresh()->stok);
        $this->assertSame('100000.00', (string) $sesi->fresh()->total_penjualan);
        $this->assertSame(0, DetailPenjualan::count());
    }

    public function testSaleRejectsInactiveSessionAndNonKaryawanAccessIsForbidden(): void
    {
        $karyawan = User::factory()->create(['role' => 'karyawan', 'status' => 'aktif']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $pemilik = User::factory()->create(['role' => 'pemilik_usaha', 'status' => 'aktif']);

        $sesiSelesai = SesiLive::create([
            'tanggal' => now()->toDateString(),
            'urutan_sesi' => 1,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'status' => 'selesai',
            'total_penjualan' => 0,
        ]);

        $produk = Produk::create([
            'kode_produk' => 'PRD-S01',
            'nama_produk' => 'Face Mask',
            'harga' => 25000,
            'stok' => 10,
            'status' => 'aktif',
        ]);

        $this->actingAs($karyawan)
            ->post('/karyawan/penjualan', [
                'idSesi' => $sesiSelesai->id_sesi,
                'items' => [
                    ['idProduk' => $produk->id_produk, 'jumlah' => 1],
                ],
            ])
            ->assertSessionHasErrors('idSesi');

        $this->assertSame(10, $produk->fresh()->stok);

        foreach ([$admin, $pemilik] as $nonKaryawan) {
            $this->actingAs($nonKaryawan)->get('/karyawan/absensi')->assertForbidden();
            $this->actingAs($nonKaryawan)->get('/karyawan/sesiLive')->assertForbidden();
            $this->actingAs($nonKaryawan)->get('/karyawan/penjualan/create')->assertForbidden();
            $this->actingAs($nonKaryawan)->get('/karyawan/penjualan/riwayat')->assertForbidden();
        }
    }
}

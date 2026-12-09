<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\RiwayatStok;
use App\Models\SesiLive;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_six_domain_tables_and_seeded_relations_work(): void
    {
        foreach (['users', 'absensi', 'sesi_live', 'produk', 'detail_penjualan', 'riwayat_stok'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table: {$table}");
        }

        $this->seed();

        $this->assertSame(6, User::count());
        $this->assertSame(6, Produk::count());
        $this->assertSame(3, SesiLive::count());
        $this->assertSame(4, Absensi::count());
        $this->assertSame(2, DetailPenjualan::count());
        $this->assertSame(3, RiwayatStok::count());

        $sarah = User::where('username', 'sarah.amelia')->firstOrFail();
        $this->assertTrue($sarah->isAktif());
        $this->assertCount(2, $sarah->absensi);
        $this->assertCount(2, $sarah->detailPenjualan);

        $detail = DetailPenjualan::with(['sesiLive', 'produk', 'user'])->firstOrFail();
        $this->assertSame('sarah.amelia', $detail->user->username);
        $this->assertSame(1, $detail->sesiLive->urutan_sesi);
        $this->assertSame('PRD-001', $detail->produk->kode_produk);

        $riwayat = RiwayatStok::with(['produk', 'user'])->firstOrFail();
        $this->assertSame('admin', $riwayat->user->username);
        $this->assertSame('PRD-001', $riwayat->produk->kode_produk);

        $this->assertSame('Asia/Makassar', config('app.timezone'));
    }

    public function test_absensi_enforces_unique_user_per_date(): void
    {
        $user = User::factory()->create();

        Absensi::create([
            'id_user' => $user->id_user,
            'tanggal' => '2026-04-20',
            'jam_masuk' => '08:30:00',
            'status_kehadiran' => 'hadir',
        ]);

        $this->expectException(QueryException::class);

        Absensi::create([
            'id_user' => $user->id_user,
            'tanggal' => '2026-04-20',
            'jam_masuk' => '09:00:00',
            'status_kehadiran' => 'terlambat',
        ]);
    }
}

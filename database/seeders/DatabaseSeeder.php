<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\RiwayatStok;
use App\Models\SesiLive;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Admin SIAP',
                'email' => 'admin@siap.test',
                'password' => 'password123',
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        User::firstOrCreate(
            ['username' => 'owner'],
            [
                'nama' => 'Pemilik Usaha',
                'email' => 'owner@siap.test',
                'password' => 'password',
                'role' => 'pemilik_usaha',
                'status' => 'aktif',
            ]
        );

        $sarah = User::firstOrCreate(
            ['username' => 'sarah.amelia'],
            [
                'nama' => 'Sarah Amelia',
                'email' => 'sarah@siap.test',
                'password' => 'password',
                'role' => 'karyawan',
                'status' => 'aktif',
            ]
        );

        $made = User::firstOrCreate(
            ['username' => 'made.wijaya'],
            [
                'nama' => 'Made Wijaya',
                'email' => 'made@siap.test',
                'password' => 'password',
                'role' => 'karyawan',
                'status' => 'aktif',
            ]
        );

        $kadek = User::firstOrCreate(
            ['username' => 'kadek.sari'],
            [
                'nama' => 'Ni Kadek Sari',
                'email' => 'kadek@siap.test',
                'password' => 'password',
                'role' => 'karyawan',
                'status' => 'aktif',
            ]
        );

        User::firstOrCreate(
            ['username' => 'gede.putra'],
            [
                'nama' => 'I Gede Putra',
                'email' => 'gede@siap.test',
                'password' => 'password',
                'role' => 'karyawan',
                'status' => 'nonaktif',
            ]
        );

        $produkData = [
            ['kode_produk' => 'PRD-001', 'nama_produk' => 'Serum Booster', 'harga' => 50000, 'stok' => 1998],
            ['kode_produk' => 'PRD-002', 'nama_produk' => 'Toner Glow', 'harga' => 45000, 'stok' => 1500],
            ['kode_produk' => 'PRD-003', 'nama_produk' => 'Moisturizer', 'harga' => 40000, 'stok' => 1200],
            ['kode_produk' => 'PRD-004', 'nama_produk' => 'Sunscreen SPF 50', 'harga' => 65000, 'stok' => 5],
            ['kode_produk' => 'PRD-005', 'nama_produk' => 'Cleansing Balm', 'harga' => 55000, 'stok' => 8],
            ['kode_produk' => 'PRD-006', 'nama_produk' => 'Face Mask', 'harga' => 25000, 'stok' => 10],
        ];

        $produk = [];
        foreach ($produkData as $item) {
            $produk[$item['kode_produk']] = Produk::firstOrCreate(
                ['kode_produk' => $item['kode_produk']],
                [
                    'nama_produk' => $item['nama_produk'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'status' => 'aktif',
                ]
            );
        }

        $sesi1 = SesiLive::firstOrCreate(
            ['tanggal' => $today, 'urutan_sesi' => 1],
            [
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '12:00:00',
                'status' => 'aktif',
                'total_penjualan' => 240000,
            ]
        );

        SesiLive::firstOrCreate(
            ['tanggal' => $today, 'urutan_sesi' => 2],
            [
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '15:00:00',
                'status' => 'aktif',
                'total_penjualan' => 0,
            ]
        );

        SesiLive::firstOrCreate(
            ['tanggal' => $today, 'urutan_sesi' => 3],
            [
                'jam_mulai' => '16:00:00',
                'jam_selesai' => '18:00:00',
                'status' => 'aktif',
                'total_penjualan' => 0,
            ]
        );

        Absensi::firstOrCreate(
            ['id_user' => $sarah->id_user, 'tanggal' => $today],
            ['jam_masuk' => '08:45:00', 'jam_pulang' => null, 'status_kehadiran' => 'hadir']
        );

        Absensi::firstOrCreate(
            ['id_user' => $made->id_user, 'tanggal' => $today],
            ['jam_masuk' => '09:15:00', 'jam_pulang' => null, 'status_kehadiran' => 'terlambat']
        );

        Absensi::firstOrCreate(
            ['id_user' => $sarah->id_user, 'tanggal' => $yesterday],
            ['jam_masuk' => '08:30:00', 'jam_pulang' => '17:05:00', 'status_kehadiran' => 'hadir']
        );

        Absensi::firstOrCreate(
            ['id_user' => $kadek->id_user, 'tanggal' => $yesterday],
            ['jam_masuk' => '08:50:00', 'jam_pulang' => '17:00:00', 'status_kehadiran' => 'hadir']
        );

        if (DetailPenjualan::count() === 0) {
            DetailPenjualan::create([
                'id_sesi' => $sesi1->id_sesi,
                'id_produk' => $produk['PRD-001']->id_produk,
                'id_user' => $sarah->id_user,
                'jumlah_terjual' => 3,
                'nominal_total' => 150000,
            ]);

            DetailPenjualan::create([
                'id_sesi' => $sesi1->id_sesi,
                'id_produk' => $produk['PRD-002']->id_produk,
                'id_user' => $sarah->id_user,
                'jumlah_terjual' => 2,
                'nominal_total' => 90000,
            ]);
        }

        if (RiwayatStok::count() === 0) {
            RiwayatStok::create([
                'id_produk' => $produk['PRD-001']->id_produk,
                'id_user' => $admin->id_user,
                'tanggal' => $today,
                'jenis_mutasi' => 'masuk',
                'jumlah' => 50,
                'alasan_keterangan' => 'Restok dari supplier utama',
            ]);

            RiwayatStok::create([
                'id_produk' => $produk['PRD-002']->id_produk,
                'id_user' => $admin->id_user,
                'tanggal' => $today,
                'jenis_mutasi' => 'tambah',
                'jumlah' => 10,
                'alasan_keterangan' => 'Selisih stock opname fisik',
            ]);

            RiwayatStok::create([
                'id_produk' => $produk['PRD-004']->id_produk,
                'id_user' => $admin->id_user,
                'tanggal' => $today,
                'jenis_mutasi' => 'kurang',
                'jumlah' => 2,
                'alasan_keterangan' => 'Kemasan rusak saat pengiriman',
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\RiwayatStok;
use App\Models\SesiLive;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function karyawan(Request $request): View
    {
        $user = $request->user();
        $hariIni = now()->toDateString();
        $namaDepan = explode(' ', trim($user->nama))[0];

        $absensiHariIni = Absensi::where('id_user', $user->id_user)
            ->where('tanggal', $hariIni)
            ->first();

        $sesiAktif = SesiLive::where('tanggal', $hariIni)
            ->where('status', 'aktif')
            ->orderBy('urutan_sesi')
            ->first();

        $penjualanHariIni = DetailPenjualan::where('id_user', $user->id_user)
            ->whereHas('sesiLive', fn ($query) => $query->where('tanggal', $hariIni))
            ->selectRaw('COALESCE(SUM(jumlah_terjual), 0) as totalProduk, COALESCE(SUM(nominal_total), 0) as totalNominal')
            ->first();

        return view('karyawan.beranda', [
            'namaDepan' => $namaDepan,
            'absensiHariIni' => $absensiHariIni,
            'sesiAktif' => $sesiAktif,
            'totalProdukTerjual' => (int) ($penjualanHariIni->totalProduk ?? 0),
            'totalNominalPenjualan' => (float) ($penjualanHariIni->totalNominal ?? 0),
        ]);
    }

    public function admin(): View
    {
        $hariIni = now()->toDateString();
        [$karyawanHadirHariIni, $totalKaryawanAktif, $persenKehadiran] = $this->ringkasanKehadiranHariIni($hariIni);

        $ringkasanProduk = Produk::where('status', 'aktif')
            ->selectRaw('COUNT(*) as jumlahProduk, COALESCE(SUM(stok), 0) as stokTersedia')
            ->first();

        $totalPenjualanHariIni = (float) DetailPenjualan::whereHas(
            'sesiLive',
            fn ($query) => $query->where('tanggal', $hariIni)
        )->sum('nominal_total');

        $aktivitasPenjualan = DetailPenjualan::with('produk')
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(fn (DetailPenjualan $item) => [
                'jenis' => 'penjualan',
                'judul' => 'Penjualan '.($item->produk?->nama_produk ?? 'Produk'),
                'keterangan' => $item->jumlah_terjual.' unit terjual',
                'jam' => $item->created_at?->format('H.i') ?? '-',
                'waktu' => $item->created_at?->timestamp ?? 0,
            ]);

        $aktivitasStok = RiwayatStok::with('produk')
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(function (RiwayatStok $item) {
                $judul = match ($item->jenis_mutasi) {
                    'masuk' => 'Barang Masuk',
                    'tambah' => 'Penyesuaian Stok',
                    'kurang' => 'Pengurangan Stok',
                    default => 'Mutasi Stok',
                };
                $tanda = $item->jenis_mutasi === 'kurang' ? '-' : '+';

                return [
                    'jenis' => $item->jenis_mutasi,
                    'judul' => $judul,
                    'keterangan' => ($item->produk?->nama_produk ?? 'Produk').' '.$tanda.$item->jumlah.' unit',
                    'jam' => $item->created_at?->format('H.i') ?? '-',
                    'waktu' => $item->created_at?->timestamp ?? 0,
                ];
            });

        $aktivitasTerbaru = $aktivitasPenjualan
            ->concat($aktivitasStok)
            ->sortByDesc('waktu')
            ->take(5)
            ->values();

        return view('admin.beranda', [
            'karyawanHadirHariIni' => $karyawanHadirHariIni,
            'totalKaryawanAktif' => $totalKaryawanAktif,
            'persenKehadiran' => $persenKehadiran,
            'jumlahProduk' => (int) ($ringkasanProduk->jumlahProduk ?? 0),
            'stokTersedia' => (int) ($ringkasanProduk->stokTersedia ?? 0),
            'totalPenjualanHariIni' => $totalPenjualanHariIni,
            'aktivitasTerbaru' => $aktivitasTerbaru,
        ]);
    }

    public function pemilik(): View
    {
        $hariIni = now()->toDateString();
        $awalBulan = now()->startOfMonth()->toDateString();
        $akhirBulan = now()->endOfMonth()->toDateString();
        $labelBulan = now()->locale('id')->translatedFormat('F Y');

        [$karyawanHadirHariIni, $totalKaryawanAktif, $persenKehadiran] = $this->ringkasanKehadiranHariIni($hariIni);

        $totalPenjualanBulanIni = (float) DetailPenjualan::whereHas(
            'sesiLive',
            fn ($query) => $query->whereBetween('tanggal', [$awalBulan, $akhirBulan])
        )->sum('nominal_total');

        $totalStok = (int) Produk::where('status', 'aktif')->sum('stok');

        $produkStokMenipis = Produk::where('status', 'aktif')
            ->where('stok', '<=', 10)
            ->orderBy('stok')
            ->orderBy('nama_produk')
            ->get();

        return view('pemilik.beranda', [
            'karyawanHadirHariIni' => $karyawanHadirHariIni,
            'totalKaryawanAktif' => $totalKaryawanAktif,
            'persenKehadiran' => $persenKehadiran,
            'totalPenjualanBulanIni' => $totalPenjualanBulanIni,
            'labelBulan' => $labelBulan,
            'totalStok' => $totalStok,
            'jumlahStokMenipis' => $produkStokMenipis->count(),
            'produkStokMenipis' => $produkStokMenipis,
        ]);
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private function ringkasanKehadiranHariIni(string $hariIni): array
    {
        $totalKaryawanAktif = User::where('role', 'karyawan')
            ->where('status', 'aktif')
            ->count();

        $karyawanHadirHariIni = Absensi::where('tanggal', $hariIni)
            ->whereHas('user', fn ($query) => $query->where('role', 'karyawan')->where('status', 'aktif'))
            ->count();

        $persenKehadiran = $totalKaryawanAktif > 0
            ? (int) round(($karyawanHadirHariIni / $totalKaryawanAktif) * 100)
            : 0;

        return [$karyawanHadirHariIni, $totalKaryawanAktif, $persenKehadiran];
    }
}

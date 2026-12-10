<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\RiwayatStok;
use App\Models\SesiLive;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function getLaporan(Request $request): View
    {
        $tabInput = (string) $request->query('tab', 'penjualan');
        $tabAktif = in_array($tabInput, ['penjualan', 'absensi', 'stok'], true) ? $tabInput : 'penjualan';

        [$periodeAktif, $awalPeriode, $akhirPeriode, $daftarPeriode] = $this->resolvePeriode($request);

        $bisaEkspor = $request->user()->role === 'admin';
        $routeLaporan = $bisaEkspor ? 'admin.laporan' : 'pemilik.laporan';
        $tampilSemua = $request->boolean('semua');

        $data = match ($tabAktif) {
            'absensi' => $this->dataAbsensi($awalPeriode, $akhirPeriode),
            'stok' => $this->dataStok($awalPeriode, $akhirPeriode),
            default => $this->dataPenjualan($awalPeriode, $akhirPeriode),
        };

        return view('laporan.index', [
            'tabAktif' => $tabAktif,
            'periodeAktif' => $periodeAktif,
            'daftarPeriode' => $daftarPeriode,
            'bisaEkspor' => $bisaEkspor,
            'routeLaporan' => $routeLaporan,
            'tampilSemua' => $tampilSemua,
            'data' => $data,
        ]);
    }

    public function exportLaporan(Request $request): StreamedResponse
    {
        $tabInput = (string) $request->query('tab', 'penjualan');
        $tabAktif = in_array($tabInput, ['penjualan', 'absensi', 'stok'], true) ? $tabInput : 'penjualan';

        [, $awalPeriode, $akhirPeriode] = $this->resolvePeriode($request);

        $tanggalUnduh = now()->format('Ymd');
        $namaFile = match ($tabAktif) {
            'absensi' => "laporanAbsensi{$tanggalUnduh}.csv",
            'stok' => "laporanStok{$tanggalUnduh}.csv",
            default => "laporanPenjualan{$tanggalUnduh}.csv",
        };

        $data = match ($tabAktif) {
            'absensi' => $this->dataAbsensi($awalPeriode, $akhirPeriode),
            'stok' => $this->dataStok($awalPeriode, $akhirPeriode),
            default => $this->dataPenjualan($awalPeriode, $akhirPeriode),
        };

        return response()->streamDownload(function () use ($tabAktif, $data): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                return;
            }

            // UTF-8 BOM agar karakter Indonesia & kolom tampil rapi di Microsoft Excel
            fwrite($output, "\xEF\xBB\xBF");

            if ($tabAktif === 'penjualan') {
                fputcsv($output, ['Tanggal', 'Sesi Live', 'Jam WITA', 'Produk Terjual', 'Total Penjualan (Rp)'], ',');
                foreach ($data['rincianSesi'] as $row) {
                    fputcsv($output, [
                        $row['tanggal'],
                        'Sesi '.$row['urutanSesi'],
                        $row['jamWita'],
                        $row['produkTerjual'],
                        (int) round($row['total']),
                    ], ',');
                }
                fputcsv($output, [
                    'Total',
                    '',
                    '',
                    $data['totalTerjual'],
                    (int) round($data['totalPenjualan']),
                ], ',');
            } elseif ($tabAktif === 'absensi') {
                fputcsv($output, ['Nama Karyawan', 'Tanggal', 'Jam Masuk (WITA)', 'Jam Pulang (WITA)', 'Status Kehadiran'], ',');
                foreach ($data['rincianAbsensi'] as $row) {
                    fputcsv($output, [
                        $row->user?->nama ?? '-',
                        $row->tanggal,
                        substr($row->jam_masuk, 0, 5),
                        $row->jam_pulang ? substr($row->jam_pulang, 0, 5) : '-',
                        ucfirst($row->status_kehadiran),
                    ], ',');
                }
            } else {
                fputcsv($output, ['Kode Produk', 'Nama Produk', 'Stok Awal', 'Masuk', 'Terjual', 'Stok Akhir', 'Status Stok'], ',');
                foreach ($data['rincianStok'] as $row) {
                    fputcsv($output, [
                        $row['kodeProduk'],
                        $row['namaProduk'],
                        $row['stokAwal'],
                        $row['masuk'],
                        $row['terjual'],
                        $row['stokAkhir'],
                        $row['stokAkhir'] <= 10 ? 'Stok Menipis' : 'Aman',
                    ], ',');
                }
            }

            fclose($output);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{0: string, 1: string, 2: string, 3: array<string, string>}
     */
    private function resolvePeriode(Request $request): array
    {
        $periodeInput = (string) $request->query('periode', now()->format('Y-m'));
        $periodeAktif = preg_match('/^\d{4}-\d{2}$/', $periodeInput) ? $periodeInput : now()->format('Y-m');

        $bulanObjek = Carbon::createFromFormat('Y-m', $periodeAktif)->startOfMonth();
        $awalPeriode = $bulanObjek->toDateString();
        $akhirPeriode = $bulanObjek->copy()->endOfMonth()->toDateString();

        $daftarPeriode = [];
        for ($i = 0; $i < 12; $i++) {
            $bulan = now()->startOfMonth()->subMonths($i);
            $daftarPeriode[$bulan->format('Y-m')] = $this->formatLabelPeriode($bulan);
        }

        if (! isset($daftarPeriode[$periodeAktif])) {
            $daftarPeriode[$periodeAktif] = $this->formatLabelPeriode($bulanObjek);
        }

        return [$periodeAktif, $awalPeriode, $akhirPeriode, $daftarPeriode];
    }

    private function formatLabelPeriode(Carbon $bulan): string
    {
        $akhirHari = $bulan->copy()->endOfMonth()->day;

        return '1–'.$akhirHari.' '.$bulan->locale('id')->translatedFormat('F Y');
    }

    /**
     * @return array<string, mixed>
     */
    private function dataPenjualan(string $awalPeriode, string $akhirPeriode): array
    {
        $daftarSesi = SesiLive::with('detailPenjualan')
            ->whereBetween('tanggal', [$awalPeriode, $akhirPeriode])
            ->orderBy('tanggal')
            ->orderBy('urutan_sesi')
            ->get();

        $rincianSesi = $daftarSesi->map(fn (SesiLive $sesi) => [
            'tanggal' => $sesi->tanggal,
            'tanggalSingkat' => Carbon::parse($sesi->tanggal)->format('d/m'),
            'urutanSesi' => $sesi->urutan_sesi,
            'jamWita' => str_replace(':', '.', substr($sesi->jam_mulai, 0, 5)).' - '.str_replace(':', '.', substr($sesi->jam_selesai, 0, 5)),
            'produkTerjual' => (int) $sesi->detailPenjualan->sum('jumlah_terjual'),
            'total' => (float) $sesi->detailPenjualan->sum('nominal_total'),
        ])->values();

        $semuaDetail = $daftarSesi->flatMap->detailPenjualan;
        $totalTransaksi = $semuaDetail
            ->groupBy(fn (DetailPenjualan $detail) => $detail->id_sesi.'-'.$detail->id_user)
            ->count();

        return [
            'totalPenjualan' => (float) $semuaDetail->sum('nominal_total'),
            'totalTerjual' => (int) $semuaDetail->sum('jumlah_terjual'),
            'jumlahSesiLive' => $daftarSesi->count(),
            'totalTransaksi' => $totalTransaksi,
            'rincianSesi' => $rincianSesi,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function dataAbsensi(string $awalPeriode, string $akhirPeriode): array
    {
        $jumlahKaryawan = User::where('role', 'karyawan')
            ->where('status', 'aktif')
            ->count();

        $rincianAbsensi = Absensi::with('user')
            ->whereBetween('tanggal', [$awalPeriode, $akhirPeriode])
            ->orderByDesc('tanggal')
            ->orderBy('jam_masuk')
            ->get();

        $totalHadir = $rincianAbsensi->count();
        $totalTerlambat = $rincianAbsensi->where('status_kehadiran', 'terlambat')->count();
        $jumlahHariAktif = $rincianAbsensi->pluck('tanggal')->unique()->count();
        $tidakHadir = max(0, ($jumlahHariAktif * $jumlahKaryawan) - $totalHadir);

        return [
            'jumlahKaryawan' => $jumlahKaryawan,
            'totalHadir' => $totalHadir,
            'tidakHadir' => $tidakHadir,
            'totalTerlambat' => $totalTerlambat,
            'rincianAbsensi' => $rincianAbsensi,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function dataStok(string $awalPeriode, string $akhirPeriode): array
    {
        $daftarProduk = Produk::where('status', 'aktif')
            ->orderBy('nama_produk')
            ->get();

        $mutasiPeriode = RiwayatStok::whereBetween('tanggal', [$awalPeriode, $akhirPeriode])
            ->get()
            ->groupBy('id_produk');

        $penjualanPeriode = DetailPenjualan::whereHas(
            'sesiLive',
            fn ($query) => $query->whereBetween('tanggal', [$awalPeriode, $akhirPeriode])
        )
            ->get()
            ->groupBy('id_produk');

        $rincianStok = $daftarProduk->map(function (Produk $produk) use ($mutasiPeriode, $penjualanPeriode) {
            $mutasiProduk = $mutasiPeriode->get($produk->id_produk, collect());
            $masuk = (int) $mutasiProduk->whereIn('jenis_mutasi', ['masuk', 'tambah'])->sum('jumlah');
            $keluarPenyesuaian = (int) $mutasiProduk->where('jenis_mutasi', 'kurang')->sum('jumlah');
            $terjual = (int) $penjualanPeriode->get($produk->id_produk, collect())->sum('jumlah_terjual');
            $stokAkhir = (int) $produk->stok;
            $stokAwal = max(0, $stokAkhir - $masuk + $terjual + $keluarPenyesuaian);

            return [
                'kodeProduk' => $produk->kode_produk,
                'namaProduk' => $produk->nama_produk,
                'stokAwal' => $stokAwal,
                'masuk' => $masuk,
                'terjual' => $terjual,
                'stokAkhir' => $stokAkhir,
            ];
        })->values();

        $produkStokMenipis = $daftarProduk
            ->where('stok', '<=', 10)
            ->sortBy('stok')
            ->values();

        return [
            'jumlahProduk' => $daftarProduk->count(),
            'totalStokAkhir' => (int) $daftarProduk->sum('stok'),
            'totalBarangMasuk' => (int) $rincianStok->sum('masuk'),
            'jumlahStokMenipis' => $produkStokMenipis->count(),
            'rincianStok' => $rincianStok,
            'produkStokMenipis' => $produkStokMenipis,
        ];
    }
}

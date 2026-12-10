<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\SesiLive;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenjualanController extends Controller
{
    public function createPenjualan(Request $request): View
    {
        $hariIni = now()->toDateString();

        $sesiAktifHariIni = SesiLive::where('tanggal', $hariIni)
            ->where('status', 'aktif')
            ->orderBy('urutan_sesi')
            ->get();

        $sesiTerpilih = null;
        if ($request->filled('sesi')) {
            $sesiTerpilih = SesiLive::where('id_sesi', $request->integer('sesi'))
                ->where('status', 'aktif')
                ->first();
        }
        $sesiTerpilih ??= $sesiAktifHariIni->first();

        $daftarProduk = Produk::where('status', 'aktif')
            ->where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        $produkData = $daftarProduk->map(fn (Produk $produk) => [
            'idProduk' => $produk->id_produk,
            'namaProduk' => $produk->nama_produk,
            'harga' => (float) $produk->harga,
            'stok' => (int) $produk->stok,
            'gambar' => $produk->gambar ? asset('storage/'.$produk->gambar) : null,
        ])->values();

        return view('karyawan.penjualan.create', [
            'sesiTerpilih' => $sesiTerpilih,
            'daftarProduk' => $daftarProduk,
            'produkData' => $produkData,
        ]);
    }

    public function storePenjualan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'idSesi' => ['required', 'integer', 'exists:sesi_live,id_sesi'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.idProduk' => ['required', 'integer', 'distinct', 'exists:produk,id_produk'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'idSesi.required' => 'Pilih sesi live aktif terlebih dahulu.',
            'items.required' => 'Tambahkan minimal satu produk terjual.',
            'items.min' => 'Tambahkan minimal satu produk terjual.',
            'items.*.idProduk.distinct' => 'Produk tidak boleh dipilih ganda.',
            'items.*.jumlah.min' => 'Jumlah terjual minimal 1 unit.',
        ]);

        $userId = $request->user()->id_user;

        $ringkasan = DB::transaction(function () use ($validated, $userId): array {
            $sesi = SesiLive::where('id_sesi', $validated['idSesi'])
                ->lockForUpdate()
                ->first();

            if (! $sesi || $sesi->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'idSesi' => 'Sesi live tidak aktif atau sudah selesai.',
                ]);
            }

            $items = collect($validated['items'])->sortBy('idProduk')->values();
            $totalProduk = 0;
            $totalNominal = 0.0;

            foreach ($items as $item) {
                $produk = Produk::where('id_produk', $item['idProduk'])
                    ->lockForUpdate()
                    ->first();

                if (! $produk || $produk->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'items' => 'Produk yang dipilih tidak aktif.',
                    ]);
                }

                $jumlah = (int) $item['jumlah'];

                if ($produk->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok} unit).",
                    ]);
                }

                $nominal = (float) $produk->harga * $jumlah;

                DetailPenjualan::create([
                    'id_sesi' => $sesi->id_sesi,
                    'id_produk' => $produk->id_produk,
                    'id_user' => $userId,
                    'jumlah_terjual' => $jumlah,
                    'nominal_total' => $nominal,
                ]);

                $produk->decrement('stok', $jumlah);

                $totalProduk += $jumlah;
                $totalNominal += $nominal;
            }

            $sesi->increment('total_penjualan', $totalNominal);

            return [
                'urutanSesi' => $sesi->urutan_sesi,
                'jamMulai' => $sesi->jam_mulai,
                'jamSelesai' => $sesi->jam_selesai,
                'totalProduk' => $totalProduk,
                'totalNominal' => $totalNominal,
            ];
        });

        return redirect()->route('karyawan.penjualanBerhasil')
            ->with('ringkasanPenjualan', $ringkasan);
    }

    public function berhasil(): View|RedirectResponse
    {
        $ringkasan = session('ringkasanPenjualan');

        if (! $ringkasan) {
            return redirect()->route('karyawan.penjualanRiwayat');
        }

        return view('karyawan.penjualan.berhasil', [
            'ringkasan' => $ringkasan,
        ]);
    }

    public function riwayatPenjualan(Request $request): View
    {
        $user = $request->user();
        $periodeInput = (string) $request->query('periode', now()->format('Y-m'));
        $periodeAktif = preg_match('/^\d{4}-\d{2}$/', $periodeInput) ? $periodeInput : now()->format('Y-m');

        $bulanObjek = Carbon::createFromFormat('Y-m', $periodeAktif)->startOfMonth();
        $awalPeriode = $bulanObjek->toDateString();
        $akhirPeriode = $bulanObjek->copy()->endOfMonth()->toDateString();

        $daftarDetail = DetailPenjualan::with('sesiLive')
            ->where('id_user', $user->id_user)
            ->whereHas('sesiLive', fn ($query) => $query->whereBetween('tanggal', [$awalPeriode, $akhirPeriode]))
            ->orderByDesc('created_at')
            ->get();

        $riwayatTransaksi = $daftarDetail
            ->groupBy('id_sesi')
            ->map(function ($group) {
                $sesi = $group->first()->sesiLive;
                $waktuTerakhir = $group->max('created_at');

                return [
                    'idSesi' => $sesi->id_sesi,
                    'urutanSesi' => $sesi->urutan_sesi,
                    'tanggalRaw' => $sesi->tanggal,
                    'tanggalLabel' => Carbon::parse($sesi->tanggal)->locale('id')->translatedFormat('d F Y'),
                    'jamLabel' => ($waktuTerakhir ? $waktuTerakhir->format('H.i') : substr($sesi->jam_mulai, 0, 5)).' WITA',
                    'totalProduk' => (int) $group->sum('jumlah_terjual'),
                    'totalNominal' => (float) $group->sum('nominal_total'),
                    'sortTimestamp' => $waktuTerakhir?->timestamp ?? 0,
                ];
            })
            ->sortByDesc(fn (array $item) => $item['tanggalRaw'].'-'.str_pad((string) $item['sortTimestamp'], 12, '0', STR_PAD_LEFT))
            ->values();

        $daftarPeriode = [];
        for ($i = 0; $i < 12; $i++) {
            $bulan = now()->startOfMonth()->subMonths($i);
            $daftarPeriode[$bulan->format('Y-m')] = $bulan->locale('id')->translatedFormat('F Y');
        }
        if (! isset($daftarPeriode[$periodeAktif])) {
            $daftarPeriode[$periodeAktif] = $bulanObjek->locale('id')->translatedFormat('F Y');
        }

        return view('karyawan.penjualan.riwayat', [
            'periodeAktif' => $periodeAktif,
            'daftarPeriode' => $daftarPeriode,
            'riwayatTransaksi' => $riwayatTransaksi,
        ]);
    }

    public function detailPenjualan(Request $request, SesiLive $sesi): View
    {
        $user = $request->user();

        $daftarDetail = DetailPenjualan::with('produk')
            ->where('id_user', $user->id_user)
            ->where('id_sesi', $sesi->id_sesi)
            ->orderBy('id_detail')
            ->get();

        if ($daftarDetail->isEmpty()) {
            abort(404);
        }

        $waktuTerakhir = $daftarDetail->max('created_at');

        return view('karyawan.penjualan.detail', [
            'sesi' => $sesi,
            'pencatat' => $user,
            'tanggalLabel' => Carbon::parse($sesi->tanggal)->locale('id')->translatedFormat('d F Y'),
            'waktuLabel' => ($waktuTerakhir ? $waktuTerakhir->format('H.i') : substr($sesi->jam_mulai, 0, 5)).' WITA',
            'daftarDetail' => $daftarDetail,
            'totalProduk' => (int) $daftarDetail->sum('jumlah_terjual'),
            'totalNominal' => (float) $daftarDetail->sum('nominal_total'),
        ]);
    }

    public function indexAdmin(Request $request): View
    {
        $periodeInput = (string) $request->query('periode', now()->format('Y-m'));
        $periodeAktif = preg_match('/^\d{4}-\d{2}$/', $periodeInput) ? $periodeInput : now()->format('Y-m');
        $karyawanDipilih = $request->filled('karyawan') ? $request->integer('karyawan') : null;

        $bulanObjek = Carbon::createFromFormat('Y-m', $periodeAktif)->startOfMonth();
        $awalPeriode = $bulanObjek->toDateString();
        $akhirPeriode = $bulanObjek->copy()->endOfMonth()->toDateString();

        $daftarDetail = DetailPenjualan::with(['sesiLive', 'user'])
            ->whereHas('sesiLive', fn ($query) => $query->whereBetween('tanggal', [$awalPeriode, $akhirPeriode]))
            ->when($karyawanDipilih, fn ($query) => $query->where('id_user', $karyawanDipilih))
            ->orderByDesc('created_at')
            ->get();

        $daftarTransaksi = $daftarDetail
            ->groupBy(fn (DetailPenjualan $item) => $item->id_sesi.'-'.$item->id_user)
            ->map(function ($group) {
                $pertama = $group->first();
                $sesi = $pertama->sesiLive;
                $user = $pertama->user;
                $waktuTerakhir = $group->max('created_at');

                return [
                    'idSesi' => $sesi->id_sesi,
                    'idUser' => $user->id_user,
                    'namaKaryawan' => $user->nama,
                    'urutanSesi' => $sesi->urutan_sesi,
                    'tanggalRaw' => $sesi->tanggal,
                    'tanggalSingkat' => Carbon::parse($sesi->tanggal)->format('d/m'),
                    'totalItem' => (int) $group->sum('jumlah_terjual'),
                    'totalNominal' => (float) $group->sum('nominal_total'),
                    'sortTimestamp' => $waktuTerakhir?->timestamp ?? 0,
                ];
            })
            ->sortByDesc(fn (array $item) => $item['tanggalRaw'].'-'.str_pad((string) $item['sortTimestamp'], 12, '0', STR_PAD_LEFT))
            ->values();

        $daftarKaryawan = User::where('role', 'karyawan')
            ->orderBy('nama')
            ->get();

        $daftarPeriode = [];
        for ($i = 0; $i < 12; $i++) {
            $bulan = now()->startOfMonth()->subMonths($i);
            $awal = $bulan->copy()->startOfMonth()->format('d');
            $akhir = $bulan->copy()->endOfMonth()->format('d');
            $daftarPeriode[$bulan->format('Y-m')] = $awal.'-'.$akhir.' '.$bulan->locale('id')->translatedFormat('M Y');
        }
        if (! isset($daftarPeriode[$periodeAktif])) {
            $daftarPeriode[$periodeAktif] = $bulanObjek->copy()->startOfMonth()->format('d')
                .'-'.$bulanObjek->copy()->endOfMonth()->format('d')
                .' '.$bulanObjek->locale('id')->translatedFormat('M Y');
        }

        return view('admin.penjualan.index', [
            'periodeAktif' => $periodeAktif,
            'karyawanDipilih' => $karyawanDipilih,
            'daftarKaryawan' => $daftarKaryawan,
            'daftarPeriode' => $daftarPeriode,
            'daftarTransaksi' => $daftarTransaksi,
        ]);
    }

    public function detailAdmin(SesiLive $sesi, User $user): View
    {
        $daftarDetail = DetailPenjualan::with('produk')
            ->where('id_sesi', $sesi->id_sesi)
            ->where('id_user', $user->id_user)
            ->orderBy('id_detail')
            ->get();

        if ($daftarDetail->isEmpty()) {
            abort(404);
        }

        $waktuTerakhir = $daftarDetail->max('created_at');

        return view('admin.penjualan.detail', [
            'sesi' => $sesi,
            'pencatat' => $user,
            'tanggalLabel' => Carbon::parse($sesi->tanggal)->locale('id')->translatedFormat('d F Y'),
            'waktuLabel' => ($waktuTerakhir ? $waktuTerakhir->format('H.i') : substr($sesi->jam_mulai, 0, 5)).' WITA',
            'daftarDetail' => $daftarDetail,
            'totalProduk' => (int) $daftarDetail->sum('jumlah_terjual'),
            'totalNominal' => (float) $daftarDetail->sum('nominal_total'),
        ]);
    }
}

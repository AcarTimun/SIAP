<?php

namespace App\Http\Controllers;

use App\Models\SesiLive;
use Illuminate\View\View;

class SesiLiveController extends Controller
{
    public function indexKaryawan(): View
    {
        $hariIni = now()->toDateString();

        $daftarSesi = SesiLive::where('tanggal', $hariIni)
            ->where('status', 'aktif')
            ->orderBy('urutan_sesi')
            ->get();

        return view('karyawan.sesiLive', [
            'daftarSesi' => $daftarSesi,
        ]);
    }
}

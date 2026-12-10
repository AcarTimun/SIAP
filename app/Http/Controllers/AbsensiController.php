<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function indexAbsensi(Request $request): View
    {
        $user = $request->user();
        $sekarang = now();
        $hariIni = $sekarang->toDateString();
        $tampilSemua = $request->boolean('semua');

        $absensiHariIni = Absensi::where('id_user', $user->id_user)
            ->where('tanggal', $hariIni)
            ->first();

        $totalRekam = Absensi::where('id_user', $user->id_user)->count();

        $daftarAbsensi = Absensi::where('id_user', $user->id_user)
            ->orderByDesc('tanggal')
            ->orderByDesc('id_absensi')
            ->when(! $tampilSemua, fn ($query) => $query->limit(5))
            ->get();

        $riwayatEvent = [];
        foreach ($daftarAbsensi as $item) {
            $tanggalLabel = Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y');

            if ($item->jam_pulang) {
                $riwayatEvent[] = [
                    'jenis' => 'pulang',
                    'judul' => 'Absen Pulang',
                    'tanggalLabel' => $tanggalLabel,
                    'jamLabel' => substr($item->jam_pulang, 0, 5).' WITA',
                    'badge' => 'Pulang',
                ];
            }

            $riwayatEvent[] = [
                'jenis' => 'masuk',
                'judul' => 'Absen Masuk',
                'tanggalLabel' => $tanggalLabel,
                'jamLabel' => substr($item->jam_masuk, 0, 5).' WITA',
                'badge' => $item->status_kehadiran === 'terlambat' ? 'Terlambat' : 'Masuk',
                'terlambat' => $item->status_kehadiran === 'terlambat',
            ];
        }

        if (! $tampilSemua) {
            $riwayatEvent = array_slice($riwayatEvent, 0, 5);
        }

        return view('karyawan.absensi', [
            'tanggalHariIniLabel' => $sekarang->locale('id')->translatedFormat('l, d F Y'),
            'jamAwalWita' => $sekarang->format('H:i:s'),
            'absensiHariIni' => $absensiHariIni,
            'riwayatEvent' => $riwayatEvent,
            'tampilSemua' => $tampilSemua,
            'adaRiwayatLain' => ! $tampilSemua && $totalRekam > 2,
        ]);
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $user = $request->user();
        $sekarang = now();
        $hariIni = $sekarang->toDateString();

        $sudahAbsen = Absensi::where('id_user', $user->id_user)
            ->where('tanggal', $hariIni)
            ->exists();

        if ($sudahAbsen) {
            return redirect()->route('karyawan.absensi')
                ->with('error', 'Anda sudah melakukan absen masuk hari ini.');
        }

        $jamMasuk = $sekarang->format('H:i:s');
        $statusKehadiran = $jamMasuk > '09:00:00' ? 'terlambat' : 'hadir';

        try {
            Absensi::create([
                'id_user' => $user->id_user,
                'tanggal' => $hariIni,
                'jam_masuk' => $jamMasuk,
                'status_kehadiran' => $statusKehadiran,
            ]);
        } catch (QueryException) {
            return redirect()->route('karyawan.absensi')
                ->with('error', 'Anda sudah melakukan absen masuk hari ini.');
        }

        return redirect()->route('karyawan.absensi')
            ->with('sukses', 'Absen masuk berhasil dicatat pukul '.$sekarang->format('H:i').' WITA ('.ucfirst($statusKehadiran).').');
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $user = $request->user();
        $sekarang = now();
        $hariIni = $sekarang->toDateString();

        $absensi = Absensi::where('id_user', $user->id_user)
            ->where('tanggal', $hariIni)
            ->first();

        if (! $absensi) {
            return redirect()->route('karyawan.absensi')
                ->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }

        if ($absensi->jam_pulang !== null) {
            return redirect()->route('karyawan.absensi')
                ->with('error', 'Anda sudah melakukan absen pulang hari ini.');
        }

        $absensi->update([
            'jam_pulang' => $sekarang->format('H:i:s'),
        ]);

        return redirect()->route('karyawan.absensi')
            ->with('sukses', 'Absen pulang berhasil dicatat pukul '.$sekarang->format('H:i').' WITA.');
    }
}

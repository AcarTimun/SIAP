<?php

namespace App\Http\Controllers;

use App\Models\SesiLive;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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

    public function indexSesiLive(Request $request): View
    {
        $tanggalInput = (string) $request->query('tanggal', now()->toDateString());
        $tanggal = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalInput) ? $tanggalInput : now()->toDateString();

        $daftarSesi = SesiLive::where('tanggal', $tanggal)
            ->orderBy('urutan_sesi')
            ->get()
            ->map(function (SesiLive $sesi) {
                $mulai = Carbon::createFromFormat('H:i:s', $sesi->jam_mulai);
                $selesai = Carbon::createFromFormat('H:i:s', $sesi->jam_selesai);
                $menit = max(0, (int) $mulai->diffInMinutes($selesai));
                $jam = intdiv($menit, 60);
                $sisaMenit = $menit % 60;

                $sesi->durasiLabel = $sisaMenit > 0
                    ? "{$jam} Jam {$sisaMenit} Menit"
                    : "{$jam} Jam";

                return $sesi;
            });

        return view('admin.sesiLive.index', [
            'tanggal' => $tanggal,
            'tanggalLabel' => Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y'),
            'daftarSesi' => $daftarSesi,
            'urutanBerikutnya' => (int) ($daftarSesi->max('urutan_sesi') ?? 0) + 1,
        ]);
    }

    public function storeSesiLive(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'urutanSesi' => ['required', 'integer', 'min:1'],
            'jamMulai' => ['required', 'date_format:H:i'],
            'jamSelesai' => ['required', 'date_format:H:i', 'after:jamMulai'],
            'status' => ['required', 'in:aktif,selesai'],
        ], [
            'tanggal.required' => 'Tanggal sesi wajib diisi.',
            'urutanSesi.required' => 'Urutan sesi wajib diisi.',
            'jamMulai.required' => 'Jam mulai wajib diisi.',
            'jamSelesai.required' => 'Jam selesai wajib diisi.',
            'jamSelesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $duplikat = SesiLive::where('tanggal', $validated['tanggal'])
            ->where('urutan_sesi', $validated['urutanSesi'])
            ->exists();

        if ($duplikat) {
            return redirect()->route('admin.sesiLive', ['tanggal' => $validated['tanggal']])
                ->withErrors(['urutanSesi' => "Sesi {$validated['urutanSesi']} pada tanggal tersebut sudah ada."])
                ->withInput();
        }

        SesiLive::create([
            'tanggal' => $validated['tanggal'],
            'urutan_sesi' => (int) $validated['urutanSesi'],
            'jam_mulai' => $validated['jamMulai'].':00',
            'jam_selesai' => $validated['jamSelesai'].':00',
            'status' => $validated['status'],
            'total_penjualan' => 0,
        ]);

        return redirect()->route('admin.sesiLive', ['tanggal' => $validated['tanggal']])
            ->with('sukses', "Sesi {$validated['urutanSesi']} berhasil ditambahkan.");
    }

    public function updateSesiLive(Request $request, SesiLive $sesi): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'urutanSesi' => ['required', 'integer', 'min:1'],
            'jamMulai' => ['required', 'date_format:H:i'],
            'jamSelesai' => ['required', 'date_format:H:i', 'after:jamMulai'],
            'status' => ['required', 'in:aktif,selesai'],
        ], [
            'tanggal.required' => 'Tanggal sesi wajib diisi.',
            'urutanSesi.required' => 'Urutan sesi wajib diisi.',
            'jamMulai.required' => 'Jam mulai wajib diisi.',
            'jamSelesai.required' => 'Jam selesai wajib diisi.',
            'jamSelesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $duplikat = SesiLive::where('tanggal', $validated['tanggal'])
            ->where('urutan_sesi', $validated['urutanSesi'])
            ->where('id_sesi', '!=', $sesi->id_sesi)
            ->exists();

        if ($duplikat) {
            return redirect()->route('admin.sesiLive', ['tanggal' => $validated['tanggal']])
                ->withErrors(['urutanSesi' => "Sesi {$validated['urutanSesi']} pada tanggal tersebut sudah ada."])
                ->withInput();
        }

        $sesi->update([
            'tanggal' => $validated['tanggal'],
            'urutan_sesi' => (int) $validated['urutanSesi'],
            'jam_mulai' => $validated['jamMulai'].':00',
            'jam_selesai' => $validated['jamSelesai'].':00',
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.sesiLive', ['tanggal' => $validated['tanggal']])
            ->with('sukses', "Sesi {$validated['urutanSesi']} berhasil diperbarui.");
    }
}

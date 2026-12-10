<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    public function indexKaryawan(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $daftarKaryawan = User::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('nama', 'like', "%{$cari}%")
                        ->orWhere('username', 'like', "%{$cari}%");
                });
            })
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderBy('nama')
            ->paginate(8)
            ->withQueryString();

        return view('admin.karyawan.index', [
            'cari' => $cari,
            'daftarKaryawan' => $daftarKaryawan,
        ]);
    }

    public function storeKaryawan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,karyawan,pemilik_usaha'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, strip, atau garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'nama' => trim($validated['nama']),
            'username' => trim($validated['username']),
            'email' => filled($validated['email'] ?? null) ? trim($validated['email']) : null,
            'password' => $validated['password'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.karyawan')
            ->with('sukses', 'Akun berhasil ditambahkan.');
    }

    public function updateKaryawan(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($user->id_user, 'id_user'),
            ],
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:admin,karyawan,pemilik_usaha'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, strip, atau garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        if ($user->id_user === $request->user()->id_user) {
            if ($validated['status'] === 'nonaktif') {
                return redirect()->route('admin.karyawan')
                    ->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
            }
            if ($validated['role'] !== 'admin') {
                return redirect()->route('admin.karyawan')
                    ->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
            }
        }

        $dataUpdate = [
            'nama' => trim($validated['nama']),
            'username' => trim($validated['username']),
            'email' => filled($validated['email'] ?? null) ? trim($validated['email']) : null,
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (filled($validated['password'] ?? null)) {
            $dataUpdate['password'] = $validated['password'];
        }

        $user->update($dataUpdate);

        return redirect()->route('admin.karyawan')
            ->with('sukses', 'Data akun berhasil diperbarui.');
    }

    public function getAbsensiKaryawan(Request $request): View
    {
        $tanggalInput = (string) $request->query('tanggal', now()->toDateString());
        $tanggal = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalInput) ? $tanggalInput : now()->toDateString();

        $daftarAbsensi = Absensi::with('user')
            ->where('tanggal', $tanggal)
            ->orderBy('jam_masuk')
            ->get();

        return view('admin.karyawan.absensi', [
            'tanggal' => $tanggal,
            'tanggalLabel' => Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y'),
            'daftarAbsensi' => $daftarAbsensi,
        ]);
    }
}

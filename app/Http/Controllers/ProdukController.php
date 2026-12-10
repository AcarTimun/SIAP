<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\RiwayatStok;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function indexProduk(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $daftarProduk = Produk::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($subQuery) use ($cari) {
                    $subQuery->where('nama_produk', 'like', "%{$cari}%")
                        ->orWhere('kode_produk', 'like', "%{$cari}%");
                });
            })
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderBy('nama_produk')
            ->paginate(10)
            ->withQueryString();

        return view('admin.produk.index', [
            'cari' => $cari,
            'daftarProduk' => $daftarProduk,
        ]);
    }

    public function storeProduk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kodeProduk' => ['required', 'string', 'max:50', 'unique:produk,kode_produk'],
            'namaProduk' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kodeProduk.required' => 'Kode produk wajib diisi.',
            'kodeProduk.unique' => 'Kode produk sudah digunakan.',
            'namaProduk.required' => 'Nama produk wajib diisi.',
            'harga.required' => 'Harga produk wajib diisi.',
            'stok.required' => 'Stok awal wajib diisi.',
            'gambar.image' => 'File harus berupa gambar (JPG/PNG/WebP).',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $pathGambar = $request->hasFile('gambar')
            ? $request->file('gambar')->store('produk', 'public')
            : null;

        Produk::create([
            'kode_produk' => trim($validated['kodeProduk']),
            'nama_produk' => trim($validated['namaProduk']),
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'gambar' => $pathGambar,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.produk')
            ->with('sukses', 'Produk berhasil ditambahkan.');
    }

    public function updateProduk(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'kodeProduk' => [
                'required',
                'string',
                'max:50',
                Rule::unique('produk', 'kode_produk')->ignore($produk->id_produk, 'id_produk'),
            ],
            'namaProduk' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kodeProduk.required' => 'Kode produk wajib diisi.',
            'kodeProduk.unique' => 'Kode produk sudah digunakan.',
            'namaProduk.required' => 'Nama produk wajib diisi.',
            'harga.required' => 'Harga produk wajib diisi.',
            'gambar.image' => 'File harus berupa gambar (JPG/PNG/WebP).',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $dataUpdate = [
            'kode_produk' => trim($validated['kodeProduk']),
            'nama_produk' => trim($validated['namaProduk']),
            'harga' => $validated['harga'],
            'status' => $validated['status'],
        ];

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $dataUpdate['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($dataUpdate);

        return redirect()->route('admin.produk')
            ->with('sukses', 'Data produk berhasil diperbarui.');
    }

    public function toggleStatus(Produk $produk): RedirectResponse
    {
        $statusBaru = $produk->status === 'aktif' ? 'nonaktif' : 'aktif';
        $produk->update(['status' => $statusBaru]);

        return redirect()->route('admin.produk')
            ->with('sukses', "Status produk {$produk->nama_produk} diubah menjadi {$statusBaru}.");
    }

    public function indexStok(): View
    {
        $riwayatTerbaru = RiwayatStok::with(['produk', 'user'])
            ->latest('created_at')
            ->limit(8)
            ->get();

        return view('admin.stok.index', [
            'riwayatTerbaru' => $riwayatTerbaru,
        ]);
    }

    public function createBarangMasuk(): View
    {
        $daftarProduk = Produk::where('status', 'aktif')
            ->orderBy('nama_produk')
            ->get();

        return view('admin.stok.barangMasuk', [
            'hariIni' => now()->toDateString(),
            'daftarProduk' => $daftarProduk,
        ]);
    }

    public function storeBarangMasuk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'idProduk' => ['required', 'integer', 'exists:produk,id_produk'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'idProduk.required' => 'Pilih produk terlebih dahulu.',
            'jumlah.required' => 'Jumlah barang masuk wajib diisi.',
            'jumlah.min' => 'Jumlah barang masuk minimal 1 unit.',
        ]);

        $namaProduk = DB::transaction(function () use ($validated, $request): string {
            $produk = Produk::where('id_produk', $validated['idProduk'])
                ->lockForUpdate()
                ->first();

            if (! $produk || $produk->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'idProduk' => 'Produk tidak ditemukan atau berstatus nonaktif.',
                ]);
            }

            $produk->increment('stok', (int) $validated['jumlah']);

            RiwayatStok::create([
                'id_produk' => $produk->id_produk,
                'id_user' => $request->user()->id_user,
                'tanggal' => $validated['tanggal'],
                'jenis_mutasi' => 'masuk',
                'jumlah' => (int) $validated['jumlah'],
                'alasan_keterangan' => filled($validated['keterangan'] ?? null) ? trim($validated['keterangan']) : null,
            ]);

            return $produk->nama_produk;
        });

        return redirect()->route('admin.stok')
            ->with('sukses', "Barang masuk {$namaProduk} (+{$validated['jumlah']} unit) berhasil dicatat.");
    }

    public function createPenyesuaianStok(): View
    {
        $daftarProduk = Produk::where('status', 'aktif')
            ->orderBy('nama_produk')
            ->get();

        $petaStok = $daftarProduk->mapWithKeys(fn (Produk $produk) => [
            (string) $produk->id_produk => (int) $produk->stok,
        ]);

        return view('admin.stok.penyesuaianStok', [
            'hariIni' => now()->toDateString(),
            'daftarProduk' => $daftarProduk,
            'petaStok' => $petaStok,
        ]);
    }

    public function storePenyesuaianStok(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'idProduk' => ['required', 'integer', 'exists:produk,id_produk'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'jenisMutasi' => ['required', 'in:tambah,kurang'],
            'alasan' => ['required', 'string', 'max:255'],
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'idProduk.required' => 'Pilih produk terlebih dahulu.',
            'jumlah.required' => 'Jumlah penyesuaian wajib diisi.',
            'jumlah.min' => 'Jumlah penyesuaian minimal 1 unit.',
            'jenisMutasi.required' => 'Jenis penyesuaian wajib dipilih.',
            'alasan.required' => 'Alasan penyesuaian wajib diisi.',
        ]);

        $namaProduk = DB::transaction(function () use ($validated, $request): string {
            $produk = Produk::where('id_produk', $validated['idProduk'])
                ->lockForUpdate()
                ->first();

            if (! $produk || $produk->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'idProduk' => 'Produk tidak ditemukan atau berstatus nonaktif.',
                ]);
            }

            $jumlah = (int) $validated['jumlah'];

            if ($validated['jenisMutasi'] === 'kurang' && $jumlah > $produk->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => "Jumlah pengurangan melebihi stok saat ini ({$produk->stok} unit).",
                ]);
            }

            if ($validated['jenisMutasi'] === 'tambah') {
                $produk->increment('stok', $jumlah);
            } else {
                $produk->decrement('stok', $jumlah);
            }

            RiwayatStok::create([
                'id_produk' => $produk->id_produk,
                'id_user' => $request->user()->id_user,
                'tanggal' => $validated['tanggal'],
                'jenis_mutasi' => $validated['jenisMutasi'],
                'jumlah' => $jumlah,
                'alasan_keterangan' => trim($validated['alasan']),
            ]);

            return $produk->nama_produk;
        });

        return redirect()->route('admin.stok')
            ->with('sukses', "Penyesuaian stok {$namaProduk} berhasil dicatat.");
    }
}

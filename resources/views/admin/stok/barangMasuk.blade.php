@extends('layouts.app', ['tampilBottomNav' => false])

@section('title', 'Barang Masuk — SIAP')

@section('header')
    <header class="bg-navy px-5 py-5 text-white">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('admin.stok') }}"
                aria-label="Kembali ke pengelolaan stok"
                class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </a>
            <h1 class="text-xl font-extrabold tracking-tight">Barang Masuk</h1>
        </div>
    </header>
@endsection

@section('content')
    <div class="mt-4 space-y-4">
        @if ($errors->any())
            <div role="alert" class="rounded-xl bg-[#FEE2E2] px-3.5 py-2.5 text-sm font-medium text-[#DC2626]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.barangMasukStore') }}" class="space-y-4">
            @csrf

            <div>
                <label for="tanggalMasuk" class="block text-sm font-bold text-slate-900">Tanggal</label>
                <input
                    id="tanggalMasuk"
                    type="date"
                    name="tanggal"
                    value="{{ old('tanggal', $hariIni) }}"
                    required
                    class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-800 focus:border-navy focus:outline-none"
                >
            </div>

            <div>
                <label for="produkMasuk" class="block text-sm font-bold text-slate-900">Produk</label>
                <select
                    id="produkMasuk"
                    name="idProduk"
                    required
                    class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-800 focus:border-navy focus:outline-none"
                >
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($daftarProduk as $produk)
                        <option value="{{ $produk->id_produk }}" @selected((string) old('idProduk') === (string) $produk->id_produk)>
                            {{ $produk->nama_produk }} (Stok: {{ number_format($produk->stok, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="jumlahMasuk" class="block text-sm font-bold text-slate-900">Jumlah</label>
                <input
                    id="jumlahMasuk"
                    type="number"
                    min="1"
                    name="jumlah"
                    value="{{ old('jumlah') }}"
                    placeholder="Contoh: 100"
                    required
                    class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-800 focus:border-navy focus:outline-none"
                >
            </div>

            <div>
                <label for="keteranganMasuk" class="block text-sm font-bold text-slate-900">
                    Keterangan <span class="font-normal text-slate-500">(Opsional)</span>
                </label>
                <input
                    id="keteranganMasuk"
                    type="text"
                    name="keterangan"
                    value="{{ old('keterangan') }}"
                    placeholder="Restok Mingguan"
                    maxlength="255"
                    class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm text-slate-800 focus:border-navy focus:outline-none"
                >
            </div>

            <button
                type="submit"
                id="tombolSimpanBarangMasuk"
                class="mt-2 flex h-12 w-full cursor-pointer items-center justify-center rounded-xl bg-navy text-sm font-semibold text-white shadow-sm transition hover:bg-navyHover"
            >
                Simpan
            </button>
        </form>
    </div>
@endsection

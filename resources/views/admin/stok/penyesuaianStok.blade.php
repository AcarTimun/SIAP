@extends('layouts.app', ['tampilBottomNav' => false])

@section('title', 'Penyesuaian Stok — SIAP')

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
            <h1 class="text-xl font-extrabold tracking-tight">Penyesuaian Stok</h1>
        </div>
    </header>
@endsection

@section('content')
    @php
        $produkAwal = (string) old('idProduk', $daftarProduk->first()?->id_produk ?? '');
    @endphp

    <div class="mt-4 space-y-4">
        @if ($errors->any())
            <div role="alert" class="rounded-xl bg-[#FEE2E2] px-3.5 py-2.5 text-sm font-medium text-[#DC2626]">
                {{ $errors->first() }}
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('admin.penyesuaianStokStore') }}"
            x-data="{
                petaStok: @js($petaStok),
                produkDipilih: @js($produkAwal),
                stokSaatIni() {
                    const nilai = this.petaStok[String(this.produkDipilih)];
                    return nilai !== undefined ? new Intl.NumberFormat('id-ID').format(nilai) : '-';
                }
            }"
            class="space-y-4"
        >
            @csrf

            <div>
                <label for="tanggalPenyesuaian" class="block text-sm font-bold text-slate-900">Tanggal</label>
                <input
                    id="tanggalPenyesuaian"
                    type="date"
                    name="tanggal"
                    value="{{ old('tanggal', $hariIni) }}"
                    required
                    class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-800 focus:border-navy focus:outline-none"
                >
            </div>

            <div>
                <label for="produkPenyesuaian" class="block text-sm font-bold text-slate-900">Produk</label>
                <select
                    id="produkPenyesuaian"
                    name="idProduk"
                    x-model="produkDipilih"
                    required
                    class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-800 focus:border-navy focus:outline-none"
                >
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($daftarProduk as $produk)
                        <option value="{{ $produk->id_produk }}">{{ $produk->nama_produk }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="stokSaatIni" class="block text-xs font-bold text-slate-900">Stok Saat Ini</label>
                    <input
                        id="stokSaatIni"
                        type="text"
                        readonly
                        :value="stokSaatIni()"
                        class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-[#F3F4F6] px-3.5 text-sm font-bold text-slate-700 tabular-nums focus:outline-none"
                    >
                </div>

                <div>
                    <label for="jumlahPenyesuaian" class="block text-xs font-bold text-slate-900">Jumlah Penyesuaian</label>
                    <input
                        id="jumlahPenyesuaian"
                        type="number"
                        min="1"
                        name="jumlah"
                        value="{{ old('jumlah') }}"
                        placeholder="Contoh: 2"
                        required
                        class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-800 focus:border-navy focus:outline-none"
                    >
                </div>
            </div>

            <div>
                <label for="jenisPenyesuaian" class="block text-sm font-bold text-slate-900">Jenis Penyesuaian</label>
                <select
                    id="jenisPenyesuaian"
                    name="jenisMutasi"
                    required
                    class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm font-medium text-slate-800 focus:border-navy focus:outline-none"
                >
                    <option value="kurang" @selected(old('jenisMutasi', 'kurang') === 'kurang')>Pengurangan</option>
                    <option value="tambah" @selected(old('jenisMutasi') === 'tambah')>Penambahan</option>
                </select>
            </div>

            <div>
                <label for="alasanPenyesuaian" class="block text-sm font-bold text-slate-900">Alasan Penyesuaian</label>
                <input
                    id="alasanPenyesuaian"
                    type="text"
                    name="alasan"
                    value="{{ old('alasan') }}"
                    placeholder="Contoh: Produk kadaluwarsa / selisih opname"
                    required
                    maxlength="255"
                    class="mt-1.5 h-12 w-full rounded-xl border border-slate-200 bg-white px-3.5 text-sm text-slate-800 focus:border-navy focus:outline-none"
                >
            </div>

            <button
                type="submit"
                id="tombolSimpanPenyesuaian"
                class="mt-2 flex h-12 w-full cursor-pointer items-center justify-center rounded-xl bg-navy text-sm font-semibold text-white shadow-sm transition hover:bg-navyHover"
            >
                Simpan
            </button>
        </form>
    </div>
@endsection

@extends('layouts.app', ['menuAktif' => 'penjualan'])

@section('title', 'Pencatatan Penjualan — SIAP')

@section('header')
    <header class="bg-navy text-white">
        <div class="flex items-center gap-3 px-5 pt-6 pb-4">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Penjualan</h1>
        </div>

        <div class="grid grid-cols-2 px-2 pt-1 text-center text-sm font-semibold">
            <a href="{{ route('karyawan.penjualanCreate', $sesiTerpilih ? ['sesi' => $sesiTerpilih->id_sesi] : []) }}" class="rounded-t-xl bg-white px-3 py-2.5 text-navy">
                Pencatatan Penjualan
            </a>
            <a href="{{ route('karyawan.penjualanRiwayat') }}" class="rounded-t-xl px-3 py-2.5 text-white/90 transition hover:text-white">
                Riwayat Penjualan
            </a>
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

        @if (! $sesiTerpilih)
            <div class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-6 text-center">
                <p class="text-sm font-semibold text-slate-800">Belum ada sesi live aktif yang dipilih.</p>
                <p class="mt-1 text-xs text-slate-500">Pilih sesi live aktif terlebih dahulu untuk mencatat penjualan.</p>
                <a
                    href="{{ route('karyawan.sesiLive') }}"
                    class="mt-4 inline-flex items-center justify-center rounded-xl bg-navy px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-navyHover"
                >
                    Pilih Sesi Live
                </a>
            </div>
        @else
            {{-- Banner Sesi Live Aktif --}}
            <section class="flex items-center justify-between gap-3 rounded-2xl bg-softBlue p-4 shadow-xs">
                <div class="flex items-center gap-3.5">
                    <svg class="h-7 w-7 shrink-0 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                    <div>
                        <p class="text-xs font-semibold text-navy">Sesi Live Aktif</p>
                        <p class="text-base font-extrabold text-slate-900">Sesi {{ $sesiTerpilih->urutan_sesi }}</p>
                        <p class="text-xs text-slate-700">
                            {{ str_replace(':', '.', substr($sesiTerpilih->jam_mulai, 0, 5)) }} - {{ str_replace(':', '.', substr($sesiTerpilih->jam_selesai, 0, 5)) }} WITA
                        </p>
                    </div>
                </div>

                <a
                    href="{{ route('karyawan.sesiLive') }}"
                    class="shrink-0 rounded-lg bg-white/80 px-3 py-1.5 text-xs font-semibold text-navy transition hover:bg-white"
                >
                    Ganti Sesi
                </a>
            </section>

            {{-- Form Pencatatan Multi-Produk Dinamis (Alpine.js) --}}
            @php
                $oldItems = old('items', []);
            @endphp

            <form
                method="POST"
                action="{{ route('karyawan.penjualanStore') }}"
                x-data="{
                    katalog: @js($produkData),
                    baris: [],
                    bukaPilihProduk: false,
                    init() {
                        const lama = @js($oldItems);
                        if (Array.isArray(lama) && lama.length > 0) {
                            lama.forEach((row) => {
                                const produk = this.katalog.find((p) => p.idProduk === Number(row.idProduk));
                                if (produk) {
                                    this.baris.push({
                                        ...produk,
                                        jumlah: Math.max(1, Math.min(produk.stok, Number(row.jumlah) || 1)),
                                    });
                                }
                            });
                        } else if (this.katalog.length > 0) {
                            this.baris.push({ ...this.katalog[0], jumlah: 1 });
                        }
                    },
                    produkTersedia() {
                        const sudahDipilih = this.baris.map((b) => b.idProduk);
                        return this.katalog.filter((p) => !sudahDipilih.includes(p.idProduk));
                    },
                    tambahProduk(produk) {
                        this.baris.push({ ...produk, jumlah: 1 });
                        this.bukaPilihProduk = false;
                    },
                    hapusBaris(index) {
                        this.baris.splice(index, 1);
                    },
                    kurangQty(index) {
                        if (this.baris[index].jumlah > 1) {
                            this.baris[index].jumlah--;
                        }
                    },
                    tambahQty(index) {
                        if (this.baris[index].jumlah < this.baris[index].stok) {
                            this.baris[index].jumlah++;
                        }
                    },
                    totalProduk() {
                        return this.baris.reduce((acc, item) => acc + Number(item.jumlah || 0), 0);
                    },
                    totalNominal() {
                        return this.baris.reduce((acc, item) => acc + (Number(item.harga) * Number(item.jumlah || 0)), 0);
                    },
                    formatAngka(nilai) {
                        return new Intl.NumberFormat('id-ID').format(Math.round(nilai || 0));
                    }
                }"
                class="space-y-4"
            >
                @csrf
                <input type="hidden" name="idSesi" value="{{ $sesiTerpilih->id_sesi }}">

                {{-- Daftar Produk Terjual --}}
                <section class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                    <h2 class="text-base font-bold text-slate-900">Produk Terjual</h2>

                    <div class="mt-3 space-y-3" x-show="baris.length > 0">
                        <template x-for="(item, index) in baris" :key="item.idProduk">
                            <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3">
                                <input type="hidden" :name="`items[${index}][idProduk]`" :value="item.idProduk">
                                <input type="hidden" :name="`items[${index}][jumlah]`" :value="item.jumlah">

                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-3 min-w-0">
                                        <template x-if="item.gambar">
                                            <img :src="item.gambar" :alt="item.namaProduk" class="h-14 w-14 shrink-0 rounded-xl border border-slate-200 bg-white object-cover">
                                        </template>
                                        <template x-if="!item.gambar">
                                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-softBlueLight text-navy">
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                                </svg>
                                            </div>
                                        </template>

                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-slate-900" x-text="item.namaProduk"></p>
                                            <p class="text-xs text-slate-500">
                                                Stok: <span class="font-medium text-slate-700" x-text="formatAngka(item.stok)"></span>
                                            </p>
                                            <p class="mt-0.5 text-xs font-bold text-navy" x-text="'Rp' + formatAngka(item.harga)"></p>
                                        </div>
                                    </div>

                                    <button
                                        type="button"
                                        @click="hapusBaris(index)"
                                        aria-label="Hapus produk"
                                        class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-lg bg-[#FEE2E2] text-[#DC2626] transition hover:bg-red-200"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="mt-3 flex items-center justify-between border-t border-slate-200/70 pt-3">
                                    <div class="flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="kurangQty(index)"
                                            :disabled="item.jumlah <= 1"
                                            aria-label="Kurangi jumlah"
                                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-base font-bold text-navy transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40"
                                        >
                                            &minus;
                                        </button>
                                        <input
                                            type="number"
                                            min="1"
                                            :max="item.stok"
                                            x-model.number="item.jumlah"
                                            @change="item.jumlah = Math.max(1, Math.min(item.stok, Number(item.jumlah) || 1))"
                                            aria-label="Jumlah terjual"
                                            class="h-8 w-14 rounded-lg border border-slate-200 bg-white text-center text-sm font-bold text-navy tabular-nums focus:border-navy focus:outline-none"
                                        >
                                        <button
                                            type="button"
                                            @click="tambahQty(index)"
                                            :disabled="item.jumlah >= item.stok"
                                            aria-label="Tambah jumlah"
                                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-base font-bold text-navy transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40"
                                        >
                                            +
                                        </button>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-[11px] font-medium text-slate-500">Total</p>
                                        <p class="text-sm font-extrabold text-navy tabular-nums" x-text="'Rp' + formatAngka(item.harga * item.jumlah)"></p>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <p x-show="baris.length === 0" x-cloak class="mt-3 rounded-xl bg-slate-50 px-4 py-4 text-center text-sm text-slate-500">
                        Belum ada produk dipilih. Klik <strong>+ Tambah Produk</strong> di bawah.
                    </p>
                </section>

                {{-- Tombol & Panel Tambah Produk --}}
                <div>
                    <button
                        type="button"
                        id="tombolTambahProduk"
                        @click="bukaPilihProduk = !bukaPilihProduk"
                        :disabled="produkTersedia().length === 0"
                        class="flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#EFEFEF] text-sm font-bold text-navy transition hover:bg-slate-200 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span class="text-lg leading-none">+</span>
                        <span x-text="produkTersedia().length > 0 ? 'Tambah Produk' : 'Semua Produk Aktif Sudah Ditambahkan'"></span>
                    </button>

                    <div
                        x-show="bukaPilihProduk && produkTersedia().length > 0"
                        x-cloak
                        class="mt-2 max-h-56 divide-y divide-slate-100 overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-sm"
                    >
                        <template x-for="produk in produkTersedia()" :key="produk.idProduk">
                            <button
                                type="button"
                                @click="tambahProduk(produk)"
                                class="flex w-full cursor-pointer items-center justify-between gap-3 px-4 py-3 text-left transition hover:bg-softBlueLight"
                            >
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900" x-text="produk.namaProduk"></p>
                                    <p class="text-xs text-slate-500">
                                        Rp<span x-text="formatAngka(produk.harga)"></span> &bull; Stok <span x-text="formatAngka(produk.stok)"></span>
                                    </p>
                                </div>
                                <span class="shrink-0 rounded-lg bg-softBlue px-2.5 py-1 text-xs font-semibold text-navy">Pilih</span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Ringkasan Total --}}
                <section class="space-y-2 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold text-slate-700">Total Produk</span>
                        <span class="font-extrabold text-slate-900 tabular-nums" x-text="formatAngka(totalProduk())">0</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold text-slate-700">Total Nominal Penjualan</span>
                        <span class="font-extrabold text-slate-900 tabular-nums" x-text="'Rp' + formatAngka(totalNominal())">Rp0</span>
                    </div>
                </section>

                {{-- Total Penjualan Sesi Live (Readonly sesuai aturan PRD) --}}
                <section class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                    <label for="totalPenjualanSesi" class="block text-sm font-bold text-slate-900">
                        Total Penjualan Sesi Live
                    </label>
                    <p class="mt-0.5 text-xs text-slate-500">Terisi otomatis sesuai rincian produk (dihitung ulang di server)</p>
                    <div class="mt-2.5 flex items-center overflow-hidden rounded-xl border border-slate-200 bg-[#F3F4F6]">
                        <span class="border-r border-slate-200 px-3.5 py-2.5 text-sm font-bold text-slate-700">Rp</span>
                        <input
                            id="totalPenjualanSesi"
                            type="text"
                            readonly
                            :value="formatAngka(totalNominal())"
                            class="w-full bg-transparent px-3 py-2.5 text-sm font-bold text-slate-900 tabular-nums focus:outline-none"
                        >
                    </div>
                </section>

                {{-- Tombol Simpan Penjualan --}}
                <button
                    type="submit"
                    id="tombolSimpanPenjualan"
                    :disabled="baris.length === 0"
                    class="flex h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-navy text-sm font-semibold text-white shadow-sm transition hover:bg-navyHover active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                    Simpan Penjualan
                </button>
            </form>
        @endif
    </div>
@endsection

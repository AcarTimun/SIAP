@extends('layouts.app', ['menuAktif' => 'produk'])

@section('title', 'Data Produk — SIAP')

@section('header')
    <header class="bg-navy text-white">
        <div class="flex items-center gap-3 px-5 pt-6 pb-4">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Produk dan Stok</h1>
        </div>

        <div class="grid grid-cols-2 px-2 pt-1 text-center text-sm font-semibold">
            <a href="{{ route('admin.produk') }}" class="rounded-t-xl bg-white px-3 py-2.5 text-navy">
                Data Produk
            </a>
            <a href="{{ route('admin.stok') }}" class="rounded-t-xl px-3 py-2.5 text-white/90 transition hover:text-white">
                Pengelolaan Stok
            </a>
        </div>
    </header>
@endsection

@section('content')
    <div
        x-data="{
            bukaModal: {{ $errors->any() ? 'true' : 'false' }},
            modeEdit: {{ old('modeForm') === 'edit' ? 'true' : 'false' }},
            aksiForm: @js(old('aksiForm', route('admin.produkStore'))),
            form: {
                kodeProduk: @js(old('kodeProduk', '')),
                namaProduk: @js(old('namaProduk', '')),
                harga: @js(old('harga', '')),
                stok: @js(old('stok', 0)),
                status: @js(old('status', 'aktif')),
            },
            bukaTambah() {
                this.modeEdit = false;
                this.aksiForm = @js(route('admin.produkStore'));
                this.form = { kodeProduk: '', namaProduk: '', harga: '', stok: 0, status: 'aktif' };
                this.bukaModal = true;
            },
            bukaEdit(data) {
                this.modeEdit = true;
                this.aksiForm = data.urlUpdate;
                this.form = {
                    kodeProduk: data.kodeProduk,
                    namaProduk: data.namaProduk,
                    harga: data.harga,
                    stok: data.stok,
                    status: data.status,
                };
                this.bukaModal = true;
            }
        }"
        class="mt-4 space-y-4"
    >
        @if ($errors->any())
            <div role="alert" class="rounded-xl bg-[#FEE2E2] px-3.5 py-2.5 text-sm font-medium text-[#DC2626]">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Pencarian --}}
        <form method="GET" action="{{ route('admin.produk') }}" class="flex items-center gap-2">
            <div class="flex h-11 flex-1 items-center gap-2.5 rounded-2xl border border-slate-200 bg-[#F3F4F6] px-3.5 focus-within:border-navy focus-within:bg-white">
                <svg class="h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    id="cariProduk"
                    type="search"
                    name="cari"
                    value="{{ $cari }}"
                    placeholder="Cari produk..."
                    class="w-full bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none"
                >
            </div>
            <button type="submit" class="h-11 shrink-0 cursor-pointer rounded-2xl bg-softBlue px-4 text-xs font-bold text-navy transition hover:bg-softBlue/80">
                Cari
            </button>
        </form>

        <div class="flex justify-end">
            <button
                type="button"
                id="tombolTambahProduk"
                @click="bukaTambah()"
                class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-xl bg-navy px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-navyHover"
            >
                <span class="text-base leading-none">+</span>
                Tambah Produk
            </button>
        </div>

        {{-- Daftar Produk --}}
        <div class="space-y-3">
            @forelse ($daftarProduk as $produk)
                @php
                    $dataEdit = [
                        'urlUpdate' => route('admin.produkUpdate', $produk->id_produk),
                        'kodeProduk' => $produk->kode_produk,
                        'namaProduk' => $produk->nama_produk,
                        'harga' => (int) round((float) $produk->harga),
                        'stok' => $produk->stok,
                        'status' => $produk->status,
                    ];
                @endphp
                <article class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <div class="flex items-center gap-3 min-w-0">
                        @if ($produk->gambar)
                            <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="h-16 w-16 shrink-0 rounded-xl border border-slate-200 bg-slate-50 object-cover">
                        @else
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-softBlueLight text-navy">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                </svg>
                            </div>
                        @endif

                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <h2 class="truncate text-sm font-bold text-slate-900">{{ $produk->nama_produk }}</h2>
                                @if ($produk->status === 'nonaktif')
                                    <span class="shrink-0 rounded-full bg-[#FEE2E2] px-2 py-0.5 text-[10px] font-semibold text-[#DC2626]">Nonaktif</span>
                                @endif
                            </div>
                            <p class="text-xs font-bold text-navy tabular-nums">Rp{{ number_format((float) $produk->harga, 0, ',', '.') }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ $produk->kode_produk }} &bull; Stok: <strong class="{{ $produk->stok <= 10 ? 'text-[#DC2626]' : 'text-slate-700' }}">{{ number_format($produk->stok, 0, ',', '.') }}</strong>
                            </p>
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-col items-end gap-1.5">
                        <button
                            type="button"
                            @click="bukaEdit(@js($dataEdit))"
                            aria-label="Edit {{ $produk->nama_produk }}"
                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg bg-softBlue text-navy transition hover:bg-softBlue/80"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                            </svg>
                        </button>

                        <form method="POST" action="{{ route('admin.produkStatus', $produk->id_produk) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="cursor-pointer rounded-md px-2 py-0.5 text-[10px] font-semibold transition {{ $produk->status === 'aktif' ? 'bg-slate-100 text-slate-600 hover:bg-[#FEE2E2] hover:text-[#DC2626]' : 'bg-[#DCFCE7] text-[#15803D] hover:bg-green-200' }}"
                            >
                                {{ $produk->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-6 text-center">
                    <p class="text-sm font-semibold text-slate-700">Data produk tidak ditemukan.</p>
                </div>
            @endforelse
        </div>

        @if ($daftarProduk->hasPages())
            <div class="flex items-center justify-center gap-4 text-xs font-semibold text-slate-700">
                @if ($daftarProduk->onFirstPage())
                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-400">&lsaquo;</span>
                @else
                    <a href="{{ $daftarProduk->previousPageUrl() }}" class="rounded-lg bg-softBlueLight px-3 py-1.5 text-navy hover:bg-softBlue">&lsaquo;</a>
                @endif
                <span>{{ $daftarProduk->currentPage() }} dari {{ $daftarProduk->lastPage() }}</span>
                @if ($daftarProduk->hasMorePages())
                    <a href="{{ $daftarProduk->nextPageUrl() }}" class="rounded-lg bg-softBlueLight px-3 py-1.5 text-navy hover:bg-softBlue">&rsaquo;</a>
                @else
                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-400">&rsaquo;</span>
                @endif
            </div>
        @endif

        {{-- Modal Tambah / Edit Produk --}}
        <div
            x-show="bukaModal"
            x-cloak
            @keydown.escape.window="bukaModal = false"
            class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 p-4 sm:items-center"
        >
            <div @click.outside="bukaModal = false" class="max-h-[90vh] w-full max-w-md overflow-y-auto rounded-2xl bg-white p-5 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-extrabold text-navy" x-text="modeEdit ? 'Edit Produk' : 'Tambah Produk'"></h2>
                    <button type="button" @click="bukaModal = false" aria-label="Tutup" class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
                </div>

                <form method="POST" :action="aksiForm" enctype="multipart/form-data" class="mt-4 space-y-3">
                    @csrf
                    <template x-if="modeEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <input type="hidden" name="modeForm" :value="modeEdit ? 'edit' : 'tambah'">
                    <input type="hidden" name="aksiForm" :value="aksiForm">

                    <div>
                        <label for="inputKodeProduk" class="block text-xs font-bold text-slate-700">Kode Produk</label>
                        <input id="inputKodeProduk" type="text" name="kodeProduk" x-model="form.kodeProduk" required placeholder="PRD-007" class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                    </div>

                    <div>
                        <label for="inputNamaProduk" class="block text-xs font-bold text-slate-700">Nama Produk</label>
                        <input id="inputNamaProduk" type="text" name="namaProduk" x-model="form.namaProduk" required class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="inputHargaProduk" class="block text-xs font-bold text-slate-700">Harga (Rp)</label>
                            <input id="inputHargaProduk" type="number" min="0" name="harga" x-model="form.harga" required class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                        </div>

                        <div x-show="!modeEdit">
                            <label for="inputStokProduk" class="block text-xs font-bold text-slate-700">Stok Awal</label>
                            <input id="inputStokProduk" type="number" min="0" name="stok" x-model="form.stok" :disabled="modeEdit" :required="!modeEdit" class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                        </div>

                        <div x-show="modeEdit" x-cloak>
                            <label class="block text-xs font-bold text-slate-700">Stok Saat Ini</label>
                            <input type="text" :value="form.stok" readonly class="mt-1 h-10 w-full rounded-xl border border-slate-200 bg-slate-100 px-3 text-sm text-slate-600">
                        </div>
                    </div>

                    <div>
                        <label for="inputStatusProduk" class="block text-xs font-bold text-slate-700">Status</label>
                        <select id="inputStatusProduk" name="status" x-model="form.status" class="mt-1 h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm focus:border-navy focus:outline-none">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label for="inputGambarProduk" class="block text-xs font-bold text-slate-700">Gambar Produk (JPG/PNG/WebP, maks 2MB)</label>
                        <input id="inputGambarProduk" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-softBlue file:px-3 file:py-1 file:text-xs file:font-semibold file:text-navy">
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="button" @click="bukaModal = false" class="h-11 flex-1 cursor-pointer rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="h-11 flex-1 cursor-pointer rounded-xl bg-navy text-sm font-semibold text-white hover:bg-navyHover">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

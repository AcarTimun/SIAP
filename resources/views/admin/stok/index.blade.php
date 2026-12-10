@extends('layouts.app', ['menuAktif' => 'produk'])

@section('title', 'Pengelolaan Stok — SIAP')

@section('header')
    <header class="bg-navy text-white">
        <div class="flex items-center gap-3 px-5 pt-6 pb-4">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Produk dan Stok</h1>
        </div>

        <div class="grid grid-cols-2 px-2 pt-1 text-center text-sm font-semibold">
            <a href="{{ route('admin.produk') }}" class="rounded-t-xl px-3 py-2.5 text-white/90 transition hover:text-white">
                Data Produk
            </a>
            <a href="{{ route('admin.stok') }}" class="rounded-t-xl bg-white px-3 py-2.5 text-navy">
                Pengelolaan Stok
            </a>
        </div>
    </header>
@endsection

@section('content')
    <div class="mt-4 space-y-4">
        {{-- Kartu Menu Barang Masuk --}}
        <a href="{{ route('admin.barangMasuk') }}" class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs transition hover:border-navy/40">
            <div class="flex items-center gap-3.5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-softBlue text-navy">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Barang Masuk</h2>
                    <p class="text-xs text-slate-500">Tambah stok produk masuk ke sistem</p>
                </div>
            </div>
            <svg class="h-5 w-5 shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
        </a>

        {{-- Kartu Menu Penyesuaian Stok --}}
        <a href="{{ route('admin.penyesuaianStok') }}" class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs transition hover:border-navy/40">
            <div class="flex items-center gap-3.5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-softBlue text-navy">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Penyesuaian Stok</h2>
                    <p class="text-xs text-slate-500">Sesuaikan stok dengan alasan yang tercatat</p>
                </div>
            </div>
            <svg class="h-5 w-5 shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
        </a>

        {{-- Riwayat Mutasi Stok Terbaru --}}
        <section class="pt-2">
            <h3 class="mb-2.5 text-sm font-bold text-slate-900">Riwayat Mutasi Stok Terbaru</h3>
            <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                @forelse ($riwayatTerbaru as $mutasi)
                    <div class="flex items-start justify-between gap-3 px-4 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900">
                                {{ $mutasi->produk?->nama_produk ?? 'Produk' }}
                            </p>
                            <p class="text-xs text-slate-500">
                                {{ \Illuminate\Support\Carbon::parse($mutasi->tanggal)->locale('id')->translatedFormat('d M Y') }}
                                @if ($mutasi->alasan_keterangan)
                                    &bull; {{ $mutasi->alasan_keterangan }}
                                @endif
                            </p>
                        </div>

                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-bold tabular-nums {{ $mutasi->jenis_mutasi === 'kurang' ? 'bg-[#FEE2E2] text-[#DC2626]' : 'bg-[#DCFCE7] text-[#15803D]' }}">
                            {{ $mutasi->jenis_mutasi === 'kurang' ? '-' : '+' }}{{ $mutasi->jumlah }}
                        </span>
                    </div>
                @empty
                    <p class="px-4 py-5 text-center text-sm text-slate-500">Belum ada riwayat mutasi stok.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

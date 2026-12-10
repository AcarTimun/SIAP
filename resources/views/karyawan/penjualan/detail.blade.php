@extends('layouts.app', ['tampilBottomNav' => false])

@section('title', 'Detail Penjualan — SIAP')

@section('header')
    <header class="bg-navy px-5 py-5 text-white">
        <div class="flex items-center gap-3">
            <a
                href="{{ route('karyawan.penjualanRiwayat') }}"
                aria-label="Kembali ke riwayat penjualan"
                class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </a>
            <h1 class="text-xl font-extrabold tracking-tight">Detail Penjualan</h1>
        </div>
    </header>
@endsection

@section('content')
    <div class="mt-4 space-y-4">
        {{-- Info Sesi & Pencatat --}}
        <section class="rounded-2xl bg-softBlue p-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold text-navy">Sesi Live</p>
                    <p class="text-base font-extrabold text-slate-900">Sesi {{ $sesi->urutan_sesi }}</p>
                    <p class="text-xs text-slate-700">
                        {{ str_replace(':', '.', substr($sesi->jam_mulai, 0, 5)) }} - {{ str_replace(':', '.', substr($sesi->jam_selesai, 0, 5)) }} WITA
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-semibold text-slate-800">{{ $tanggalLabel }}</p>
                    <p class="text-xs text-slate-600">{{ $waktuLabel }}</p>
                    <p class="mt-1 text-xs text-navy">Pencatat: <span class="font-bold">{{ $pencatat->nama }}</span></p>
                </div>
            </div>
        </section>

        {{-- Rincian Produk --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
            <h2 class="text-sm font-bold text-slate-900">Rincian Produk Terjual</h2>

            <div class="mt-3 divide-y divide-slate-100">
                @foreach ($daftarDetail as $detail)
                    @php
                        $hargaSatuan = $detail->jumlah_terjual > 0
                            ? (float) $detail->nominal_total / $detail->jumlah_terjual
                            : (float) ($detail->produk?->harga ?? 0);
                    @endphp
                    <div class="flex items-center justify-between gap-3 py-3 first:pt-1">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">
                                {{ $detail->produk?->nama_produk ?? 'Produk' }}
                            </p>
                            <p class="text-xs text-slate-500 tabular-nums">
                                {{ $detail->jumlah_terjual }} &times; Rp{{ number_format($hargaSatuan, 0, ',', '.') }}
                            </p>
                        </div>
                        <p class="shrink-0 text-sm font-bold text-navy tabular-nums">
                            Rp{{ number_format((float) $detail->nominal_total, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 space-y-1.5 border-t border-slate-200 pt-3">
                <div class="flex items-center justify-between text-xs text-slate-600">
                    <span>Total Produk</span>
                    <span class="font-bold text-slate-900 tabular-nums">{{ number_format($totalProduk, 0, ',', '.') }} Unit</span>
                </div>
                <div class="flex items-center justify-between text-sm font-extrabold text-navy">
                    <span>Total Nominal</span>
                    <span class="tabular-nums">Rp{{ number_format($totalNominal, 0, ',', '.') }}</span>
                </div>
            </div>
        </section>

        <a
            href="{{ route('karyawan.penjualanRiwayat') }}"
            class="flex h-11 w-full items-center justify-center rounded-xl border border-navy/30 bg-white text-sm font-bold text-navy transition hover:bg-softBlueLight"
        >
            Kembali ke Riwayat Penjualan
        </a>
    </div>
@endsection

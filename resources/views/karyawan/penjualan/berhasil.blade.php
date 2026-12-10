@extends('layouts.app', ['tampilBottomNav' => false])

@section('title', 'Penjualan Berhasil — SIAP')

@section('header')
@endsection

@section('content')
    <div class="flex min-h-[85vh] flex-col items-center justify-center py-8 text-center">
        <div class="flex h-24 w-24 items-center justify-center rounded-full bg-[#DCFCE7]">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#22C55E] text-white shadow-sm">
                <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
        </div>

        <h1 class="mt-6 text-2xl font-extrabold text-slate-900">Penjualan Berhasil!</h1>
        <p class="mt-2 max-w-xs text-sm text-slate-600">
            Data Penjualan telah tersimpan dan stok telah diperbarui.
        </p>

        {{-- Kartu Ringkasan --}}
        <section class="mt-6 w-full divide-y divide-slate-300/70 rounded-2xl border border-slate-300/80 bg-[#EFEFEF] px-5 py-2 text-left">
            <div class="flex items-center gap-3.5 py-3">
                <svg class="h-6 w-6 shrink-0 text-slate-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
                <div>
                    <p class="text-sm font-bold text-slate-900">Sesi {{ $ringkasan['urutanSesi'] }}</p>
                    <p class="text-xs text-slate-600">
                        {{ str_replace(':', '.', substr($ringkasan['jamMulai'], 0, 5)) }} - {{ str_replace(':', '.', substr($ringkasan['jamSelesai'], 0, 5)) }} WITA
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 py-3">
                <svg class="h-6 w-6 shrink-0 text-slate-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
                <div>
                    <p class="text-sm font-bold text-slate-900">Total Produk</p>
                    <p class="text-xs font-medium text-slate-700 tabular-nums">{{ number_format($ringkasan['totalProduk'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 py-3">
                <svg class="h-6 w-6 shrink-0 text-slate-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33" />
                </svg>
                <div>
                    <p class="text-sm font-bold text-slate-900">Total Nominal Penjualan</p>
                    <p class="text-xs font-semibold text-slate-700 tabular-nums">
                        Rp{{ number_format($ringkasan['totalNominal'], 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </section>

        <div class="mt-6 w-full space-y-3">
            <a
                href="{{ route('karyawan.beranda') }}"
                class="flex h-12 w-full items-center justify-center rounded-xl border border-navy/30 bg-white text-sm font-bold text-navy transition hover:bg-softBlueLight"
            >
                Kembali ke Beranda
            </a>

            <a
                href="{{ route('karyawan.penjualanRiwayat') }}"
                class="flex h-12 w-full items-center justify-center rounded-xl bg-navy text-sm font-semibold text-white shadow-sm transition hover:bg-navyHover"
            >
                Lihat Riwayat Penjualan
            </a>
        </div>
    </div>
@endsection

@extends('layouts.app', ['menuAktif' => 'beranda'])

@section('title', 'Beranda Karyawan — SIAP')
@section('judulHeader', 'Beranda')

@section('content')
    <div class="space-y-4">
        {{-- Kartu Sapaan --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-xs">
            <h2 class="text-xl font-extrabold text-navy">Halo, {{ $namaDepan }}</h2>
            <p class="mt-0.5 text-sm text-navy/75">Semangat bekerja hari ini!</p>
        </section>

        {{-- Kartu Absensi Hari Ini --}}
        @php
            if (! $absensiHariIni) {
                $statusAbsensi = 'Belum Absen';
                $waktuAbsensi = 'Belum melakukan absen masuk hari ini';
                $sudahAbsen = false;
            } elseif ($absensiHariIni->jam_pulang) {
                $statusAbsensi = 'Sudah Pulang';
                $waktuAbsensi = 'Masuk '.substr($absensiHariIni->jam_masuk, 0, 5).' • Pulang '.substr($absensiHariIni->jam_pulang, 0, 5).' WITA';
                $sudahAbsen = true;
            } else {
                $statusAbsensi = 'Sudah Absen';
                $waktuAbsensi = substr($absensiHariIni->jam_masuk, 0, 5).' WITA';
                $sudahAbsen = true;
            }
        @endphp

        <section class="flex items-center justify-between gap-3 rounded-2xl bg-navy p-4 text-white shadow-sm">
            <div class="flex items-center gap-3.5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/15">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-white/80">Absensi Hari Ini</p>
                    <p class="text-lg font-bold leading-snug">{{ $statusAbsensi }}</p>
                    <p class="text-xs text-white/80">{{ $waktuAbsensi }}</p>
                </div>
            </div>

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-navy">
                @if ($sudahAbsen)
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                @else
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                @endif
            </div>
        </section>

        {{-- Kartu Sesi Live Aktif --}}
        <section class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-4">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                    <h3 class="text-sm font-bold text-slate-900">Sesi Live Aktif</h3>
                </div>

                @if ($sesiAktif)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#DCFCE7] px-2.5 py-1 text-xs font-semibold text-[#15803D]">
                        <span class="h-2 w-2 rounded-full bg-[#15803D]"></span>
                        Sedang Berlangsung
                    </span>
                @endif
            </div>

            @if ($sesiAktif)
                <div class="mt-3 rounded-xl bg-white p-4 shadow-xs">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-base font-bold text-slate-900">Sesi {{ $sesiAktif->urutan_sesi }}</p>
                            <p class="mt-0.5 text-sm text-slate-600">
                                {{ str_replace(':', '.', substr($sesiAktif->jam_mulai, 0, 5)) }} - {{ str_replace(':', '.', substr($sesiAktif->jam_selesai, 0, 5)) }} WITA
                            </p>
                        </div>
                        <a
                            href="{{ route('karyawan.penjualanCreate', ['sesi' => $sesiAktif->id_sesi]) }}"
                            class="inline-flex items-center gap-1.5 rounded-full bg-navy px-4 py-2 text-xs font-semibold text-white transition hover:bg-navyHover"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M8 5.14v14l11-7-11-7Z" />
                            </svg>
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @else
                <p class="mt-3 rounded-xl bg-white px-4 py-3 text-sm text-slate-500">
                    Belum ada sesi live aktif hari ini.
                </p>
            @endif
        </section>

        {{-- Ringkasan Penjualan Hari Ini --}}
        <section class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-4">
            <div class="flex items-center gap-2">
                <svg class="h-5 w-5 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                </svg>
                <h3 class="text-sm font-bold text-slate-900">Ringkasan Penjualan Hari Ini</h3>
            </div>

            <div class="mt-3 grid grid-cols-2 gap-3">
                <div class="flex flex-col items-center rounded-xl border border-slate-100 bg-white px-3 py-4 text-center shadow-xs">
                    <svg class="h-7 w-7 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <p class="mt-2 text-xs text-slate-600">Total Produk Terjual</p>
                    <p class="mt-1 text-lg font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($totalProdukTerjual, 0, ',', '.') }}
                    </p>
                </div>

                <div class="flex flex-col items-center rounded-xl border border-slate-100 bg-white px-3 py-4 text-center shadow-xs">
                    <svg class="h-7 w-7 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <p class="mt-2 text-xs text-slate-600">Total Nominal Penjualan</p>
                    <p class="mt-1 text-lg font-extrabold text-slate-900 tabular-nums">
                        Rp{{ number_format($totalNominalPenjualan, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </section>
    </div>
@endsection

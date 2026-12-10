@extends('layouts.app', ['menuAktif' => 'beranda'])

@section('title', 'Beranda Pemilik Usaha — SIAP')
@section('judulHeader', 'Beranda')

@section('content')
    <div class="space-y-4">
        {{-- Kartu Sapaan --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-xs">
            <h2 class="text-xl font-extrabold text-navy">Halo, Pemilik Usaha!</h2>
            <p class="mt-0.5 text-sm text-navy/75">Berikut ringkasan operasional usaha.</p>
        </section>

        {{-- Ringkasan Absensi Hari Ini --}}
        <section class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
            <div class="flex items-center gap-3.5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-softBlue text-navy">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-600">Ringkasan Absensi Hari Ini</p>
                    <p class="mt-0.5 text-xl font-extrabold text-slate-900 tabular-nums">
                        <span class="text-[#15803D]">{{ $karyawanHadirHariIni }}</span> / {{ $totalKaryawanAktif }}
                    </p>
                    <p class="text-xs text-slate-500">Karyawan Hadir</p>
                </div>
            </div>

            <span class="rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-bold text-[#15803D] tabular-nums">
                {{ $persenKehadiran }}%
            </span>
        </section>

        {{-- Total Penjualan Bulan Berjalan --}}
        <section class="flex items-center gap-3.5 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-softBlue text-navy">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-600">Total Penjualan</p>
                <p class="mt-0.5 text-xl font-extrabold text-slate-900 tabular-nums">
                    Rp{{ number_format($totalPenjualanBulanIni, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500">{{ $labelBulan }}</p>
            </div>
        </section>

        {{-- Total Stok & Stok Menipis --}}
        <div class="grid grid-cols-2 gap-3">
            <section class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-softBlue text-navy">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-slate-600">Total Stok</p>
                    <p class="text-lg font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($totalStok, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500">Unit</p>
                </div>
            </section>

            <section class="flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#DC2626]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-slate-600">Stok Menipis</p>
                    <p class="text-lg font-extrabold text-[#DC2626] tabular-nums">
                        {{ $jumlahStokMenipis }}
                    </p>
                    <p class="text-xs text-slate-500">Produk</p>
                </div>
            </section>
        </div>

        {{-- Kartu Peringatan Produk dengan Stok Menipis --}}
        <section class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-4">
            <div class="flex items-center gap-2">
                <svg class="h-5 w-5 text-[#DC2626]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
                <h3 class="text-sm font-bold text-slate-900">Produk dengan Stok Menipis</h3>
            </div>

            <div class="mt-3 divide-y divide-slate-200/80 rounded-xl bg-white px-4">
                @forelse ($produkStokMenipis as $produk)
                    <div class="flex items-center justify-between gap-3 py-3">
                        <span class="truncate text-sm font-medium text-slate-800">{{ $produk->nama_produk }}</span>
                        <span class="shrink-0 rounded-full bg-[#FEE2E2] px-2.5 py-0.5 text-xs font-semibold text-[#DC2626] tabular-nums">
                            {{ $produk->stok }} Unit
                        </span>
                    </div>
                @empty
                    <p class="py-4 text-center text-sm text-[#15803D]">
                        Semua produk aktif memiliki stok aman (&gt; 10 unit).
                    </p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

@extends('layouts.app', ['menuAktif' => 'beranda'])

@section('title', 'Beranda Admin — SIAP')
@section('judulHeader', 'Beranda')

@section('content')
    <div class="space-y-4">
        {{-- Kartu Sapaan --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-xs">
            <h2 class="text-xl font-extrabold text-navy">Halo, Admin</h2>
            <p class="mt-0.5 text-sm text-navy/75">Kelola kegiatan operasional!</p>
        </section>

        {{-- Ringkasan Hari Ini --}}
        <section class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-4">
            <h3 class="text-sm font-bold text-slate-900">Ringkasan Hari Ini</h3>

            <div class="mt-3 grid grid-cols-2 gap-3">
                {{-- Karyawan Hadir --}}
                <div class="relative flex flex-col items-center rounded-xl border border-slate-100 bg-white px-3 py-4 text-center shadow-xs">
                    <span class="absolute top-3 right-3 rounded-full bg-[#DCFCE7] px-2 py-0.5 text-[11px] font-bold text-[#15803D] tabular-nums">
                        {{ $persenKehadiran }}%
                    </span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-softBlue text-navy">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" />
                        </svg>
                    </div>
                    <p class="mt-2.5 text-xs text-slate-600">Karyawan Hadir Hari Ini</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-900 tabular-nums">
                        <span class="text-[#15803D]">{{ $karyawanHadirHariIni }}</span> / {{ $totalKaryawanAktif }} Karyawan
                    </p>
                </div>

                {{-- Jumlah Produk --}}
                <div class="flex flex-col items-center rounded-xl border border-slate-100 bg-white px-3 py-4 text-center shadow-xs">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-softBlue text-navy">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                    </div>
                    <p class="mt-2.5 text-xs text-slate-600">Jumlah Produk</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($jumlahProduk, 0, ',', '.') }} Produk
                    </p>
                </div>

                {{-- Stok Tersedia --}}
                <div class="flex flex-col items-center rounded-xl border border-slate-100 bg-white px-3 py-4 text-center shadow-xs">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-softBlue text-navy">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                    </div>
                    <p class="mt-2.5 text-xs text-slate-600">Stok Tersedia</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($stokTersedia, 0, ',', '.') }} Item
                    </p>
                </div>

                {{-- Total Penjualan Hari Ini --}}
                <div class="flex flex-col items-center rounded-xl border border-slate-100 bg-white px-3 py-4 text-center shadow-xs">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-softBlue text-navy">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33" />
                        </svg>
                    </div>
                    <p class="mt-2.5 text-xs text-slate-600">Total Penjualan Hari Ini</p>
                    <p class="mt-1 text-sm font-extrabold text-slate-900 tabular-nums">
                        Rp{{ number_format($totalPenjualanHariIni, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </section>

        {{-- Aktivitas Terbaru --}}
        <section>
            <div class="mb-2.5 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Aktivitas Terbaru</h3>
                <a href="{{ route('admin.penjualan') }}" class="text-xs font-semibold text-navy hover:underline">Lihat Semua &rsaquo;</a>
            </div>

            <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                @forelse ($aktivitasTerbaru as $aktivitas)
                    <div class="flex items-center justify-between gap-3 px-4 py-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($aktivitas['jenis'] === 'penjualan')
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#DCFCE7] text-[#15803D]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                    </svg>
                                </div>
                            @elseif ($aktivitas['jenis'] === 'kurang')
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#DC2626]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </div>
                            @else
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-softBlue text-navy">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25" />
                                    </svg>
                                </div>
                            @endif

                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $aktivitas['judul'] }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $aktivitas['keterangan'] }}</p>
                            </div>
                        </div>

                        <span class="shrink-0 text-xs font-medium text-slate-500 tabular-nums">{{ $aktivitas['jam'] }}</span>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-sm text-slate-500">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

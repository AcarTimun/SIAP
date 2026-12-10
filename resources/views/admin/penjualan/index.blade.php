@extends('layouts.app', ['menuAktif' => 'penjualan'])

@section('title', 'Pantau Penjualan — SIAP')

@section('header')
    <header class="rounded-b-3xl bg-navy px-5 pt-6 pb-6 text-white shadow-xs">
        <div class="flex items-center gap-3">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Penjualan</h1>
        </div>
    </header>
@endsection

@section('content')
    <div class="mt-4 space-y-4">
        {{-- Filter Karyawan & Periode --}}
        <form method="GET" action="{{ route('admin.penjualan') }}" class="grid grid-cols-2 gap-2.5">
            <label for="filterKaryawanPenjualan" class="sr-only">Filter Karyawan</label>
            <select
                id="filterKaryawanPenjualan"
                name="karyawan"
                onchange="this.form.submit()"
                class="h-11 w-full cursor-pointer rounded-2xl border border-slate-200/80 bg-[#EFEFEF] px-3 text-xs font-bold text-slate-900 focus:border-navy focus:outline-none"
            >
                <option value="">Semua Karyawan</option>
                @foreach ($daftarKaryawan as $karyawan)
                    <option value="{{ $karyawan->id_user }}" @selected($karyawanDipilih === $karyawan->id_user)>
                        {{ $karyawan->nama }}
                    </option>
                @endforeach
            </select>

            <label for="filterPeriodePenjualan" class="sr-only">Filter Periode</label>
            <select
                id="filterPeriodePenjualan"
                name="periode"
                onchange="this.form.submit()"
                class="h-11 w-full cursor-pointer rounded-2xl border border-slate-200/80 bg-[#EFEFEF] px-3 text-xs font-bold text-slate-900 focus:border-navy focus:outline-none"
            >
                @foreach ($daftarPeriode as $nilai => $label)
                    <option value="{{ $nilai }}" @selected($periodeAktif === $nilai)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </form>

        {{-- Daftar Penjualan --}}
        <div class="space-y-3">
            @forelse ($daftarTransaksi as $transaksi)
                <article class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-extrabold text-slate-900">{{ $transaksi['namaKaryawan'] }}</p>
                        <p class="mt-0.5 text-xs font-semibold text-slate-700">Sesi {{ $transaksi['urutanSesi'] }}</p>
                        <p class="mt-0.5 text-xs text-slate-500 tabular-nums">
                            {{ $transaksi['tanggalSingkat'] }} &bull; {{ number_format($transaksi['totalItem'], 0, ',', '.') }} Item
                        </p>
                    </div>

                    <div class="shrink-0 text-right">
                        <p class="text-sm font-extrabold text-slate-900 tabular-nums">
                            Rp{{ number_format($transaksi['totalNominal'], 0, ',', '.') }}
                        </p>
                        <a
                            href="{{ route('admin.penjualanDetail', ['sesi' => $transaksi['idSesi'], 'user' => $transaksi['idUser']]) }}"
                            class="mt-2 inline-flex items-center justify-center rounded-lg border border-navy px-3.5 py-1 text-xs font-bold text-navy transition hover:bg-softBlueLight"
                        >
                            Detail
                        </a>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-6 text-center">
                    <p class="text-sm font-semibold text-slate-700">Belum ada data penjualan pada filter ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

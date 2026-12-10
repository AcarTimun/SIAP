@extends('layouts.app', ['menuAktif' => 'penjualan'])

@section('title', 'Riwayat Penjualan — SIAP')

@section('header')
    <header class="bg-navy text-white">
        <div class="flex items-center gap-3 px-5 pt-6 pb-4">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Penjualan</h1>
        </div>

        <div class="grid grid-cols-2 px-2 pt-1 text-center text-sm font-semibold">
            <a href="{{ route('karyawan.penjualanCreate') }}" class="rounded-t-xl px-3 py-2.5 text-white/90 transition hover:text-white">
                Pencatatan Penjualan
            </a>
            <a href="{{ route('karyawan.penjualanRiwayat') }}" class="rounded-t-xl bg-white px-3 py-2.5 text-navy">
                Riwayat Penjualan
            </a>
        </div>
    </header>
@endsection

@section('content')
    <div class="mt-4 space-y-4">
        {{-- Filter Periode --}}
        <form method="GET" action="{{ route('karyawan.penjualanRiwayat') }}">
            <label for="filterPeriode" class="sr-only">Pilih Periode</label>
            <select
                id="filterPeriode"
                name="periode"
                onchange="this.form.submit()"
                class="w-full cursor-pointer rounded-2xl border border-slate-200/80 bg-[#EFEFEF] px-4 py-3 text-sm font-bold text-slate-900 shadow-xs focus:border-navy focus:outline-none"
            >
                @foreach ($daftarPeriode as $nilai => $label)
                    <option value="{{ $nilai }}" @selected($periodeAktif === $nilai)>
                        Periode: {{ $label }}
                    </option>
                @endforeach
            </select>
        </form>

        {{-- Daftar Riwayat Penjualan --}}
        <div class="space-y-3">
            @forelse ($riwayatTransaksi as $transaksi)
                <article class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900">{{ $transaksi['tanggalLabel'] }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $transaksi['jamLabel'] }}</p>
                        </div>

                        <div class="text-center">
                            <p class="text-sm font-bold text-slate-900">Sesi {{ $transaksi['urutanSesi'] }}</p>
                            <p class="mt-0.5 text-xs text-slate-500 tabular-nums">
                                {{ number_format($transaksi['totalProduk'], 0, ',', '.') }} Produk
                            </p>
                        </div>

                        <div class="text-right">
                            <p class="text-sm font-extrabold text-slate-900 tabular-nums">
                                Rp{{ number_format($transaksi['totalNominal'], 0, ',', '.') }}
                            </p>
                            <a
                                href="{{ route('karyawan.penjualanDetail', $transaksi['idSesi']) }}"
                                class="mt-2 inline-flex items-center justify-center rounded-lg border border-navy px-3.5 py-1 text-xs font-bold text-navy transition hover:bg-softBlueLight"
                            >
                                Detail
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-6 text-center">
                    <p class="text-sm font-semibold text-slate-700">Belum ada riwayat penjualan pada periode ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

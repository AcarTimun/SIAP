@extends('layouts.app', ['menuAktif' => 'laporan'])

@section('title', 'Laporan — SIAP')

@section('header')
    <header class="bg-navy text-white">
        <div class="flex items-center gap-3 px-5 pt-6 pb-4">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Laporan</h1>
        </div>

        <div class="grid grid-cols-3 px-2 pt-1 text-center text-sm font-semibold">
            <a
                href="{{ route($routeLaporan, ['tab' => 'penjualan', 'periode' => $periodeAktif]) }}"
                class="rounded-t-xl px-2 py-2.5 transition {{ $tabAktif === 'penjualan' ? 'bg-white text-navy' : 'text-white/90 hover:text-white' }}"
            >
                Penjualan
            </a>
            <a
                href="{{ route($routeLaporan, ['tab' => 'absensi', 'periode' => $periodeAktif]) }}"
                class="rounded-t-xl px-2 py-2.5 transition {{ $tabAktif === 'absensi' ? 'bg-white text-navy' : 'text-white/90 hover:text-white' }}"
            >
                Absensi
            </a>
            <a
                href="{{ route($routeLaporan, ['tab' => 'stok', 'periode' => $periodeAktif]) }}"
                class="rounded-t-xl px-2 py-2.5 transition {{ $tabAktif === 'stok' ? 'bg-white text-navy' : 'text-white/90 hover:text-white' }}"
            >
                Stok
            </a>
        </div>
    </header>
@endsection

@section('content')
    <div class="mt-4 space-y-4">
        {{-- Filter Periode --}}
        <form method="GET" action="{{ route($routeLaporan) }}">
            <input type="hidden" name="tab" value="{{ $tabAktif }}">
            <label for="filterPeriodeLaporan" class="sr-only">Pilih Periode Laporan</label>
            <select
                id="filterPeriodeLaporan"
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

        {{-- TAB PENJUALAN --}}
        @if ($tabAktif === 'penjualan')
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Total Penjualan</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                        Rp{{ number_format($data['totalPenjualan'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Total Terjual</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($data['totalTerjual'], 0, ',', '.') }} Unit
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Jumlah Sesi Live</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($data['jumlahSesiLive'], 0, ',', '.') }} Sesi
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Total Transaksi</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($data['totalTransaksi'], 0, ',', '.') }} Transaksi
                    </p>
                </div>
            </div>

            <section>
                <h2 class="mb-2 text-sm font-extrabold text-slate-900">Rincian Penjualan Per Sesi</h2>
                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#E5E7EB] text-navy">
                            <tr>
                                <th class="px-3 py-2.5 font-bold">Sesi Live</th>
                                <th class="px-3 py-2.5 text-center font-bold">Produk Terjual</th>
                                <th class="px-3 py-2.5 text-right font-bold">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($data['rincianSesi'] as $row)
                                <tr>
                                    <td class="px-3 py-2.5 font-semibold text-navy">
                                        Sesi {{ $row['urutanSesi'] }}
                                        <span class="block text-[10px] font-normal text-slate-500">{{ $row['tanggalSingkat'] }}</span>
                                    </td>
                                    <td class="px-3 py-2.5 text-center font-medium text-navy tabular-nums">
                                        {{ number_format($row['produkTerjual'], 0, ',', '.') }} Unit
                                    </td>
                                    <td class="px-3 py-2.5 text-right font-semibold text-navy tabular-nums">
                                        Rp{{ number_format($row['total'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-3 py-5 text-center text-slate-500">
                                        Belum ada sesi live pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($data['rincianSesi']->isNotEmpty())
                            <tfoot class="border-t-2 border-slate-200 bg-slate-50 font-extrabold text-navy">
                                <tr>
                                    <td class="px-3 py-2.5">Total</td>
                                    <td class="px-3 py-2.5 text-center tabular-nums">
                                        {{ number_format($data['totalTerjual'], 0, ',', '.') }} Unit
                                    </td>
                                    <td class="px-3 py-2.5 text-right tabular-nums">
                                        Rp{{ number_format($data['totalPenjualan'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </section>

        {{-- TAB ABSENSI --}}
        @elseif ($tabAktif === 'absensi')
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Jumlah Karyawan</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($data['jumlahKaryawan'], 0, ',', '.') }} Orang
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Total Hadir</p>
                    <p class="mt-1 text-base font-extrabold text-[#15803D] tabular-nums">
                        {{ number_format($data['totalHadir'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Tidak Hadir</p>
                    <p class="mt-1 text-base font-extrabold text-[#DC2626] tabular-nums">
                        {{ number_format($data['tidakHadir'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Total Terlambat</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($data['totalTerlambat'], 0, ',', '.') }}
                    </p>
                </div>
            </div>

            @php
                $daftarAbsensiTampil = $tampilSemua ? $data['rincianAbsensi'] : $data['rincianAbsensi']->take(5);
                $adaAbsensiLain = ! $tampilSemua && $data['rincianAbsensi']->count() > 5;
            @endphp

            <section>
                <h2 class="mb-2 text-sm font-extrabold text-slate-900">Rincian Absensi Karyawan</h2>
                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#E5E7EB] text-navy">
                            <tr>
                                <th class="px-3 py-2.5 font-bold">Nama</th>
                                <th class="px-2 py-2.5 text-center font-bold">Tanggal</th>
                                <th class="px-2 py-2.5 text-center font-bold">Masuk</th>
                                <th class="px-2 py-2.5 text-center font-bold">Pulang</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($daftarAbsensiTampil as $row)
                                <tr>
                                    <td class="px-3 py-2.5 font-semibold text-navy">
                                        {{ $row->user?->nama ?? '-' }}
                                    </td>
                                    <td class="px-2 py-2.5 text-center text-slate-700 tabular-nums">
                                        {{ \Illuminate\Support\Carbon::parse($row->tanggal)->format('d/m') }}
                                    </td>
                                    <td class="px-2 py-2.5 text-center font-medium tabular-nums {{ $row->status_kehadiran === 'terlambat' ? 'text-[#DC2626]' : 'text-slate-800' }}">
                                        {{ substr($row->jam_masuk, 0, 5) }}
                                    </td>
                                    <td class="px-2 py-2.5 text-center text-slate-700 tabular-nums">
                                        {{ $row->jam_pulang ? substr($row->jam_pulang, 0, 5) : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-3 py-5 text-center text-slate-500">
                                        Belum ada data absensi pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if ($adaAbsensiLain)
                        <div class="border-t border-slate-100 bg-slate-50 px-3 py-2.5">
                            <a
                                href="{{ route($routeLaporan, ['tab' => 'absensi', 'periode' => $periodeAktif, 'semua' => 1]) }}"
                                class="text-xs font-bold text-navy hover:underline"
                            >
                                Lihat Selengkapnya &rsaquo;
                            </a>
                        </div>
                    @elseif ($tampilSemua && $data['rincianAbsensi']->count() > 5)
                        <div class="border-t border-slate-100 bg-slate-50 px-3 py-2.5">
                            <a
                                href="{{ route($routeLaporan, ['tab' => 'absensi', 'periode' => $periodeAktif]) }}"
                                class="text-xs font-bold text-navy hover:underline"
                            >
                                Tampilkan Ringkas
                            </a>
                        </div>
                    @endif
                </div>
            </section>

        {{-- TAB STOK --}}
        @else
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Jumlah Produk</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($data['jumlahProduk'], 0, ',', '.') }} Produk
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Total Stok Akhir</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($data['totalStokAkhir'], 0, ',', '.') }} Item
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Total Barang Masuk</p>
                    <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                        {{ number_format($data['totalBarangMasuk'], 0, ',', '.') }} Item
                    </p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-xs">
                    <p class="text-xs text-slate-500">Stok Menipis</p>
                    <p class="mt-1 text-base font-extrabold text-[#DC2626] tabular-nums">
                        {{ number_format($data['jumlahStokMenipis'], 0, ',', '.') }} Produk
                    </p>
                </div>
            </div>

            @php
                $daftarStokTampil = $tampilSemua ? $data['rincianStok'] : $data['rincianStok']->take(5);
                $adaStokLain = ! $tampilSemua && $data['rincianStok']->count() > 5;
            @endphp

            <section>
                <h2 class="mb-2 text-sm font-extrabold text-slate-900">Rincian Stok Barang</h2>
                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#E5E7EB] text-navy">
                            <tr>
                                <th class="px-3 py-2.5 font-bold">Nama Produk</th>
                                <th class="px-1.5 py-2.5 text-right font-bold">Awal</th>
                                <th class="px-1.5 py-2.5 text-right font-bold">Masuk</th>
                                <th class="px-1.5 py-2.5 text-right font-bold">Terjual</th>
                                <th class="px-2.5 py-2.5 text-right font-bold">Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($daftarStokTampil as $row)
                                <tr>
                                    <td class="px-3 py-2.5 font-semibold text-navy">{{ $row['namaProduk'] }}</td>
                                    <td class="px-1.5 py-2.5 text-right text-slate-700 tabular-nums">{{ number_format($row['stokAwal'], 0, ',', '.') }}</td>
                                    <td class="px-1.5 py-2.5 text-right text-[#15803D] tabular-nums">{{ number_format($row['masuk'], 0, ',', '.') }}</td>
                                    <td class="px-1.5 py-2.5 text-right text-slate-700 tabular-nums">{{ number_format($row['terjual'], 0, ',', '.') }}</td>
                                    <td class="px-2.5 py-2.5 text-right font-bold tabular-nums {{ $row['stokAkhir'] <= 10 ? 'text-[#DC2626]' : 'text-navy' }}">
                                        {{ number_format($row['stokAkhir'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-5 text-center text-slate-500">
                                        Belum ada data produk aktif.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if ($adaStokLain)
                        <div class="border-t border-slate-100 bg-slate-50 px-3 py-2.5">
                            <a
                                href="{{ route($routeLaporan, ['tab' => 'stok', 'periode' => $periodeAktif, 'semua' => 1]) }}"
                                class="text-xs font-bold text-navy hover:underline"
                            >
                                Lihat Selengkapnya &rsaquo;
                            </a>
                        </div>
                    @elseif ($tampilSemua && $data['rincianStok']->count() > 5)
                        <div class="border-t border-slate-100 bg-slate-50 px-3 py-2.5">
                            <a
                                href="{{ route($routeLaporan, ['tab' => 'stok', 'periode' => $periodeAktif]) }}"
                                class="text-xs font-bold text-navy hover:underline"
                            >
                                Tampilkan Ringkas
                            </a>
                        </div>
                    @endif
                </div>
            </section>

            {{-- Kartu Peringatan Produk dengan Stok Menipis --}}
            <section class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-4">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-[#DC2626]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                    <h3 class="text-sm font-bold text-slate-900">Produk dengan Stok Menipis</h3>
                </div>

                <div class="mt-3 divide-y divide-slate-200/80 rounded-xl bg-white px-4">
                    @forelse ($data['produkStokMenipis'] as $produk)
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <span class="truncate text-sm font-medium text-slate-800">{{ $produk->nama_produk }}</span>
                            <span class="shrink-0 rounded-full bg-[#FEE2E2] px-2.5 py-0.5 text-xs font-semibold text-[#DC2626] tabular-nums">
                                {{ $produk->stok }} Unit
                            </span>
                        </div>
                    @empty
                        <p class="py-3 text-center text-xs font-medium text-[#15803D]">
                            Semua produk aktif memiliki stok aman (&gt; 10 unit).
                        </p>
                    @endforelse
                </div>
            </section>
        @endif

        {{-- Tombol Unduh Laporan (Khusus Admin — Read-Only untuk Pemilik Usaha) --}}
        @if ($bisaEkspor)
            <div class="pt-1">
                <a
                    id="tombolUnduhLaporan"
                    href="{{ route('admin.laporanExport', ['tab' => $tabAktif, 'periode' => $periodeAktif]) }}"
                    class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-navy text-sm font-semibold text-white shadow-sm transition hover:bg-navyHover"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    Unduh Laporan
                </a>
            </div>
        @endif
    </div>
@endsection

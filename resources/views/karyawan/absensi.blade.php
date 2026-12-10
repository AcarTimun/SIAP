@extends('layouts.app', ['menuAktif' => 'absensi'])

@section('title', 'Absensi — SIAP')

@section('header')
    <header class="rounded-b-3xl bg-navy px-5 pt-6 pb-7 text-white shadow-xs">
        <div class="flex items-center gap-3">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Absensi</h1>
        </div>
    </header>
@endsection

@section('content')
    @php
        $bisaCheckIn = ! $absensiHariIni;
        $bisaCheckOut = $absensiHariIni && $absensiHariIni->jam_pulang === null;

        if (! $absensiHariIni) {
            $statusJudul = 'Belum Absen';
            $statusSubjudul = 'Silakan lakukan absen masuk hari ini';
            $statusBadgeTeks = 'Belum';
            $statusBadgeKelas = 'bg-[#FEE2E2] text-[#DC2626]';
        } elseif ($absensiHariIni->jam_pulang) {
            $statusJudul = 'Sudah Absen Pulang';
            $statusSubjudul = 'Masuk '.substr($absensiHariIni->jam_masuk, 0, 5).' • Pulang '.substr($absensiHariIni->jam_pulang, 0, 5).' WITA';
            $statusBadgeTeks = 'Selesai';
            $statusBadgeKelas = 'bg-[#DBEAFE] text-[#1D4ED8]';
        } else {
            $statusJudul = 'Sudah Absen Masuk';
            $statusSubjudul = substr($absensiHariIni->jam_masuk, 0, 5).' WITA ('.ucfirst($absensiHariIni->status_kehadiran).')';
            $statusBadgeTeks = 'Aktif';
            $statusBadgeKelas = 'bg-[#DCFCE7] text-[#15803D]';
        }
    @endphp

    <div class="mt-3 space-y-4">
        {{-- Kartu Jam Real-Time WITA --}}
        <section
            x-data="{
                jamWita: @js($jamAwalWita),
                mulaiJam() {
                    const formatJam = () => new Intl.DateTimeFormat('en-GB', {
                        timeZone: 'Asia/Makassar',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false,
                    }).format(new Date());
                    this.jamWita = formatJam();
                    setInterval(() => { this.jamWita = formatJam(); }, 1000);
                }
            }"
            x-init="mulaiJam()"
            class="flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-4 shadow-xs"
        >
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-softBlue text-navy">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-800">{{ $tanggalHariIniLabel }}</p>
                <p id="jamLiveWita" x-text="jamWita" class="mt-0.5 text-3xl font-extrabold tracking-tight text-slate-900 tabular-nums">
                    {{ $jamAwalWita }}
                </p>
                <p class="text-xs text-slate-500">Waktu saat ini (WITA)</p>
            </div>
        </section>

        {{-- Kartu Status Absensi --}}
        <section class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-4">
            <div class="flex items-center gap-2">
                <svg class="h-5 w-5 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                </svg>
                <h2 class="text-sm font-bold text-slate-900">Status Absensi</h2>
            </div>

            <div class="mt-3 flex items-center justify-between gap-3 rounded-xl bg-white p-3.5 shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $absensiHariIni ? 'bg-navy text-white' : 'bg-slate-200 text-slate-500' }}">
                        @if ($absensiHariIni)
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        @else
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-slate-900">{{ $statusJudul }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $statusSubjudul }}</p>
                    </div>
                </div>

                <span class="inline-flex shrink-0 items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusBadgeKelas }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                    {{ $statusBadgeTeks }}
                </span>
            </div>
        </section>

        {{-- Tombol Absen Masuk & Pulang --}}
        <div class="grid grid-cols-2 gap-3">
            <form method="POST" action="{{ route('karyawan.absensiMasuk') }}">
                @csrf
                <button
                    type="submit"
                    id="tombolAbsenMasuk"
                    @disabled(! $bisaCheckIn)
                    class="flex w-full flex-col items-center justify-center gap-1.5 rounded-2xl px-4 py-4 text-sm font-semibold shadow-xs transition {{ $bisaCheckIn ? 'cursor-pointer bg-navy text-white hover:bg-navyHover active:scale-[0.99]' : 'cursor-not-allowed bg-[#E5E7EB] text-slate-400' }}"
                >
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                    <span>Absen Masuk</span>
                </button>
            </form>

            <form method="POST" action="{{ route('karyawan.absensiPulang') }}">
                @csrf
                <button
                    type="submit"
                    id="tombolAbsenPulang"
                    @disabled(! $bisaCheckOut)
                    class="flex w-full flex-col items-center justify-center gap-1.5 rounded-2xl px-4 py-4 text-sm font-semibold shadow-xs transition {{ $bisaCheckOut ? 'cursor-pointer bg-navy text-white hover:bg-navyHover active:scale-[0.99]' : 'cursor-not-allowed bg-[#E5E7EB] text-slate-400' }}"
                >
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    <span>Absen Pulang</span>
                </button>
            </form>
        </div>

        {{-- Riwayat Absensi --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-slate-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <h2 class="text-sm font-bold text-slate-900">Riwayat Absensi</h2>
                </div>

                @if ($adaRiwayatLain)
                    <a href="{{ route('karyawan.absensi', ['semua' => 1]) }}" class="text-xs font-semibold text-navy hover:underline">
                        Lihat Semua &rsaquo;
                    </a>
                @elseif ($tampilSemua)
                    <a href="{{ route('karyawan.absensi') }}" class="text-xs font-semibold text-navy hover:underline">
                        Tampilkan Ringkas
                    </a>
                @endif
            </div>

            <div class="mt-3 divide-y divide-slate-100">
                @forelse ($riwayatEvent as $event)
                    <div class="flex items-center justify-between gap-3 py-3 first:pt-1 last:pb-1">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-softBlue text-navy">
                                @if ($event['jenis'] === 'pulang')
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>
                                @else
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                    </svg>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $event['judul'] }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $event['tanggalLabel'] }} | {{ $event['jamLabel'] }}</p>
                            </div>
                        </div>

                        @if ($event['jenis'] === 'pulang')
                            <span class="shrink-0 rounded-full bg-[#DBEAFE] px-2.5 py-0.5 text-xs font-semibold text-[#1D4ED8]">
                                {{ $event['badge'] }}
                            </span>
                        @elseif (! empty($event['terlambat']))
                            <span class="shrink-0 rounded-full bg-[#FEE2E2] px-2.5 py-0.5 text-xs font-semibold text-[#DC2626]">
                                {{ $event['badge'] }}
                            </span>
                        @else
                            <span class="shrink-0 rounded-full bg-[#DCFCE7] px-2.5 py-0.5 text-xs font-semibold text-[#15803D]">
                                {{ $event['badge'] }}
                            </span>
                        @endif
                    </div>
                @empty
                    <p class="py-4 text-center text-sm text-slate-500">Belum ada riwayat absensi.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

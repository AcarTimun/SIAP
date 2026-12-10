@extends('layouts.app', ['menuAktif' => 'karyawan'])

@section('title', 'Absensi Karyawan — SIAP')

@section('header')
    <header class="bg-navy text-white">
        <div class="flex items-center gap-3 px-5 pt-6 pb-4">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Karyawan</h1>
        </div>

        <div class="grid grid-cols-2 px-2 pt-1 text-center text-sm font-semibold">
            <a href="{{ route('admin.karyawan') }}" class="rounded-t-xl px-3 py-2.5 text-white/90 transition hover:text-white">
                Data Karyawan
            </a>
            <a href="{{ route('admin.karyawanAbsensi') }}" class="rounded-t-xl bg-white px-3 py-2.5 text-navy">
                Absensi Karyawan
            </a>
        </div>
    </header>
@endsection

@section('content')
    <div class="mt-4 space-y-4">
        {{-- Picker Tanggal --}}
        <form method="GET" action="{{ route('admin.karyawanAbsensi') }}" class="flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 shadow-xs">
            <svg class="h-5 w-5 shrink-0 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <label for="filterTanggalAbsensi" class="sr-only">Pilih Tanggal</label>
            <input
                id="filterTanggalAbsensi"
                type="date"
                name="tanggal"
                value="{{ $tanggal }}"
                onchange="this.form.submit()"
                class="w-full bg-transparent text-sm font-bold text-slate-900 focus:outline-none"
            >
        </form>

        <p class="text-xs font-medium text-slate-500">Menampilkan kehadiran tanggal <strong class="text-slate-800">{{ $tanggalLabel }}</strong></p>

        {{-- Daftar Absensi --}}
        <section class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-3">
            <div class="grid grid-cols-[1.4fr_0.7fr_0.7fr_0.7fr] gap-2 px-2 pb-2 text-xs font-bold text-navy">
                <span>Nama</span>
                <span class="text-center">Tanggal</span>
                <span class="text-center">Masuk</span>
                <span class="text-center">Pulang</span>
            </div>

            <div class="space-y-2">
                @forelse ($daftarAbsensi as $absen)
                    <div class="grid grid-cols-[1.4fr_0.7fr_0.7fr_0.7fr] items-center gap-2 rounded-xl bg-white px-3 py-3 text-xs shadow-xs">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-navy">{{ $absen->user?->nama ?? '-' }}</p>
                            <span class="inline-block rounded-full px-1.5 py-0.5 text-[10px] font-semibold {{ $absen->status_kehadiran === 'terlambat' ? 'bg-[#FEE2E2] text-[#DC2626]' : 'bg-[#DCFCE7] text-[#15803D]' }}">
                                {{ ucfirst($absen->status_kehadiran) }}
                            </span>
                        </div>
                        <span class="text-center font-medium text-slate-700 tabular-nums">
                            {{ \Illuminate\Support\Carbon::parse($absen->tanggal)->format('d/m') }}
                        </span>
                        <span class="text-center font-semibold text-slate-900 tabular-nums">
                            {{ substr($absen->jam_masuk, 0, 5) }}
                        </span>
                        <span class="text-center font-semibold text-slate-700 tabular-nums">
                            {{ $absen->jam_pulang ? substr($absen->jam_pulang, 0, 5) : '-' }}
                        </span>
                    </div>
                @empty
                    <p class="rounded-xl bg-white px-4 py-6 text-center text-sm text-slate-500">
                        Belum ada data absensi pada tanggal ini.
                    </p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

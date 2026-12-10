@extends('layouts.app', ['menuAktif' => 'sesiLive'])

@section('title', 'Pilih Sesi Live — SIAP')

@section('header')
    <header class="rounded-b-3xl bg-navy px-5 pt-6 pb-8 text-white shadow-xs">
        <div class="flex items-center gap-3">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Sesi Live</h1>
        </div>
        <p class="mt-4 text-base font-semibold text-white/95">Pilih Sesi Live Aktif</p>
    </header>
@endsection

@section('content')
    <div class="mt-4">
        @if ($daftarSesi->isNotEmpty())
            <form
                method="GET"
                action="{{ route('karyawan.penjualanCreate') }}"
                x-data="{ sesiDipilih: {{ (int) $daftarSesi->first()->id_sesi }} }"
                class="space-y-3.5"
            >
                @foreach ($daftarSesi as $sesi)
                    <label
                        @click="sesiDipilih = {{ (int) $sesi->id_sesi }}"
                        :class="sesiDipilih === {{ (int) $sesi->id_sesi }}
                            ? 'border-2 border-[#60A5FA] bg-softBlueLight shadow-sm'
                            : 'border border-slate-200/80 bg-white shadow-xs hover:border-slate-300'"
                        class="flex cursor-pointer items-center justify-between gap-3 rounded-2xl p-4 transition"
                    >
                        <input
                            type="radio"
                            name="sesi"
                            value="{{ $sesi->id_sesi }}"
                            x-model.number="sesiDipilih"
                            class="sr-only"
                        >

                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full" :class="sesiDipilih === {{ (int) $sesi->id_sesi }} ? 'bg-softBlue text-navy' : 'bg-navy text-white'">
                                @if ($loop->first)
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                    </svg>
                                @else
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-base font-bold text-slate-900">Sesi {{ $sesi->urutan_sesi }}</span>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#DCFCE7] px-2 py-0.5 text-[11px] font-semibold text-[#15803D]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#15803D]"></span>
                                        Sedang Berlangsung
                                    </span>
                                </div>
                                <p class="mt-0.5 text-sm text-slate-600">
                                    {{ str_replace(':', '.', substr($sesi->jam_mulai, 0, 5)) }} - {{ str_replace(':', '.', substr($sesi->jam_selesai, 0, 5)) }} WITA
                                </p>
                            </div>
                        </div>

                        <span
                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border-2 transition"
                            :class="sesiDipilih === {{ (int) $sesi->id_sesi }} ? 'border-navy' : 'border-slate-300'"
                        >
                            <span
                                class="h-3 w-3 rounded-full bg-navy transition"
                                x-show="sesiDipilih === {{ (int) $sesi->id_sesi }}"
                            ></span>
                        </span>
                    </label>
                @endforeach

                <button
                    type="submit"
                    id="tombolPilihSesi"
                    class="mt-4 flex h-12 w-full cursor-pointer items-center justify-center rounded-xl bg-navy text-sm font-semibold text-white shadow-sm transition hover:bg-navyHover active:scale-[0.99]"
                >
                    Pilih Sesi
                </button>
            </form>
        @else
            <div class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-6 text-center">
                <p class="text-sm font-semibold text-slate-800">Belum ada sesi live aktif hari ini.</p>
                <p class="mt-1 text-xs text-slate-500">Hubungi Admin untuk menjadwalkan sesi live hari ini.</p>
            </div>
        @endif
    </div>
@endsection

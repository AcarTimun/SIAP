@extends('layouts.guest')

@section('title', 'Akses Ditolak — SIAP')

@section('content')
    @php
        $userAktif = auth()->user();
        $tujuanUtama = ($userAktif && $userAktif->isAktif())
            ? route($userAktif->berandaRoute())
            : route('login');
        $labelUtama = ($userAktif && $userAktif->isAktif())
            ? 'Kembali ke Beranda'
            : 'Kembali ke Login';
        $pesanError = isset($exception) && $exception->getMessage() !== ''
            ? $exception->getMessage()
            : 'Anda tidak memiliki akses ke halaman ini.';
    @endphp

    <div class="flex flex-1 flex-col items-center justify-center px-6 py-10 text-center">
        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-[#FEE2E2] text-[#DC2626]">
            <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
        </div>

        <span class="mt-5 rounded-full bg-[#FEE2E2] px-3 py-1 text-xs font-bold text-[#DC2626]">
            Error 403
        </span>

        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-navy">Akses Ditolak</h1>
        <p class="mt-2 max-w-xs text-sm text-slate-600">
            {{ $pesanError }}
        </p>

        <div class="mt-8 w-full space-y-3">
            <a
                id="tombolKembaliUtama"
                href="{{ $tujuanUtama }}"
                class="flex h-12 w-full items-center justify-center rounded-xl bg-navy text-sm font-semibold text-white shadow-sm transition hover:bg-navyHover"
            >
                {{ $labelUtama }}
            </a>

            @if ($userAktif && $userAktif->isAktif())
                <button
                    type="button"
                    id="tombolHalamanSebelumnya"
                    onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ $tujuanUtama }}'; }"
                    class="flex h-12 w-full cursor-pointer items-center justify-center rounded-xl border border-navy/30 bg-white text-sm font-bold text-navy transition hover:bg-softBlueLight"
                >
                    Halaman Sebelumnya
                </button>
            @endif
        </div>
    </div>
@endsection

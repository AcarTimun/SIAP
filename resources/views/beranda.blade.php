@extends('layouts.guest')

@section('title', 'Beranda — SIAP')

@section('content')
    <header class="flex items-center justify-between bg-navy px-5 py-4 text-white">
        <span class="text-lg font-bold tracking-tight">SIAP</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="cursor-pointer rounded-lg bg-white/15 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-white/25"
            >
                Logout
            </button>
        </form>
    </header>

    <div class="flex flex-1 flex-col gap-4 p-5">
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <p class="text-xs font-medium text-slate-500">Login berhasil</p>
            <h1 class="mt-1 text-xl font-bold text-navy">Halo, {{ $user->nama }}</h1>
            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                <span class="rounded-full bg-[#DCFCE7] px-2.5 py-1 font-semibold text-[#15803D]">
                    {{ str_replace('_', ' ', ucfirst($user->role)) }}
                </span>
                <span class="text-slate-600">{{ '@' . $user->username }}</span>
            </div>
        </div>
    </div>
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIAP')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    @php
        $userAktif = auth()->user();
        $roleAktif = $userAktif?->role;
        $labelRole = match ($roleAktif) {
            'admin' => 'Admin',
            'pemilik_usaha' => 'Pemilik Usaha',
            default => 'Karyawan',
        };
        $menuAktif = $menuAktif ?? 'beranda';
        $tampilBottomNav = $tampilBottomNav ?? true;
    @endphp

    <div class="relative mx-auto flex min-h-screen w-full max-w-md flex-col bg-white shadow-sm">
        {{-- Header --}}
        @hasSection('header')
            @yield('header')
        @else
            <header class="sticky top-0 z-20 flex items-center justify-between bg-white px-5 pt-5 pb-3">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
                    @yield('judulHeader', 'Beranda')
                </h1>

                <div class="flex items-center gap-2.5" x-data="{ openProfil: false }">
                    <button
                        type="button"
                        aria-label="Notifikasi"
                        class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full text-slate-800 transition hover:bg-slate-100"
                    >
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </button>

                    <div class="relative">
                        <button
                            type="button"
                            id="tombolProfil"
                            @click="openProfil = !openProfil"
                            :aria-expanded="openProfil.toString()"
                            aria-label="Menu profil"
                            class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-softBlue text-navy transition hover:bg-softBlue/80"
                        >
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z" />
                            </svg>
                        </button>

                        <div
                            x-show="openProfil"
                            x-cloak
                            @click.outside="openProfil = false"
                            @keydown.escape.window="openProfil = false"
                            x-transition.origin.top.right
                            class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-lg"
                        >
                            <div class="border-b border-slate-100 pb-3">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $userAktif?->nama }}</p>
                                <p class="truncate text-xs text-slate-500">{{ '@' . $userAktif?->username }}</p>
                                <span class="mt-2 inline-block rounded-full bg-softBlueLight px-2.5 py-0.5 text-[11px] font-semibold text-navy">
                                    {{ $labelRole }}
                                </span>
                            </div>

                            <form method="POST" action="{{ route('logout') }}" class="mt-2.5">
                                @csrf
                                <button
                                    type="submit"
                                    class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#FEE2E2] px-3 py-2 text-xs font-semibold text-[#DC2626] transition hover:bg-red-200/80"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
        @endif

        {{-- Flash Messages --}}
        @if (session('sukses'))
            <div role="status" class="mx-5 mt-2 rounded-xl bg-[#DCFCE7] px-3.5 py-2.5 text-sm font-medium text-[#15803D]">
                {{ session('sukses') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="mx-5 mt-2 rounded-xl bg-[#FEE2E2] px-3.5 py-2.5 text-sm font-medium text-[#DC2626]">
                {{ session('error') }}
            </div>
        @endif

        {{-- Konten Utama --}}
        <main class="flex-1 px-5 pt-2 {{ $tampilBottomNav ? 'pb-24' : 'pb-8' }}">
            @yield('content')
        </main>

        {{-- Bottom Navigation Bar --}}
        @if ($tampilBottomNav && $userAktif)
            <nav
                aria-label="Navigasi utama"
                class="fixed bottom-0 left-1/2 z-30 w-full max-w-md -translate-x-1/2 rounded-t-2xl bg-navBar px-2 py-2.5 shadow-[0_-4px_12px_rgba(15,23,42,0.08)]"
            >
                @if ($roleAktif === 'karyawan')
                    <div class="grid grid-cols-4 items-center gap-1">
                        <a href="{{ route('karyawan.beranda') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 transition {{ $menuAktif === 'beranda' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                            </svg>
                            <span class="text-[11px] font-semibold leading-tight">Beranda</span>
                        </a>
                        <a href="{{ route('karyawan.absensi') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 transition {{ $menuAktif === 'absensi' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                            <span class="text-[11px] font-semibold leading-tight">Absensi</span>
                        </a>
                        <a href="{{ route('karyawan.sesiLive') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 transition {{ $menuAktif === 'sesiLive' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <span class="text-[11px] font-semibold leading-tight">Sesi Live</span>
                        </a>
                        <a href="{{ route('karyawan.penjualanCreate') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 transition {{ $menuAktif === 'penjualan' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                            </svg>
                            <span class="text-[11px] font-semibold leading-tight">Penjualan</span>
                        </a>
                    </div>
                @elseif ($roleAktif === 'admin')
                    <div class="grid grid-cols-6 items-start gap-0.5">
                        <a href="{{ route('admin.beranda') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 text-center transition {{ $menuAktif === 'beranda' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                            </svg>
                            <span class="text-[10px] font-semibold leading-tight">Beranda</span>
                        </a>
                        <a href="{{ route('admin.karyawan') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 text-center transition {{ $menuAktif === 'karyawan' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                            <span class="text-[10px] font-semibold leading-tight">Karyawan</span>
                        </a>
                        <a href="{{ route('admin.sesiLive') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 text-center transition {{ $menuAktif === 'sesiLive' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                            <span class="text-[10px] font-semibold leading-tight">Sesi Live</span>
                        </a>
                        <a href="{{ route('admin.produk') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 text-center transition {{ $menuAktif === 'produk' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                            <span class="text-[10px] font-semibold leading-tight">Produk & Stok</span>
                        </a>
                        <a href="{{ route('admin.penjualan') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 text-center transition {{ $menuAktif === 'penjualan' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                            </svg>
                            <span class="text-[10px] font-semibold leading-tight">Penjualan</span>
                        </a>
                        <a href="{{ route('admin.laporan') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 text-center transition {{ $menuAktif === 'laporan' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                            </svg>
                            <span class="text-[10px] font-semibold leading-tight">Laporan</span>
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-2 items-center gap-2">
                        <a href="{{ route('pemilik.beranda') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 transition {{ $menuAktif === 'beranda' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                            </svg>
                            <span class="text-[11px] font-semibold leading-tight">Beranda</span>
                        </a>
                        <a href="{{ route('pemilik.laporan') }}" class="flex flex-col items-center gap-1 rounded-xl py-1 transition {{ $menuAktif === 'laporan' ? 'text-navy' : 'text-white hover:text-navy/80' }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                            </svg>
                            <span class="text-[11px] font-semibold leading-tight">Laporan</span>
                        </a>
                    </div>
                @endif
            </nav>
        @endif
    </div>
</body>
</html>

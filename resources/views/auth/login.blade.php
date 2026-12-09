@extends('layouts.guest')

@section('title', 'Login — SIAP')

@section('content')
    <div class="flex flex-1 flex-col justify-center px-6 py-10">
        {{-- Logo & Sambutan --}}
        <div class="mb-8 flex flex-col items-center text-center">
            <svg
                class="h-20 w-20 text-navy"
                viewBox="0 0 80 80"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
            >
                <path
                    d="M22 14H58L66 25V62C66 65.3137 63.3137 68 60 68H20C16.6863 68 14 65.3137 14 62V25L22 14Z"
                    stroke="currentColor"
                    stroke-width="3.2"
                    stroke-linejoin="round"
                />
                <path
                    d="M14 25H66"
                    stroke="currentColor"
                    stroke-width="3.2"
                    stroke-linecap="round"
                />
                <path
                    d="M29 36C29 42.6274 33.9249 48 40 48C46.0751 48 51 42.6274 51 36"
                    stroke="currentColor"
                    stroke-width="3.2"
                    stroke-linecap="round"
                />
            </svg>

            <h1 class="mt-3 text-4xl font-extrabold tracking-tight text-navy">SIAP</h1>
            <p class="mt-4 text-lg font-semibold text-navy">Selamat Datang!</p>
            <p class="mt-1 text-sm text-navy/75">Masuk untuk melanjutkan</p>
        </div>

        {{-- Kartu Form Login --}}
        <div class="rounded-2xl bg-soft-blue p-5 shadow-sm">
            @if ($errors->any())
                <div
                    role="alert"
                    class="mb-4 rounded-xl bg-[#FEE2E2] px-3.5 py-2.5 text-sm font-medium text-[#DC2626]"
                >
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}" class="space-y-3.5" novalidate>
                @csrf

                <div class="flex h-12 items-center gap-3 rounded-xl bg-white px-3.5 ring-1 ring-slate-200/80 transition focus-within:ring-2 focus-within:ring-navy">
                    <svg class="h-5 w-5 shrink-0 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z" />
                    </svg>
                    <input
                        id="login"
                        name="login"
                        type="text"
                        value="{{ old('login') }}"
                        placeholder="Username / Email"
                        autocomplete="username"
                        autofocus
                        required
                        aria-label="Username atau Email"
                        class="w-full bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none"
                    >
                </div>

                <div class="flex h-12 items-center gap-3 rounded-xl bg-white px-3.5 ring-1 ring-slate-200/80 transition focus-within:ring-2 focus-within:ring-navy">
                    <svg class="h-5 w-5 shrink-0 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                        aria-label="Password"
                        class="w-full bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none"
                    >
                    <button
                        type="button"
                        id="toggle-password"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                        class="shrink-0 p-1 text-navy/50 transition hover:text-navy focus:outline-none"
                    >
                        <svg id="icon-eye-off" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                        <svg id="icon-eye-on" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </button>
                </div>

                <button
                    type="submit"
                    class="mt-1 flex h-12 w-full cursor-pointer items-center justify-center rounded-xl bg-navy text-sm font-semibold text-white transition hover:bg-navy-hover active:scale-[0.99]"
                >
                    Login
                </button>
            </form>
        </div>

        {{-- Catatan Pasif (Tanpa Registrasi Publik sesuai PRD) --}}
        <div class="mt-8 border-t border-slate-200 pt-5 text-center">
            <p class="text-xs text-slate-500">Akun dibuat oleh Admin</p>
        </div>
    </div>

    <script>
        (() => {
            const btn = document.getElementById('toggle-password');
            const input = document.getElementById('password');
            const eyeOff = document.getElementById('icon-eye-off');
            const eyeOn = document.getElementById('icon-eye-on');
            if (!btn || !input) return;

            btn.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', String(show));
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                eyeOff.classList.toggle('hidden', show);
                eyeOn.classList.toggle('hidden', !show);
            });
        })();
    </script>
@endsection

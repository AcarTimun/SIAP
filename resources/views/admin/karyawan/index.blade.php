@extends('layouts.app', ['menuAktif' => 'karyawan'])

@section('title', 'Data Karyawan — SIAP')

@section('header')
    <header class="bg-navy text-white">
        <div class="flex items-center gap-3 px-5 pt-6 pb-4">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Karyawan</h1>
        </div>

        <div class="grid grid-cols-2 px-2 pt-1 text-center text-sm font-semibold">
            <a href="{{ route('admin.karyawan') }}" class="rounded-t-xl bg-white px-3 py-2.5 text-navy">
                Data Karyawan
            </a>
            <a href="{{ route('admin.karyawanAbsensi') }}" class="rounded-t-xl px-3 py-2.5 text-white/90 transition hover:text-white">
                Absensi Karyawan
            </a>
        </div>
    </header>
@endsection

@section('content')
    <div
        x-data="{
            bukaModal: {{ $errors->any() ? 'true' : 'false' }},
            modeEdit: {{ old('modeForm') === 'edit' ? 'true' : 'false' }},
            aksiForm: @js(old('aksiForm', route('admin.karyawanStore'))),
            form: {
                nama: @js(old('nama', '')),
                username: @js(old('username', '')),
                email: @js(old('email', '')),
                role: @js(old('role', 'karyawan')),
                status: @js(old('status', 'aktif')),
            },
            bukaTambah() {
                this.modeEdit = false;
                this.aksiForm = @js(route('admin.karyawanStore'));
                this.form = { nama: '', username: '', email: '', role: 'karyawan', status: 'aktif' };
                this.bukaModal = true;
            },
            bukaEdit(data) {
                this.modeEdit = true;
                this.aksiForm = data.urlUpdate;
                this.form = {
                    nama: data.nama,
                    username: data.username,
                    email: data.email || '',
                    role: data.role,
                    status: data.status,
                };
                this.bukaModal = true;
            }
        }"
        class="mt-4 space-y-4"
    >
        @if ($errors->any())
            <div role="alert" class="rounded-xl bg-[#FEE2E2] px-3.5 py-2.5 text-sm font-medium text-[#DC2626]">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Pencarian --}}
        <form method="GET" action="{{ route('admin.karyawan') }}" class="flex items-center gap-2">
            <div class="flex h-11 flex-1 items-center gap-2.5 rounded-2xl border border-slate-200 bg-[#F3F4F6] px-3.5 focus-within:border-navy focus-within:bg-white">
                <svg class="h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input
                    id="cariKaryawan"
                    type="search"
                    name="cari"
                    value="{{ $cari }}"
                    placeholder="Cari nama karyawan..."
                    class="w-full bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none"
                >
            </div>
            <button type="submit" class="h-11 shrink-0 cursor-pointer rounded-2xl bg-softBlue px-4 text-xs font-bold text-navy transition hover:bg-softBlue/80">
                Cari
            </button>
        </form>

        {{-- Daftar Akun --}}
        <section class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-3">
            <div class="grid grid-cols-[1fr_auto_auto] items-center gap-2 px-2 pb-2 text-xs font-bold text-navy">
                <span>Nama &amp; Username</span>
                <span>Status</span>
                <span class="w-8 text-center">Edit</span>
            </div>

            <div class="space-y-2">
                @forelse ($daftarKaryawan as $akun)
                    @php
                        $labelRole = match ($akun->role) {
                            'admin' => 'Admin',
                            'pemilik_usaha' => 'Pemilik',
                            default => 'Karyawan',
                        };
                        $dataEdit = [
                            'urlUpdate' => route('admin.karyawanUpdate', $akun->id_user),
                            'nama' => $akun->nama,
                            'username' => $akun->username,
                            'email' => $akun->email,
                            'role' => $akun->role,
                            'status' => $akun->status,
                        ];
                    @endphp
                    <div class="grid grid-cols-[1fr_auto_auto] items-center gap-2 rounded-xl bg-white px-3 py-3 shadow-xs">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <p class="truncate text-sm font-bold text-navy">{{ $akun->nama }}</p>
                                <span class="shrink-0 rounded-md bg-softBlueLight px-1.5 py-0.5 text-[10px] font-semibold text-navy">
                                    {{ $labelRole }}
                                </span>
                            </div>
                            <p class="truncate text-xs text-slate-500">{{ $akun->username }}</p>
                        </div>

                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $akun->status === 'aktif' ? 'bg-[#DCFCE7] text-[#15803D]' : 'bg-[#FEE2E2] text-[#DC2626]' }}">
                            {{ ucfirst($akun->status) }}
                        </span>

                        <button
                            type="button"
                            @click="bukaEdit(@js($dataEdit))"
                            aria-label="Edit {{ $akun->nama }}"
                            class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg bg-softBlue text-navy transition hover:bg-softBlue/80"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                            </svg>
                        </button>
                    </div>
                @empty
                    <p class="rounded-xl bg-white px-4 py-6 text-center text-sm text-slate-500">
                        Data karyawan tidak ditemukan.
                    </p>
                @endforelse
            </div>
        </section>

        {{-- Pagination --}}
        @if ($daftarKaryawan->hasPages())
            <div class="flex items-center justify-center gap-4 text-xs font-semibold text-slate-700">
                @if ($daftarKaryawan->onFirstPage())
                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-400">&lsaquo;</span>
                @else
                    <a href="{{ $daftarKaryawan->previousPageUrl() }}" class="rounded-lg bg-softBlueLight px-3 py-1.5 text-navy hover:bg-softBlue">&lsaquo;</a>
                @endif

                <span>{{ $daftarKaryawan->currentPage() }} dari {{ $daftarKaryawan->lastPage() }}</span>

                @if ($daftarKaryawan->hasMorePages())
                    <a href="{{ $daftarKaryawan->nextPageUrl() }}" class="rounded-lg bg-softBlueLight px-3 py-1.5 text-navy hover:bg-softBlue">&rsaquo;</a>
                @else
                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-400">&rsaquo;</span>
                @endif
            </div>
        @endif

        {{-- Tombol Tambah Karyawan --}}
        <button
            type="button"
            id="tombolTambahKaryawan"
            @click="bukaTambah()"
            class="flex h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-navy text-sm font-semibold text-white shadow-sm transition hover:bg-navyHover"
        >
            <span class="text-lg leading-none">+</span>
            Tambahkan Karyawan
        </button>

        {{-- Modal Tambah / Edit Karyawan --}}
        <div
            x-show="bukaModal"
            x-cloak
            @keydown.escape.window="bukaModal = false"
            class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 p-4 sm:items-center"
        >
            <div
                @click.outside="bukaModal = false"
                class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl"
            >
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-extrabold text-navy" x-text="modeEdit ? 'Edit Akun' : 'Tambah Karyawan'"></h2>
                    <button type="button" @click="bukaModal = false" aria-label="Tutup" class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                        &times;
                    </button>
                </div>

                <form method="POST" :action="aksiForm" class="mt-4 space-y-3">
                    @csrf
                    <template x-if="modeEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <input type="hidden" name="modeForm" :value="modeEdit ? 'edit' : 'tambah'">
                    <input type="hidden" name="aksiForm" :value="aksiForm">

                    <div>
                        <label for="inputNama" class="block text-xs font-bold text-slate-700">Nama Lengkap</label>
                        <input id="inputNama" type="text" name="nama" x-model="form.nama" required class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                    </div>

                    <div>
                        <label for="inputUsername" class="block text-xs font-bold text-slate-700">Username</label>
                        <input id="inputUsername" type="text" name="username" x-model="form.username" required class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                    </div>

                    <div>
                        <label for="inputEmail" class="block text-xs font-bold text-slate-700">Email (Opsional)</label>
                        <input id="inputEmail" type="email" name="email" x-model="form.email" class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                    </div>

                    <div>
                        <label for="inputPassword" class="block text-xs font-bold text-slate-700" x-text="modeEdit ? 'Password Baru (Kosongkan jika tetap)' : 'Password'"></label>
                        <input id="inputPassword" type="password" name="password" :required="!modeEdit" minlength="6" class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="inputRole" class="block text-xs font-bold text-slate-700">Role</label>
                            <select id="inputRole" name="role" x-model="form.role" class="mt-1 h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm focus:border-navy focus:outline-none">
                                <option value="karyawan">Karyawan</option>
                                <option value="admin">Admin</option>
                                <option value="pemilik_usaha">Pemilik Usaha</option>
                            </select>
                        </div>

                        <div>
                            <label for="inputStatus" class="block text-xs font-bold text-slate-700">Status</label>
                            <select id="inputStatus" name="status" x-model="form.status" class="mt-1 h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm focus:border-navy focus:outline-none">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="button" @click="bukaModal = false" class="h-11 flex-1 cursor-pointer rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Batal
                        </button>
                        <button type="submit" class="h-11 flex-1 cursor-pointer rounded-xl bg-navy text-sm font-semibold text-white hover:bg-navyHover">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

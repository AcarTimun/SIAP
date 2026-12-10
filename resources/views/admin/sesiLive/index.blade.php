@extends('layouts.app', ['menuAktif' => 'sesiLive'])

@section('title', 'Kelola Sesi Live — SIAP')

@section('header')
    <header class="rounded-b-3xl bg-navy px-5 pt-6 pb-8 text-white shadow-xs">
        <div class="flex items-center gap-3">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
            <h1 class="text-2xl font-extrabold tracking-tight">Sesi Live</h1>
        </div>
        <p class="mt-3 text-sm font-medium text-white/90">Kelola Jadwal dan Durasi Sesi Live</p>
    </header>
@endsection

@section('content')
    <div
        x-data="{
            bukaModal: {{ $errors->any() ? 'true' : 'false' }},
            modeEdit: {{ old('modeForm') === 'edit' ? 'true' : 'false' }},
            aksiForm: @js(old('aksiForm', route('admin.sesiLiveStore'))),
            form: {
                tanggal: @js(old('tanggal', $tanggal)),
                urutanSesi: @js(old('urutanSesi', $urutanBerikutnya)),
                jamMulai: @js(old('jamMulai', '10:00')),
                jamSelesai: @js(old('jamSelesai', '12:00')),
                status: @js(old('status', 'aktif')),
            },
            bukaTambah() {
                this.modeEdit = false;
                this.aksiForm = @js(route('admin.sesiLiveStore'));
                this.form = {
                    tanggal: @js($tanggal),
                    urutanSesi: {{ $urutanBerikutnya }},
                    jamMulai: '10:00',
                    jamSelesai: '12:00',
                    status: 'aktif',
                };
                this.bukaModal = true;
            },
            bukaEdit(data) {
                this.modeEdit = true;
                this.aksiForm = data.urlUpdate;
                this.form = {
                    tanggal: data.tanggal,
                    urutanSesi: data.urutanSesi,
                    jamMulai: data.jamMulai,
                    jamSelesai: data.jamSelesai,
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

        {{-- Filter Tanggal --}}
        <form method="GET" action="{{ route('admin.sesiLive') }}" class="flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 shadow-xs">
            <svg class="h-5 w-5 shrink-0 text-navy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <label for="filterTanggalSesi" class="sr-only">Filter Tanggal Sesi Live</label>
            <input
                id="filterTanggalSesi"
                type="date"
                name="tanggal"
                value="{{ $tanggal }}"
                onchange="this.form.submit()"
                class="w-full bg-transparent text-sm font-bold text-slate-900 focus:outline-none"
            >
        </form>

        {{-- Daftar Sesi Live --}}
        <div class="space-y-3">
            @forelse ($daftarSesi as $sesi)
                @php
                    $dataEdit = [
                        'urlUpdate' => route('admin.sesiLiveUpdate', $sesi->id_sesi),
                        'tanggal' => $sesi->tanggal,
                        'urutanSesi' => $sesi->urutan_sesi,
                        'jamMulai' => substr($sesi->jam_mulai, 0, 5),
                        'jamSelesai' => substr($sesi->jam_selesai, 0, 5),
                        'status' => $sesi->status,
                    ];
                @endphp
                <article class="rounded-2xl p-4 shadow-xs {{ $sesi->status === 'aktif' ? 'border-2 border-[#60A5FA] bg-softBlueLight' : 'border border-slate-200/80 bg-white' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $sesi->status === 'aktif' ? 'bg-softBlue text-navy' : 'bg-navy text-white' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-bold text-slate-900">Sesi {{ $sesi->urutan_sesi }}</h2>
                                    @if ($sesi->status === 'aktif')
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#DCFCE7] px-2 py-0.5 text-[11px] font-semibold text-[#15803D]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#15803D]"></span>
                                            Sedang Berlangsung
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-200 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                                            Selesai
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs font-medium text-slate-600">
                                    {{ str_replace(':', '.', substr($sesi->jam_mulai, 0, 5)) }} - {{ str_replace(':', '.', substr($sesi->jam_selesai, 0, 5)) }} WITA &bull; {{ $sesi->durasiLabel }}
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="bukaEdit(@js($dataEdit))"
                            class="inline-flex shrink-0 cursor-pointer items-center gap-1 rounded-lg bg-softBlue px-2.5 py-1.5 text-xs font-bold text-navy transition hover:bg-softBlue/80"
                        >
                            Edit
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                            </svg>
                        </button>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-slate-200/80 bg-[#F3F4F6] p-6 text-center">
                    <p class="text-sm font-semibold text-slate-700">Belum ada sesi live pada {{ $tanggalLabel }}.</p>
                </div>
            @endforelse
        </div>

        <button
            type="button"
            id="tombolTambahSesi"
            @click="bukaTambah()"
            class="flex h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-navy text-sm font-semibold text-white shadow-sm transition hover:bg-navyHover"
        >
            <span class="text-lg leading-none">+</span>
            Tambah Sesi Live
        </button>

        {{-- Modal Tambah / Edit Sesi Live --}}
        <div
            x-show="bukaModal"
            x-cloak
            @keydown.escape.window="bukaModal = false"
            class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 p-4 sm:items-center"
        >
            <div @click.outside="bukaModal = false" class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-extrabold text-navy" x-text="modeEdit ? 'Edit Sesi Live' : 'Tambah Sesi Live'"></h2>
                    <button type="button" @click="bukaModal = false" aria-label="Tutup" class="cursor-pointer rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">&times;</button>
                </div>

                <form method="POST" :action="aksiForm" class="mt-4 space-y-3">
                    @csrf
                    <template x-if="modeEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <input type="hidden" name="modeForm" :value="modeEdit ? 'edit' : 'tambah'">
                    <input type="hidden" name="aksiForm" :value="aksiForm">

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="inputTanggalSesi" class="block text-xs font-bold text-slate-700">Tanggal</label>
                            <input id="inputTanggalSesi" type="date" name="tanggal" x-model="form.tanggal" required class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                        </div>

                        <div>
                            <label for="inputUrutanSesi" class="block text-xs font-bold text-slate-700">Urutan Sesi</label>
                            <input id="inputUrutanSesi" type="number" min="1" name="urutanSesi" x-model.number="form.urutanSesi" required class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="inputJamMulai" class="block text-xs font-bold text-slate-700">Jam Mulai (WITA)</label>
                            <input id="inputJamMulai" type="time" name="jamMulai" x-model="form.jamMulai" required class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                        </div>

                        <div>
                            <label for="inputJamSelesai" class="block text-xs font-bold text-slate-700">Jam Selesai (WITA)</label>
                            <input id="inputJamSelesai" type="time" name="jamSelesai" x-model="form.jamSelesai" required class="mt-1 h-10 w-full rounded-xl border border-slate-200 px-3 text-sm focus:border-navy focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="inputStatusSesi" class="block text-xs font-bold text-slate-700">Status</label>
                        <select id="inputStatusSesi" name="status" x-model="form.status" class="mt-1 h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm focus:border-navy focus:outline-none">
                            <option value="aktif">Aktif</option>
                            <option value="selesai">Selesai</option>
                        </select>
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

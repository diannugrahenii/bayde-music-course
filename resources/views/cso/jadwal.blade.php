@extends('layouts.app')

@section('title', 'Manajemen Jadwal')
@section('body_class', 'bg-[#F9F7F4]')

@push('styles')
<style>
    .cb-task-table.cb-table-jadwal { min-width: 780px; }

    /* Konsistensi filter bar & ikon kalender/select di halaman Jadwal */
    .cb-filter-bar {
        background: #F9F7F4;
        border-radius: 22px;
    }

    .cb-select-pill {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2323150B' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 38px;
    }
</style>
@endpush

@section('navbar')
    @include('cso.navbar')
@endsection

@section('content')
    <div x-data="{
        modalTambah: false,
        modalEdit: false,
        filterJenis: 'Semua',
        searchNama: '',
        filterTanggal: '',
        editData: {},
        modalNotifSukses: {{ session('success') ? 'true' : 'false' }},
        modalNotifError: {{ $errors->any() ? 'true' : 'false' }}
    }" class="space-y-6 text-[#23150B]">

        <!-- HERO HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 animate-fade-up">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight">
                        Jadwal Kelas Siswa
                    </h1>
                    <span class="cb-pill cb-pill-lime text-[11px] !px-3.5 !py-1.5 tabular-nums">
                        {{ count($jadwalLes ?? []) }} Jadwal
                    </span>
                </div>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Kelola jadwal rutin, sesi trial, dan jadwal pengganti siswa secara terpusat.
                </p>
            </div>

            <button type="button"
                    @click="modalTambah = true"
                    class="cb-btn-orange font-extrabold text-xs py-2.5 px-5 inline-flex items-center gap-2 shrink-0 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Jadwal Baru</span>
            </button>
        </div>

        <!-- PANEL UTAMA -->
        <div class="cb-orange-panel p-5 sm:p-7 space-y-5 animate-fade-up delay-1">
            <div class="cb-filter-bar grid grid-cols-1 sm:grid-cols-12 gap-3 p-3.5">
                <div class="sm:col-span-5 relative">
                    <span class="absolute inset-y-0 left-3.5 flex items-center text-[#7A6B5E] pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                        </svg>
                    </span>
                    <input type="text"
                           x-model="searchNama"
                           placeholder="Cari nama siswa, pengajar, atau instrumen..."
                           class="cb-input w-full pl-9 pr-8 py-2 text-xs font-semibold">
                    <button type="button"
                            x-show="searchNama.length > 0"
                            @click="searchNama = ''"
                            class="absolute inset-y-0 right-3 flex items-center text-[#7A6B5E] hover:text-[#23150B] font-extrabold text-sm cursor-pointer"
                            title="Hapus pencarian"
                            x-cloak>×</button>
                </div>

                <div class="sm:col-span-3">
                    <input type="date"
                           x-model="filterTanggal"
                           title="Filter berdasarkan tanggal trial / pengganti"
                           class="cb-input w-full px-3 py-2 text-xs font-semibold">
                </div>

                <div class="sm:col-span-4">
                    <select x-model="filterJenis" class="cb-select cb-select-pill w-full px-3.5 py-2 text-xs font-extrabold cursor-pointer">
                        <option value="Semua">Semua Jenis Jadwal</option>
                        <option value="Reguler">Jadwal Reguler</option>
                        <option value="Pengganti">Jadwal Pengganti</option>
                        <option value="Trial">Jadwal Trial</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table cb-table-jadwal text-left">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Nama Siswa</th>
                            <th>Pengajar</th>
                            <th>Hari & Waktu</th>
                            <th>Ruangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalLes ?? [] as $jadwal)
                            @php
                                $jenis = $jadwal->jenis_kelas ?? 'Reguler';
                                $namaPeserta = $jenis === 'Trial'
                                    ? ($jadwal->pendaftaran->nama_lengkap ?? $jadwal->siswa->nama_lengkap ?? 'Calon Siswa Trial')
                                    : ($jadwal->siswa->nama_lengkap ?? '-');
                                $namaPengajar = $jadwal->staf->nama_lengkap ?? '-';
                                $namaRuangan = $jadwal->kelas->nama_kelas ?? '-';
                                $tglKhususRaw = !empty($jadwal->tgl_trial) ? \Carbon\Carbon::parse($jadwal->tgl_trial)->format('Y-m-d') : '';

                                if ($jenis === 'Trial') {
                                    $infoInstrumen = trim(
                                        ($jadwal->pendaftaran->instrumen1->nama_instrumen ?? '')
                                        . (!empty($jadwal->pendaftaran->instrumen2) ? ' & ' . $jadwal->pendaftaran->instrumen2->nama_instrumen : '')
                                    );
                                } else {
                                    $infoInstrumen = $jadwal->instrumen->nama_instrumen ?? '';

                                    if (empty($infoInstrumen)) {
                                        $teksAcuan = strtolower(($jadwal->staf->spesialisasi ?? '') . ' ' . $namaRuangan);
                                        foreach (['vokal', 'gitar', 'piano', 'biola', 'drum', 'keyboard'] as $instKeyword) {
                                            if (str_contains($teksAcuan, $instKeyword)) {
                                                $infoInstrumen = ucfirst($instKeyword);
                                                break;
                                            }
                                        }
                                    }

                                    if (empty($infoInstrumen)) {
                                        $infoInstrumen = $jadwal->siswa->instrumen->nama_instrumen ?? '';
                                    }
                                }

                                $searchIndex = strtolower(
                                    $namaPeserta . ' ' . $namaPengajar . ' ' . $infoInstrumen . ' ' . $namaRuangan . ' ' . ($jadwal->hari ?? '')
                                );
                            @endphp
                            <tr data-jenis="{{ $jenis }}"
                                data-nama="{{ $searchIndex }}"
                                data-tanggal="{{ $tglKhususRaw }}"
                                x-show="(filterJenis === 'Semua' || filterJenis === $el.dataset.jenis) &&
                                        (searchNama.trim() === '' || $el.dataset.nama.includes(searchNama.toLowerCase().trim())) &&
                                        (filterTanggal === '' || $el.dataset.tanggal === filterTanggal)">

                                <td class="whitespace-nowrap">
                                    @if($jenis === 'Reguler')
                                        <span class="cb-pill cb-pill-sky">Reguler</span>
                                    @elseif($jenis === 'Trial')
                                        <span class="cb-pill cb-pill-peach">Trial Class</span>
                                    @elseif($jenis === 'Pengganti')
                                        <span class="cb-pill cb-pill-lime">Pengganti</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="font-extrabold text-[#23150B] text-[13px]">{{ $namaPeserta }}</div>
                                    @if(!empty($infoInstrumen))
                                        <div class="text-[11px] font-medium text-[#7A6B5E]">Instrumen: {{ $infoInstrumen }}</div>
                                    @endif
                                    @if($jenis === 'Trial' && !empty($jadwal->tgl_trial))
                                        <div class="text-[11px] text-[#EC6907] font-extrabold">
                                            Tgl Trial: {{ \Carbon\Carbon::parse($jadwal->tgl_trial)->format('d M Y') }}
                                        </div>
                                    @elseif($jenis === 'Pengganti' && !empty($jadwal->tgl_trial))
                                        <div class="text-[11px] text-sky-700 font-extrabold">
                                            Tgl Pengganti: {{ \Carbon\Carbon::parse($jadwal->tgl_trial)->format('d M Y') }}
                                        </div>
                                    @endif
                                </td>

                                <td class="font-bold text-[#23150B]">{{ $namaPengajar }}</td>
                                <td class="whitespace-nowrap">
                                    <span class="font-extrabold text-emerald-700">{{ $jadwal->hari ?? '-' }}</span>,
                                    <span class="font-bold text-[#5C4331] tabular-nums">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</span>
                                </td>
                                <td class="font-bold text-[#23150B]">{{ $namaRuangan }}</td>
                                <td class="text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <button type="button"
                                                @click="modalEdit = true; editData = {
                                                    id_jadwal: @js($jadwal->id_jadwal),
                                                    update_url: @js(route('cso.jadwal.update', $jadwal->id_jadwal)),
                                                    jenis_kelas: @js($jenis),
                                                    hari: @js($jadwal->hari),
                                                    tgl_trial: @js($tglKhususRaw),
                                                    jam_mulai: @js(\Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')),
                                                    jam_selesai: @js(\Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')),
                                                    id_staf: @js($jadwal->id_staf),
                                                    id_kelas: @js($jadwal->id_kelas)
                                                }"
                                                class="cb-btn-lime font-extrabold px-3.5 py-1.5 text-[11px] cursor-pointer">
                                            Edit
                                        </button>
                                        <form action="{{ route('cso.jadwal.destroy', $jadwal->id_jadwal) }}"
                                              method="POST"
                                              class="m-0"
                                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="cb-btn-danger font-extrabold px-3.5 py-1.5 text-[11px] cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <p class="text-xs font-bold text-[#5C4331]">
                                        Belum ada jadwal reguler, pengganti, maupun trial yang diinput. Silakan klik tombol "Jadwal Baru" di atas.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL NOTIF SUKSES -->
        <div x-show="modalNotifSukses" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-14 h-14 bg-[#EDF277] text-[#23150B] rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">✓</div>
                <h3 class="text-lg font-extrabold text-[#23150B]">Berhasil!</h3>
                <p class="text-xs font-medium text-[#5C4331]">{{ session('success') }}</p>
                <button type="button" @click="modalNotifSukses = false" class="cb-btn-dark w-full py-2.5 font-extrabold text-xs cursor-pointer">Tutup</button>
            </div>
        </div>

        <!-- MODAL NOTIF ERROR -->
        <div x-show="modalNotifError" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-14 h-14 bg-rose-500 text-white rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">✕</div>
                <h3 class="text-lg font-extrabold text-[#23150B]">Gagal / Bentrok!</h3>
                <div class="text-xs font-semibold text-rose-700 space-y-1 text-left bg-rose-50 p-3.5 rounded-2xl border border-rose-200">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" @click="modalNotifError = false" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs rounded-full transition cursor-pointer">Mengerti / Kembali</button>
            </div>
        </div>

        <!-- Form Tambah Jadwal -->
        <div x-show="modalTambah" @click.self="modalTambah = false" class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto" x-cloak>
            <div class="cb-modal-card max-w-lg w-full p-6 sm:p-7 space-y-5 max-h-[90vh] overflow-y-auto my-auto"
                 x-data="formJadwalBaru">

                <div class="flex justify-between items-start border-b-2 border-[#E6E0D6] pb-4 gap-4">
                    <div>
                        <span class="cb-pill cb-pill-lime">Penjadwalan</span>
                        <h2 class="text-xl font-extrabold text-[#23150B] mt-1.5">Penjadwalan Kelas Baru</h2>
                        <p class="text-xs font-medium text-[#7A6B5E] mt-0.5">Lengkapi rincian sesi kelas, waktu, pengajar, dan ruangan.</p>
                    </div>
                    <button type="button" @click="modalTambah = false" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('cso.jadwal.store_reguler') }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-2">Jenis Kelas *</label>
                        <div class="grid grid-cols-3 gap-2">
                            <button type="button"
                                    @click="jenisKelas = 'Reguler'; resetPilihan()"
                                    :class="jenisKelas === 'Reguler' ? 'cb-btn-orange' : 'cb-btn-stone text-[#5C4331]'"
                                    class="py-2.5 px-3 text-xs font-extrabold flex items-center justify-center cursor-pointer">
                                Reguler
                            </button>
                            <button type="button"
                                    @click="jenisKelas = 'Pengganti'; resetPilihan()"
                                    :class="jenisKelas === 'Pengganti' ? 'cb-btn-orange' : 'cb-btn-stone text-[#5C4331]'"
                                    class="py-2.5 px-3 text-xs font-extrabold flex items-center justify-center cursor-pointer">
                                Pengganti
                            </button>
                            <button type="button"
                                    @click="jenisKelas = 'Trial'; resetPilihan()"
                                    :class="jenisKelas === 'Trial' ? 'cb-btn-orange' : 'cb-btn-stone text-[#5C4331]'"
                                    class="py-2.5 px-3 text-xs font-extrabold flex items-center justify-center cursor-pointer">
                                Trial Class
                            </button>
                        </div>
                        <input type="hidden" name="jenis_kelas" :value="jenisKelas">
                    </div>

                    <div class="relative">
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-2"
                               x-text="jenisKelas === 'Trial' ? 'Pilih Calon Siswa *' : 'Pilih Siswa *'">
                        </label>

                        <input type="hidden" name="id_siswa" :value="(jenisKelas === 'Reguler' || jenisKelas === 'Pengganti') ? selectedId : ''">
                        <input type="hidden" name="id_pendaftaran" :value="jenisKelas === 'Trial' ? selectedId : ''">

                        <div @click="open = !open" class="cb-input w-full px-4 py-2.5 text-sm font-semibold cursor-pointer flex justify-between items-center">
                            <span x-text="selectedName" :class="selectedId ? 'text-[#23150B]' : 'text-[#7A6B5E]'"></span>
                            <svg class="w-4 h-4 text-[#7A6B5E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>

                        <div x-show="open" @click.away="open = false" class="cb-modal-card absolute z-20 mt-1.5 w-full max-h-60 overflow-y-auto p-2.5" x-cloak>
                            <input type="text" x-model="search" placeholder="Cari nama..."
                                   class="cb-input w-full px-3 py-2 text-xs font-semibold mb-2"
                                   @click.stop>

                            <div x-show="jenisKelas === 'Reguler' || jenisKelas === 'Pengganti'" class="space-y-1">
                                @foreach($siswaList ?? [] as $s)
                                    @php $namaInsS = $s->instrumen->nama_instrumen ?? ''; @endphp
                                    <div x-show="search === '' || @js(strtolower($s->nama_lengkap)).includes(search.toLowerCase())"
                                         @click="selectedId = @js($s->id_siswa); selectedName = @js($s->nama_lengkap . ' (' . ($namaInsS ?: '-') . ')'); inst1Name = @js($namaInsS); inst2Name = ''; sinkronkanOtomatis(); open = false; search = ''"
                                         class="px-3 py-2 hover:bg-[#FFE8D6] rounded-xl cursor-pointer text-xs transition">
                                        <div class="font-extrabold text-[#23150B]">{{ $s->nama_lengkap }}</div>
                                        <div class="text-[10px] text-[#7A6B5E]">Instrumen: {{ $namaInsS ?: '-' }}</div>
                                    </div>
                                @endforeach
                            </div>

                            <div x-show="jenisKelas === 'Trial'" class="space-y-1">
                                @forelse($trialList ?? [] as $t)
                                    @php
                                        $namaInst1 = $t->instrumen1->nama_instrumen ?? '';
                                        $namaInst2 = $t->instrumen2->nama_instrumen ?? '';
                                        $labelMinat = $namaInst1 . ($namaInst2 ? ' & ' . $namaInst2 : '');
                                    @endphp
                                    <div x-show="search === '' || @js(strtolower($t->nama_lengkap)).includes(search.toLowerCase())"
                                         @click="selectedId = @js($t->id_pendaftaran); selectedName = @js($t->nama_lengkap . ' (Minat: ' . ($labelMinat ?: '-') . ')'); inst1Name = @js($namaInst1); inst2Name = @js($namaInst2); sinkronkanOtomatis(); open = false; search = ''"
                                         class="px-3 py-2 hover:bg-[#FFE8D6] rounded-xl cursor-pointer text-xs transition">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-extrabold text-[#23150B]">{{ $t->nama_lengkap }}</span>
                                            @if($namaInst2)
                                                <span class="cb-pill cb-pill-peach text-[9px]">2 Instrumen (2x30m)</span>
                                            @else
                                                <span class="cb-pill cb-pill-sky text-[9px]">Trial 30 Menit</span>
                                            @endif
                                        </div>
                                        <div class="text-[10px] text-[#EC6907] font-semibold mt-0.5">
                                            Minat: {{ $labelMinat ?: '-' }} • HP: {{ $t->no_hp_siswa ?? '-' }}
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-3 text-center text-xs text-[#7A6B5E] italic">Tidak ada data pendaftar trial baru.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div x-show="jenisKelas === 'Trial' || jenisKelas === 'Pengganti'"
                         class="cb-info-box p-3.5" x-cloak>
                        <label class="block font-extrabold uppercase tracking-wider mb-1.5 text-[#5C4331]"
                               x-text="jenisKelas === 'Pengganti' ? 'Tanggal Kelas Pengganti (Sementara) *' : 'Tanggal Trial Class *'">
                        </label>
                        <input type="date"
                               name="tgl_trial"
                               x-model="tglKhusus"
                               :required="jenisKelas === 'Trial' || jenisKelas === 'Pengganti'"
                               @change="setHariDariTanggal($event.target.value)"
                               class="cb-input !bg-white w-full px-4 py-2 text-sm font-semibold">
                        <p x-show="jenisKelas === 'Pengganti'" class="text-[10px] mt-1 text-[#7A6B5E]">
                            Jadwal ini hanya berlaku sementara pada tanggal pengganti yang dipilih (tidak mengubah jadwal rutin siswa).
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-2">
                                Hari Kursus *
                            </label>
                            <select name="hari" x-model="hariDipilih" required class="cb-final-select cb-select-pill w-full px-4 py-2.5 text-sm font-semibold cursor-pointer">
                                <option value="">-- Pilih Hari --</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-2">
                                Jam Mulai *
                            </label>
                            <input type="time" name="jam_mulai" x-model="jamMulai" required
                                   class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                        </div>
                    </div>

                    <div x-show="!isDuaInstrumen">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331]">
                                Jam Selesai *
                            </label>
                            <span x-show="jenisKelas === 'Trial'"
                                  class="cb-pill cb-pill-lime text-[10px]"
                                  x-cloak>
                                Otomatis 30 Menit
                            </span>
                        </div>
                        <input type="time"
                               name="jam_selesai"
                               x-model="jamSelesai"
                               @input="jamSelesaiManual = true"
                               :readonly="jenisKelas === 'Trial'"
                               :disabled="isDuaInstrumen"
                               :class="jenisKelas === 'Trial' ? '!bg-[#EFECE6] text-[#7A6B5E] cursor-not-allowed' : ''"
                               :required="!isDuaInstrumen"
                               class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>

                    <template x-if="isDuaInstrumen">
                        <input type="hidden" name="jam_selesai" :value="jamSelesai">
                    </template>

                    <div :class="isDuaInstrumen ? 'cb-info-box p-4 space-y-3' : 'space-y-4'">
                        <div x-show="isDuaInstrumen" class="flex items-center justify-between border-b border-[#E6E0D6] pb-2">
                            <span class="text-xs font-extrabold text-[#EC6907]" x-text="'Sesi 1: ' + inst1Name"></span>
                            <span class="cb-pill cb-pill-white text-[11px]"
                                  x-text="jamMulai + ' - ' + tambahMenit(jamMulai, 30) + ' (30 Menit)'">
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-2"
                                       x-text="isDuaInstrumen ? 'Pengajar Instrumen 1 *' : 'Pengajar *'">
                                </label>
                                <select name="id_staf" x-model="guru1Id" required class="cb-final-select cb-select-pill w-full px-4 py-2.5 text-sm font-semibold cursor-pointer">
                                    <option value="">Pilih Pengajar</option>
                                    <template x-for="g in kandidatGuru(inst1Name)" :key="g.id">
                                        <option :value="g.id" x-text="g.nama + (g.spesialisasi ? ' (' + g.spesialisasi + ')' : '')"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-2"
                                       x-text="isDuaInstrumen ? 'Ruangan Instrumen 1 *' : 'Ruangan Studio / Kelas *'">
                                </label>
                                <select name="id_kelas" x-model="kelas1Id" required class="cb-final-select cb-select-pill w-full px-4 py-2.5 text-sm font-semibold cursor-pointer">
                                    <option value="">Pilih Ruangan</option>
                                    @foreach($kelasList ?? [] as $kelas)
                                        <option value="{{ $kelas->id_kelas }}">{{ $kelas->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div x-show="isDuaInstrumen" class="cb-final-box p-4 space-y-3" x-cloak>
                        <div class="flex items-center justify-between border-b border-[#23150B]/15 pb-2">
                            <span class="text-xs font-extrabold text-[#23150B]" x-text="'Sesi 2: ' + inst2Name"></span>
                            <span class="cb-pill cb-pill-white text-[11px]"
                                  x-text="tambahMenit(jamMulai, 30) + ' - ' + tambahMenit(jamMulai, 60) + ' (30 Menit)'">
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#23150B] mb-2">
                                    Pengajar Instrumen 2 *
                                </label>
                                <select name="id_staf_2" x-model="guru2Id" :required="isDuaInstrumen" class="cb-final-select cb-select-pill w-full px-4 py-2.5 text-sm font-semibold cursor-pointer">
                                    <option value="">Pilih Pengajar 2</option>
                                    <template x-for="g in kandidatGuru(inst2Name)" :key="g.id">
                                        <option :value="g.id" x-text="g.nama + (g.spesialisasi ? ' (' + g.spesialisasi + ')' : '')"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#23150B] mb-2">
                                    Ruangan Instrumen 2 *
                                </label>
                                <select name="id_kelas_2" x-model="kelas2Id" :required="isDuaInstrumen" class="cb-final-select cb-select-pill w-full px-4 py-2.5 text-sm font-semibold cursor-pointer">
                                    <option value="">Pilih Ruangan 2</option>
                                    @foreach($kelasList ?? [] as $kelas)
                                        <option value="{{ $kelas->id_kelas }}">{{ $kelas->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-4 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalTambah = false" class="cb-btn-stone px-5 py-2.5 font-extrabold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                class="cb-btn-orange px-6 py-2.5 font-extrabold cursor-pointer"
                                x-text="isDuaInstrumen ? 'Simpan 2 Sesi Trial (60 Menit)' : (jenisKelas === 'Pengganti' ? 'Simpan Jadwal Pengganti' : (jenisKelas === 'Trial' ? 'Simpan Jadwal Trial (30 Menit)' : 'Simpan Jadwal Reguler'))">
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Form Edit Jadwal -->
        <div x-show="modalEdit" @click.self="modalEdit = false" class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto" x-cloak>
            <div class="cb-modal-card max-w-lg w-full p-6 sm:p-7 space-y-5 my-auto">
                <div class="flex justify-between items-start border-b-2 border-[#E6E0D6] pb-4 gap-3">
                    <div>
                        <span class="cb-pill cb-pill-peach">Perbarui Jadwal</span>
                        <h3 class="text-xl font-extrabold text-[#23150B] mt-1.5" x-text="'Edit Jadwal ' + (editData.jenis_kelas || 'Reguler')"></h3>
                    </div>
                    <button type="button" @click="modalEdit = false" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="editData.update_url || ('/cso/jadwal/' + editData.id_jadwal)" method="POST" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div x-show="editData.jenis_kelas === 'Trial' || editData.jenis_kelas === 'Pengganti'" class="cb-info-box p-3.5" x-cloak>
                        <label class="block font-extrabold uppercase tracking-wider mb-1.5 text-[#5C4331]"
                               x-text="editData.jenis_kelas === 'Pengganti' ? 'Tanggal Pelaksanaan Pengganti' : 'Tanggal Pelaksanaan Trial'">
                        </label>
                        <input type="date" name="tgl_trial" x-model="editData.tgl_trial"
                               class="cb-input !bg-white w-full px-4 py-2 text-sm font-semibold">
                    </div>

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Hari Kursus *</label>
                        <select name="hari" x-model="editData.hari" required class="cb-select cb-select-pill w-full px-4 py-2.5 text-sm font-semibold cursor-pointer">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Pengajar *</label>
                        <select name="id_staf" x-model="editData.id_staf" required class="cb-select cb-select-pill w-full px-4 py-2.5 text-sm font-semibold cursor-pointer">
                            <option value="">-- Pilih Pengajar --</option>
                            @foreach($pengajarList ?? [] as $p)
                                <option value="{{ $p->id_staf }}">{{ $p->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Ruangan Studio / Kelas *</label>
                        <select name="id_kelas" x-model="editData.id_kelas" required class="cb-select cb-select-pill w-full px-4 py-2.5 text-sm font-semibold cursor-pointer">
                            @foreach($kelasList ?? [] as $kelas)
                                <option value="{{ $kelas->id_kelas }}">{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Jam Mulai *</label>
                            <input type="time"
                                   name="jam_mulai"
                                   x-model="editData.jam_mulai"
                                   @change="
                                       if (editData.jam_mulai && editData.jam_mulai.includes(':')) {
                                           const parts = editData.jam_mulai.split(':').map(Number);
                                           const durasi = editData.jenis_kelas === 'Trial' ? 30 : 60;
                                           const total = parts[0] * 60 + parts[1] + durasi;
                                           editData.jam_selesai = String(Math.floor(total / 60) % 24).padStart(2, '0') + ':' + String(total % 60).padStart(2, '0');
                                       }
                                   "
                                   required
                                   class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                        </div>
                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Jam Selesai *</label>
                            <input type="time" name="jam_selesai" x-model="editData.jam_selesai" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2.5 pt-4 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalEdit = false" class="cb-btn-stone px-5 py-2.5 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-6 py-2.5 font-extrabold cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    @php
        $daftarGuruJs = ($pengajarList ?? collect())->map(function ($p) {
            return [
                'id'           => (string) $p->id_staf,
                'nama'         => $p->nama_lengkap,
                'spesialisasi' => $p->spesialisasi ?? '',
                'roles'        => $p->roles ? $p->roles->pluck('nama_role')->implode(', ') : '',
            ];
        })->values();

        $daftarKelasJs = ($kelasList ?? collect())->map(function ($k) {
            return [
                'id'   => (string) $k->id_kelas,
                'nama' => $k->nama_kelas ?? '',
            ];
        })->values();
    @endphp

    <script>
        window.__BAYDE_JADWAL_DATA__ = {
            guru: @json($daftarGuruJs),
            kelas: @json($daftarKelasJs)
        };

        document.addEventListener('alpine:init', function () {
            Alpine.data('formJadwalBaru', function () {
                return {
                    jenisKelas: 'Reguler',
                    search: '',
                    open: false,
                    selectedId: '',
                    selectedName: '-- Pilih Siswa --',
                    inst1Name: '',
                    inst2Name: '',
                    hariDipilih: '',
                    tglKhusus: '',
                    jamMulai: '14:00',
                    jamSelesai: '15:00',
                    jamSelesaiManual: false,
                    guru1Id: '',
                    kelas1Id: '',
                    guru2Id: '',
                    kelas2Id: '',
                    daftarGuru: window.__BAYDE_JADWAL_DATA__.guru || [],
                    daftarKelas: window.__BAYDE_JADWAL_DATA__.kelas || [],
                    get isDuaInstrumen() {
                        return this.jenisKelas === 'Trial' && this.inst2Name !== '';
                    },
                    get durasiMenit() {
                        if (this.jenisKelas === 'Trial') {
                            return this.inst2Name !== '' ? 60 : 30;
                        }
                        return 60;
                    },
                    sinkronkanJamSelesai(force = false) {
                        if (!this.jamMulai) {
                            this.jamSelesai = '';
                            return;
                        }
                        const isTerkunci = this.jenisKelas === 'Trial';
                        if (isTerkunci || force || !this.jamSelesaiManual) {
                            this.jamSelesai = this.tambahMenit(this.jamMulai, this.durasiMenit);
                            if (isTerkunci) {
                                this.jamSelesaiManual = false;
                            }
                        }
                    },
                    init() {
                        this.sinkronkanJamSelesai(true);

                        this.$watch('jamMulai', () => {
                            this.sinkronkanJamSelesai(this.jenisKelas === 'Trial');
                        });

                        this.$watch('jenisKelas', () => {
                            this.jamSelesaiManual = false;
                            this.sinkronkanJamSelesai(true);
                        });

                        this.$watch('inst2Name', () => {
                            this.sinkronkanJamSelesai(this.jenisKelas === 'Trial');
                        });
                    },
                    kandidatGuru(namaInst) {
                        if (!namaInst) return this.daftarGuru;
                        const kataKunci = namaInst.toLowerCase().replace(/^(guru|pengajar)\s+/i, '').trim();
                        const namaInstLower = namaInst.toLowerCase().trim();

                        const cocok = this.daftarGuru.filter(function (g) {
                            const spes = (g.spesialisasi || '').toLowerCase();
                            const roles = (g.roles || '').toLowerCase();
                            const isGuru = roles.includes('guru') || spes.includes('guru') || spes.includes('pengajar') || spes.includes('owner');
                            const cocokInstrumen = spes.includes(kataKunci) || spes.includes(namaInstLower);
                            const adaInstrumenLain = /(piano|biola|gitar|drum|keyboard|vokal)/i.test(spes);

                            return cocokInstrumen || (isGuru && !adaInstrumenLain);
                        });

                        return cocok.length > 0 ? cocok : this.daftarGuru;
                    },
                    ruanganOtomatis(namaInst) {
                        if (!namaInst) return '';
                        const kataKunci = namaInst.toLowerCase().replace(/^(guru|pengajar)\s+/i, '').trim();
                        const match = this.daftarKelas.find(function (k) {
                            return (k.nama || '').toLowerCase().includes(kataKunci);
                        });
                        return match ? String(match.id) : '';
                    },
                    sinkronkanOtomatis() {
                        const g1 = this.kandidatGuru(this.inst1Name);
                        this.guru1Id = g1.length === 1 ? String(g1[0].id) : '';
                        const r1 = this.ruanganOtomatis(this.inst1Name);
                        if (r1) this.kelas1Id = r1;

                        if (this.inst2Name) {
                            const g2 = this.kandidatGuru(this.inst2Name);
                            this.guru2Id = g2.length === 1 ? String(g2[0].id) : '';
                            const r2 = this.ruanganOtomatis(this.inst2Name);
                            if (r2) this.kelas2Id = r2;
                        } else {
                            this.guru2Id = '';
                            this.kelas2Id = '';
                        }
                        this.sinkronkanJamSelesai(this.jenisKelas === 'Trial');
                    },
                    resetPilihan() {
                        this.selectedId = '';
                        this.selectedName = '-- Pilih Siswa --';
                        this.inst1Name = '';
                        this.inst2Name = '';
                        this.guru1Id = '';
                        this.guru2Id = '';
                        this.jamSelesaiManual = false;
                        this.sinkronkanJamSelesai(true);
                    },
                    tambahMenit(waktu, menit) {
                        if (!waktu || !waktu.includes(':')) return '';
                        const parts = waktu.split(':').map(Number);
                        if (parts.length < 2 || Number.isNaN(parts[0]) || Number.isNaN(parts[1])) return '';
                        const total = parts[0] * 60 + parts[1] + menit;
                        const hh = String(Math.floor(total / 60) % 24).padStart(2, '0');
                        const mm = String(total % 60).padStart(2, '0');
                        return hh + ':' + mm;
                    },
                    setHariDariTanggal(tgl) {
                        this.tglKhusus = tgl;
                        if (!tgl) return;
                        const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                        const d = new Date(tgl + 'T00:00:00');
                        if (!isNaN(d)) {
                            this.hariDipilih = namaHari[d.getDay()];
                        }
                    }
                };
            });
        });
    </script>
@endpush
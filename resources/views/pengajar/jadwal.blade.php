@extends('layouts.app')

@section('title', 'Jadwal Mengajar Saya')
@section('body_class', 'bg-[#F9F7F4] text-[#23150B] flex flex-col lg:flex-row')

@php
    $user = auth()->user();
    $roles = collect(session('staf_roles', []));
    if ($user) {
        if (method_exists($user, 'roles') && $user->roles) {
            $roles = $roles->merge($user->roles->pluck('nama_role'));
        }
        foreach (['role', 'posisi', 'jabatan', 'spesialisasi'] as $kolom) {
            if (!empty($user->$kolom)) {
                $roles->push($user->$kolom);
            }
        }
    }
    $rolesNormalized = $roles->map(fn($r) => strtolower(trim((string) $r)))->filter();
    $isOwner = $rolesNormalized->contains(fn($r) => str_contains($r, 'owner') || str_contains($r, 'admin'));
    $isPengajar = !$isOwner && $rolesNormalized->contains(fn($r) => str_contains($r, 'guru') || str_contains($r, 'pengajar') || str_contains($r, 'tentor'));
@endphp

@section('navbar')
    @if($isOwner)
        @include('owner.navbar')
    @elseif($isPengajar)
        @include('pengajar.navbar')
    @else
        @include('cso.navbar')
    @endif
@endsection

@section('content')
    @php
        $rawJadwals = collect($jadwalMengajar ?? $jadwals ?? []);
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $urutanHari = array_flip($hariList);
        $today = \Carbon\Carbon::today();

        $sortedJadwals = $rawJadwals->values()->map(function ($item, $idx) use ($today, $urutanHari) {
            $isTrialItem = ($item->jenis_kelas ?? '') === 'Trial' || empty($item->id_siswa);
            $isTrialLewat = false;

            if ($isTrialItem) {
                if (!empty($item->tgl_trial)) {
                    $tglTrial = \Carbon\Carbon::parse($item->tgl_trial)->startOfDay();
                    if ($tglTrial->lt($today)) {
                        $isTrialLewat = true;
                    } elseif ($tglTrial->eq($today) && !empty($item->jam_selesai)) {
                        $selesaiHariIni = \Carbon\Carbon::parse($today->toDateString() . ' ' . \Carbon\Carbon::parse($item->jam_selesai)->format('H:i:s'));
                        if (now()->gt($selesaiHariIni)) {
                            $isTrialLewat = true;
                        }
                    }
                }
                $statusDaftar = strtolower((string) ($item->pendaftaran->status_pendaftaran ?? ''));
                if (in_array($statusDaftar, ['diterima', 'dikonfirmasi', 'selesai', 'batal', 'ditolak'])) {
                    $isTrialLewat = true;
                }
            }

            $hariClean = ucfirst(strtolower(trim((string) ($item->hari ?? ''))));

            return [
                'model'        => $item,
                'is_trial'     => $isTrialItem,
                'trial_lewat'  => $isTrialLewat,
                'hari_clean'   => $hariClean,
                'hari_order'   => $urutanHari[$hariClean] ?? 99,
                'jam_order'    => !empty($item->jam_mulai) ? \Carbon\Carbon::parse($item->jam_mulai)->format('H:i:s') : '99:99:99',
                'original_idx' => $idx,
            ];
        })->sortBy([
            ['trial_lewat', 'asc'],
            ['hari_order', 'asc'],
            ['jam_order', 'asc'],
            ['original_idx', 'asc'],
        ])->values();
    @endphp

    <div x-data="{
            modalReport: false,
            modalRiwayat: false,
            modalProjectVideo: false,
            showSuccessModal: {{ session('success') ? 'true' : 'false' }},
            previewFoto: null,
            statusKehadiran: 'Hadir',
            filterHari: 'Semua',
            filterJenis: 'Semua',
            activeJadwal: { id_jadwal: '', id_siswa: '', id_pendaftaran: '', namaSiswa: '', hari: '', jamMulai: '', jamSelesai: '', pertemuan_ke: 1 },
            activeRiwayat: { namaSiswa: '', listRiwayat: [] },
            activeProjectVideo: { id_jadwal: '', id_siswa: '', namaSiswa: '', materiTerakhir: '', judulLagu: '' }
         }"
         class="space-y-6 text-[#23150B]">

        @if($errors->any())
            <div class="cb-alert-warning p-4 text-xs font-bold space-y-1 border border-[#EC6907]/40 animate-fade-up">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="cb-orange-panel p-5 sm:p-7 space-y-5 animate-fade-up">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-white/20 pb-4">
                <div>
                    <h1 class="text-lg sm:text-2xl font-extrabold tracking-tight text-white">
                        Daftar Jadwal Mengajar & Presensi
                    </h1>
                    <p class="text-xs text-white/90 mt-0.5">
                        Pantau materi terakhir siswa dan isi daily report kehadiran secara berkala.
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs !px-3.5 !py-1.5 tabular-nums shrink-0">
                    Total: {{ $sortedJadwals->count() }} Jadwal
                </span>
            </div>

            <!-- Filter Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#F9F7F4] rounded-[22px] p-3 text-[#23150B]">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2">
                        <label for="selectFilterHari" class="text-[11px] font-extrabold text-[#5C4331] uppercase tracking-wider">Hari:</label>
                        <select id="selectFilterHari" x-model="filterHari" class="cb-select px-3.5 py-1.5 text-xs font-bold cursor-pointer">
                            <option value="Semua">Semua Hari</option>
                            @foreach($hariList as $namaHari)
                                <option value="{{ $namaHari }}">{{ $namaHari }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="button"
                        x-show="filterHari !== 'Semua' || filterJenis !== 'Semua'"
                        @click="filterHari = 'Semua'; filterJenis = 'Semua'"
                        class="cb-btn-dark px-3.5 py-1.5 text-xs font-extrabold cursor-pointer"
                        x-cloak>
                    Reset Filter
                </button>
            </div>

            <!-- Tabel Desktop -->
            <div class="hidden md:block overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table text-left">
                    <thead>
                        <tr>
                            <th>Hari & Waktu</th>
                            <th>Nama Siswa</th>
                            <th>Materi Terakhir</th>
                            <th>Kontak</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sortedJadwals as $entry)
                            @php
                                $jadwal = $entry['model'];
                                $isTrial = $entry['is_trial'];
                                $isTrialLewat = $entry['trial_lewat'];
                                $hariFilterVal = $entry['hari_clean'];
                                $jenisFilterVal = $isTrial ? 'Trial' : 'Reguler';

                                $namaPeserta = $jadwal->siswa->nama_lengkap ?? $jadwal->pendaftaran->nama_lengkap ?? 'Siswa Trial';
                                $noHpPeserta = $jadwal->siswa->no_hp_siswa ?? $jadwal->siswa->pendaftaran->no_hp_siswa ?? $jadwal->pendaftaran->no_hp_siswa ?? '-';
                                $jamMulaiFmt = \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i');
                                $jamSelesaiFmt = \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i');

                                $pertemuanBerikutnya = (!$isTrial && isset($jadwal->siswa) && $jadwal->siswa->presensis)
                                    ? $jadwal->siswa->presensis->whereIn('status_kehadiran_siswa', ['Hadir', 'Alpha'])->count() + 1
                                    : 1;

                                $materiTerakhirNama = (isset($jadwal->siswa) && $jadwal->siswa->presensis && $jadwal->siswa->presensis->isNotEmpty())
                                    ? ($jadwal->siswa->presensis->first()->materi_lagu ?? '')
                                    : '';

                                $cleanHp = preg_replace('/[^0-9]/', '', $noHpPeserta);
                                if (str_starts_with($cleanHp, '0')) {
                                    $waNumber = '62' . substr($cleanHp, 1);
                                } elseif (str_starts_with($cleanHp, '8')) {
                                    $waNumber = '62' . $cleanHp;
                                } else {
                                    $waNumber = $cleanHp;
                                }
                            @endphp
                            <tr x-show="(filterHari === 'Semua' || filterHari === '{{ $hariFilterVal }}') && (filterJenis === 'Semua' || filterJenis === '{{ $jenisFilterVal }}')">
                                <td class="whitespace-nowrap">
                                    <div class="font-extrabold text-sm">{{ $jadwal->hari }}</div>
                                    <span class="cb-pill cb-pill-peach text-[10px] mt-1 tabular-nums">{{ $jamMulaiFmt }} - {{ $jamSelesaiFmt }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center flex-wrap gap-1.5 font-extrabold text-sm">
                                        <span>{{ $namaPeserta }}</span>
                                        @if($isTrial)
                                            <span class="cb-pill {{ $isTrialLewat ? 'cb-pill-white' : 'cb-pill-purple' }} text-[10px]">
                                                {{ $isTrialLewat ? 'Trial Selesai' : 'Trial' }}
                                            </span>
                                        @else
                                            <span class="cb-pill cb-pill-green text-[10px]">Reguler</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-[#7A6B5E] mt-0.5">Ruangan: <strong>{{ $jadwal->kelas->nama_kelas ?? 'Studio Vokal' }}</strong></div>
                                </td>
                                <td class="max-w-xs">
                                    @if(isset($jadwal->siswa) && $jadwal->siswa->presensis && $jadwal->siswa->presensis->isNotEmpty())
                                        @php $presensiTerakhir = $jadwal->siswa->presensis->first(); @endphp
                                        <div class="bg-[#EFECE6] rounded-2xl p-2.5 space-y-1">
                                            <div class="font-bold text-[#23150B]">
                                                {{ $presensiTerakhir->status_kehadiran_siswa === 'Izin' ? ($presensiTerakhir->catatan_progres_belajar ?? 'Izin') : ($presensiTerakhir->materi_lagu ?? '-') }}
                                            </div>
                                            <button type="button"
                                                    @click="modalRiwayat = true; activeRiwayat = { namaSiswa: '{{ addslashes($namaPeserta) }}', listRiwayat: {{ json_encode($jadwal->siswa->presensis) }} }"
                                                    class="text-[11px] font-extrabold text-[#EC6907] hover:underline cursor-pointer">
                                                Lihat Semua Riwayat ({{ $jadwal->siswa->presensis->count() }})
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-[#7A6B5E] italic">Belum ada riwayat</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap">
                                    @if(!empty($waNumber))
                                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="cb-btn-wa px-3 py-1.5 text-[11px] font-extrabold">
                                            WhatsApp
                                        </a>
                                    @else
                                        <span class="text-[#7A6B5E]">-</span>
                                    @endif
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    @unless($isTrial)
                                        <div class="inline-flex flex-col gap-1.5">
                                            <button type="button"
                                                    @click="modalReport = true; previewFoto = null; statusKehadiran = 'Hadir'; activeJadwal = { id_jadwal: '{{ $jadwal->id_jadwal }}', id_siswa: '{{ $jadwal->id_siswa ?? '' }}', id_pendaftaran: '{{ $jadwal->id_pendaftaran ?? '' }}', namaSiswa: '{{ addslashes($namaPeserta) }}', hari: '{{ $jadwal->hari }}', jamMulai: '{{ $jamMulaiFmt }}', jamSelesai: '{{ $jamSelesaiFmt }}', pertemuan_ke: {{ $pertemuanBerikutnya }} }"
                                                    class="cb-btn-orange px-3.5 py-1.5 text-[11px] font-extrabold cursor-pointer">
                                                Isi Report
                                            </button>
                                            <button type="button"
                                                    @click="modalProjectVideo = true; activeProjectVideo = { id_jadwal: '{{ $jadwal->id_jadwal }}', id_siswa: '{{ $jadwal->id_siswa ?? '' }}', namaSiswa: '{{ addslashes($namaPeserta) }}', materiTerakhir: '{{ addslashes($materiTerakhirNama) }}', judulLagu: '' }"
                                                    class="cb-btn-stone px-3 py-1.5 text-[11px] font-extrabold cursor-pointer">
                                                Ajukan Project Video
                                            </button>
                                        </div>
                                    @else
                                        <span class="cb-pill cb-pill-white">Trial</span>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center font-bold text-[#5C4331]">Belum ada jadwal mengajar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Card Mobile -->
            <div class="grid grid-cols-1 gap-3.5 md:hidden">
                @forelse($sortedJadwals as $entry)
                    @php
                        $jadwal = $entry['model'];
                        $isTrial = $entry['is_trial'];
                        $hariFilterVal = $entry['hari_clean'];
                        $jenisFilterVal = $isTrial ? 'Trial' : 'Reguler';
                        $namaPeserta = $jadwal->siswa->nama_lengkap ?? $jadwal->pendaftaran->nama_lengkap ?? 'Siswa Trial';
                        $noHpPeserta = $jadwal->siswa->no_hp_siswa ?? $jadwal->siswa->pendaftaran->no_hp_siswa ?? $jadwal->pendaftaran->no_hp_siswa ?? '-';
                        $jamMulaiFmt = \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i');
                        $jamSelesaiFmt = \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i');
                        $pertemuanBerikutnya = (!$isTrial && isset($jadwal->siswa) && $jadwal->siswa->presensis)
                            ? $jadwal->siswa->presensis->whereIn('status_kehadiran_siswa', ['Hadir', 'Alpha'])->count() + 1
                            : 1;
                        $materiTerakhirNamaMobile = (isset($jadwal->siswa) && $jadwal->siswa->presensis && $jadwal->siswa->presensis->isNotEmpty())
                            ? ($jadwal->siswa->presensis->first()->materi_lagu ?? '')
                            : '';
                        $cleanHp = preg_replace('/[^0-9]/', '', $noHpPeserta);
                        $waNumber = str_starts_with($cleanHp, '0') ? '62' . substr($cleanHp, 1) : (str_starts_with($cleanHp, '8') ? '62' . $cleanHp : $cleanHp);
                    @endphp
                    <div x-show="(filterHari === 'Semua' || filterHari === '{{ $hariFilterVal }}') && (filterJenis === 'Semua' || filterJenis === '{{ $jenisFilterVal }}')"
                         class="bg-[#F9F7F4] rounded-[22px] p-4 space-y-3 text-xs text-[#23150B]">
                        <div class="flex items-center justify-between border-b border-[#E6E0D6] pb-2">
                            <span class="font-extrabold text-sm">{{ $jadwal->hari }}</span>
                            <span class="cb-pill cb-pill-peach text-[10px] tabular-nums">{{ $jamMulaiFmt }} - {{ $jamSelesaiFmt }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-extrabold text-sm">{{ $namaPeserta }}</p>
                            @if(!empty($waNumber))
                                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="cb-btn-wa px-3 py-1 text-[10px] font-extrabold">WhatsApp</a>
                            @endif
                        </div>
                        @unless($isTrial)
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <button type="button"
                                        @click="modalReport = true; previewFoto = null; statusKehadiran = 'Hadir'; activeJadwal = { id_jadwal: '{{ $jadwal->id_jadwal }}', id_siswa: '{{ $jadwal->id_siswa ?? '' }}', id_pendaftaran: '{{ $jadwal->id_pendaftaran ?? '' }}', namaSiswa: '{{ addslashes($namaPeserta) }}', hari: '{{ $jadwal->hari }}', jamMulai: '{{ $jamMulaiFmt }}', jamSelesai: '{{ $jamSelesaiFmt }}', pertemuan_ke: {{ $pertemuanBerikutnya }} }"
                                        class="cb-btn-orange py-2 font-extrabold cursor-pointer">
                                    Isi Report
                                </button>
                                <button type="button"
                                        @click="modalProjectVideo = true; activeProjectVideo = { id_jadwal: '{{ $jadwal->id_jadwal }}', id_siswa: '{{ $jadwal->id_siswa ?? '' }}', namaSiswa: '{{ addslashes($namaPeserta) }}', materiTerakhir: '{{ addslashes($materiTerakhirNamaMobile) }}', judulLagu: '' }"
                                        class="cb-btn-stone py-2 font-extrabold cursor-pointer">
                                    Project Video
                                </button>
                            </div>
                        @endunless
                    </div>
                @empty
                    <div class="bg-[#F9F7F4] rounded-[22px] p-6 text-center text-xs font-bold text-[#5C4331]">Belum ada jadwal.</div>
                @endforelse
            </div>
        </div>

        <!-- MODAL AJUKAN PROJECT VIDEO -->
        <div x-show="modalProjectVideo" x-cloak class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto">
            <div @click.outside="modalProjectVideo = false" class="cb-modal-card max-w-md w-full p-6 space-y-4">
                <div class="flex items-start justify-between border-b-2 border-[#E6E0D6] pb-3">
                    <div>
                        <span class="cb-pill cb-pill-peach text-[10px]">Project Video</span>
                        <h3 class="text-base font-extrabold text-[#23150B] mt-1">Ajukan Project Video</h3>
                        <p class="text-xs font-bold text-[#EC6907]" x-text="activeProjectVideo.namaSiswa"></p>
                    </div>
                    <button type="button" @click="modalProjectVideo = false" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center cursor-pointer">✕</button>
                </div>
                <form action="{{ url('/pengajar/project-video') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <input type="hidden" name="id_jadwal" x-model="activeProjectVideo.id_jadwal">
                    <input type="hidden" name="id_siswa" x-model="activeProjectVideo.id_siswa">
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Judul Lagu *</label>
                        <input type="text" name="judul_lagu" x-model="activeProjectVideo.judulLagu" :placeholder="activeProjectVideo.materiTerakhir || 'Contoh: Jiwa yang Bersedih'" class="cb-input w-full px-4 py-2.5 text-sm font-semibold" required>
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalProjectVideo = false" class="cb-btn-stone px-4 py-2 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-5 py-2 font-extrabold cursor-pointer">Ajukan Project</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL RIWAYAT -->
        <div x-show="modalRiwayat" x-cloak class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto">
            <div @click.outside="modalRiwayat = false" class="cb-modal-card max-w-lg w-full p-6 space-y-4"
                 x-data="{ editingId: null, editForm: { id_presensi_siswa: '', tgl_pertemuan: '', status_kehadiran_siswa: '', materi_lagu: '', catatan_progres_belajar: '' } }">
                <div class="flex items-start justify-between border-b-2 border-[#E6E0D6] pb-3">
                    <div>
                        <span class="cb-pill cb-pill-lime text-[10px]">Catatan Akademik</span>
                        <h3 class="text-base font-extrabold text-[#23150B] mt-1">Riwayat Pembelajaran Siswa</h3>
                        <p class="text-xs font-bold text-[#EC6907]" x-text="activeRiwayat.namaSiswa"></p>
                    </div>
                    <button type="button" @click="modalRiwayat = false; editingId = null" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center cursor-pointer">✕</button>
                </div>

                <div class="max-h-[60vh] overflow-y-auto modern-scroll space-y-3 text-xs">
                    <template x-for="(item, index) in activeRiwayat.listRiwayat" :key="index">
                        <div class="cb-info-box p-3.5 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-extrabold text-[#23150B]" x-text="'Pertemuan Ke-' + (item.pertemuan_ke || '-') + ' • ' + (item.tgl_pertemuan || '-')"></span>
                                <span class="cb-pill cb-pill-green text-[10px]" x-text="item.status_kehadiran_siswa || 'Hadir'"></span>
                            </div>
                            <p class="font-bold text-[#23150B]" x-show="item.materi_lagu" x-text="'Materi: ' + item.materi_lagu"></p>
                            <p class="text-[#5C4331]" x-text="item.catatan_progres_belajar || '-'"></p>
                        </div>
                    </template>
                </div>

                <button type="button" @click="modalRiwayat = false; editingId = null" class="cb-btn-dark w-full py-2.5 text-xs font-extrabold cursor-pointer">Tutup</button>
            </div>
        </div>

        <!-- MODAL ISI REPORT -->
        <div x-show="modalReport" x-cloak class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto">
            <div @click.outside="modalReport = false; previewFoto = null" class="cb-modal-card max-w-lg w-full p-6 space-y-4 max-h-[90vh] overflow-y-auto modern-scroll">
                <div class="flex items-start justify-between border-b-2 border-[#E6E0D6] pb-3">
                    <div>
                        <span class="cb-pill cb-pill-lime text-[10px]" x-text="'Pertemuan Ke-' + activeJadwal.pertemuan_ke"></span>
                        <h3 class="text-base font-extrabold text-[#23150B] mt-1" x-text="activeJadwal.namaSiswa"></h3>
                        <p class="text-xs text-[#7A6B5E]" x-text="activeJadwal.hari + ' • ' + activeJadwal.jamMulai + ' - ' + activeJadwal.jamSelesai"></p>
                    </div>
                    <button type="button" @click="modalReport = false; previewFoto = null" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center cursor-pointer">✕</button>
                </div>

                <form action="{{ route('pengajar.report.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    <input type="hidden" name="id_jadwal" :value="activeJadwal.id_jadwal">
                    <input type="hidden" name="id_siswa" :value="activeJadwal.id_siswa">
                    <input type="hidden" name="id_pendaftaran" :value="activeJadwal.id_pendaftaran">

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Status Kehadiran Siswa *</label>
                        <select name="status_kehadiran_siswa" x-model="statusKehadiran" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Alpha">Alpha / Tanpa Keterangan</option>
                        </select>
                    </div>

                    <div x-show="statusKehadiran === 'Izin'" x-transition>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Alasan Izin Siswa *</label>
                        <textarea name="alasan_izin" rows="3" :required="statusKehadiran === 'Izin'" class="cb-input w-full px-4 py-2.5 text-sm"></textarea>
                    </div>

                    <template x-if="statusKehadiran !== 'Izin'">
                        <div class="space-y-3">
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Materi / Lagu *</label>
                                <input type="text" name="materi_lagu" :required="statusKehadiran === 'Hadir'" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Catatan Perkembangan *</label>
                                <textarea name="catatan_progres_belajar" rows="3" :required="statusKehadiran === 'Hadir'" class="cb-input w-full px-4 py-2.5 text-sm"></textarea>
                            </div>
                        </div>
                    </template>

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Foto Dokumentasi</label>
                        <input type="file" name="foto_presensi" accept="image/jpeg,image/png,image/jpg,image/webp"
                               @change="const file = $event.target.files[0]; previewFoto = file ? URL.createObjectURL(file) : null;"
                               class="cb-input w-full px-3 py-2 text-xs">
                        <template x-if="previewFoto">
                            <img :src="previewFoto" alt="Preview" class="h-28 w-auto rounded-2xl object-cover border border-[#E6E0D6] mt-2">
                        </template>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalReport = false; previewFoto = null" class="cb-btn-stone px-4 py-2 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-5 py-2 font-extrabold cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL SUKSES -->
        @if(session('success'))
            <div x-show="showSuccessModal" x-init="setTimeout(() => showSuccessModal = false, 4000)" x-cloak class="cb-backdrop flex items-center justify-center p-4">
                <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                    <div class="w-14 h-14 bg-[#EDF277] text-[#23150B] rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">✓</div>
                    <h3 class="text-lg font-extrabold text-[#23150B]">Berhasil Disimpan!</h3>
                    <p class="text-xs font-medium text-[#5C4331]">{{ session('success') }}</p>
                    <button type="button" @click="showSuccessModal = false" class="cb-btn-dark w-full py-2.5 text-xs font-extrabold cursor-pointer">Tutup</button>
                </div>
            </div>
        @endif
    </div>
@endsection
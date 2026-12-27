@php
    $daftarSiswaView = $siswaAmpuan ?? $siswaList ?? collect();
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
    $idStafLogin = $user->id_staf ?? session('staf_id') ?? auth()->id();
@endphp

@extends('layouts.app')

@section('title', 'Siswa Saya')
@section('body_class', 'bg-[#F9F7F4] text-[#23150B] flex flex-col lg:flex-row')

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
        $resolveInstrumenSiswa = function ($siswa) use ($user, $idStafLogin) {
            $jadwalPengajarIni = isset($siswa->jadwals)
                ? $siswa->jadwals->first(fn($j) => (string) $j->id_staf === (string) $idStafLogin && ($j->jenis_kelas ?? 'Reguler') === 'Reguler')
                  ?? $siswa->jadwals->first(fn($j) => (string) $j->id_staf === (string) $idStafLogin)
                : null;

            $instrumenTampil = $jadwalPengajarIni->instrumen->nama_instrumen ?? null;

            if (empty($instrumenTampil) && $jadwalPengajarIni) {
                $teksAcuan = strtolower(
                    ($jadwalPengajarIni->staf->spesialisasi ?? $user->spesialisasi ?? '') . ' ' . ($jadwalPengajarIni->kelas->nama_kelas ?? '')
                );
                foreach (['vokal', 'gitar', 'piano', 'biola', 'drum', 'keyboard'] as $instKeyword) {
                    if (str_contains($teksAcuan, $instKeyword)) {
                        $instrumenTampil = ucfirst($instKeyword);
                        break;
                    }
                }
            }

            return $instrumenTampil ?: ($siswa->instrumen->nama_instrumen ?? 'Vokal');
        };
    @endphp

    <div x-data="{
            search: '',
            modalDetail: false,
            activeSiswa: {
                id_siswa: '',
                nama: '',
                instrumen: '',
                no_hp: '',
                wa_link: '',
                alamat: '',
                status: '',
                tgl_masuk: '',
                materi_terakhir: ''
            }
         }"
         class="space-y-6 text-[#23150B]">

        <section class="cb-orange-panel p-5 sm:p-7 space-y-5 animate-fade-up">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/20 pb-5">
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-lg sm:text-2xl font-extrabold text-white tracking-tight">
                            Daftar Siswa Ampuan Saya
                        </h1>
                        <span class="cb-pill cb-pill-lime text-xs tabular-nums">
                            {{ count($daftarSiswaView) }} Siswa
                        </span>
                    </div>
                    <p class="text-xs text-white/90 mt-1">
                        Pilih siswa untuk melihat detail kontak, alamat, dan progres belajar.
                    </p>
                </div>

                <div class="w-full sm:w-72 relative">
                    <input type="text"
                           x-model="search"
                           placeholder="Cari nama atau ID siswa..."
                           class="cb-input w-full pl-9 pr-4 py-2.5 text-xs font-semibold">
                    <svg class="w-4 h-4 text-[#7A6B5E] absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Tabel Desktop -->
            <div class="hidden md:block overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table text-left">
                    <thead>
                        <tr>
                            <th>ID & Nama Siswa</th>
                            <th>Instrumen</th>
                            <th>Kontak / WA</th>
                            <th>Status Keaktifan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarSiswaView as $siswa)
                            @php
                                $noHpRaw = $siswa->no_hp_siswa ?? $siswa->pendaftaran->no_hp_siswa ?? '';
                                $cleanHp = preg_replace('/[^0-9]/', '', $noHpRaw);
                                $waNumber = str_starts_with($cleanHp, '0') ? '62' . substr($cleanHp, 1) : (str_starts_with($cleanHp, '8') ? '62' . $cleanHp : $cleanHp);

                                $alamatLengkap = $siswa->alamat ?? $siswa->pendaftaran->alamat ?? '-';
                                $isAktif = ($siswa->status_keaktifan ?? 'Aktif') === 'Aktif';

                                $materiTerakhir = (isset($siswa->presensis) && $siswa->presensis->isNotEmpty())
                                    ? ($siswa->presensis->first()->materi_lagu ?? '-')
                                    : 'Belum ada riwayat materi';
                                $inisialSiswa = strtoupper(mb_substr(trim($siswa->nama_lengkap ?? '-'), 0, 1));
                                $instrumenTampil = $resolveInstrumenSiswa($siswa);
                            @endphp
                            <tr x-show="!search || '{{ strtolower($siswa->nama_lengkap . ' ' . $siswa->id_siswa) }}'.includes(search.toLowerCase())">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-full bg-[#23150B] text-[#EDF277] font-extrabold text-xs flex items-center justify-center shrink-0">
                                            {{ $inisialSiswa }}
                                        </span>
                                        <div>
                                            <div class="font-extrabold text-sm text-[#23150B]">{{ $siswa->nama_lengkap }}</div>
                                            <div class="text-[11px] font-semibold text-[#7A6B5E] tabular-nums">ID: {{ $siswa->id_siswa }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="cb-pill cb-pill-peach text-xs">{{ $instrumenTampil }}</span>
                                </td>
                                <td>
                                    @if(!empty($waNumber))
                                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer"
                                           class="cb-btn-wa px-3 py-1.5 text-[11px] font-extrabold">
                                            WhatsApp
                                        </a>
                                    @else
                                        <span class="text-[#7A6B5E] italic">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($isAktif)
                                        <span class="cb-pill cb-pill-green text-[11px]">Aktif</span>
                                    @else
                                        <span class="cb-pill cb-pill-white text-[11px]">{{ $siswa->status_keaktifan ?? 'Nonaktif' }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            @click="modalDetail = true; activeSiswa = {
                                                id_siswa: '{{ $siswa->id_siswa }}',
                                                nama: '{{ addslashes($siswa->nama_lengkap) }}',
                                                instrumen: '{{ addslashes($instrumenTampil) }}',
                                                no_hp: '{{ $noHpRaw ?: '-' }}',
                                                wa_link: '{{ !empty($waNumber) ? 'https://wa.me/' . $waNumber : '' }}',
                                                alamat: '{{ addslashes($alamatLengkap) }}',
                                                status: '{{ $siswa->status_keaktifan ?? 'Aktif' }}',
                                                tgl_masuk: '{{ $siswa->created_at ? $siswa->created_at->format('d M Y') : '-' }}',
                                                materi_terakhir: '{{ addslashes($materiTerakhir) }}'
                                            }"
                                            class="cb-btn-orange px-3.5 py-2 text-xs font-extrabold cursor-pointer">
                                        Detail Siswa
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center font-bold text-[#5C4331]">
                                    Belum ada data siswa yang terdaftar di kelas mengajar Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Card Mobile -->
            <div class="grid grid-cols-1 gap-3.5 md:hidden">
                @forelse($daftarSiswaView as $siswa)
                    @php
                        $noHpRaw = $siswa->no_hp_siswa ?? $siswa->pendaftaran->no_hp_siswa ?? '';
                        $cleanHp = preg_replace('/[^0-9]/', '', $noHpRaw);
                        $waNumber = str_starts_with($cleanHp, '0') ? '62' . substr($cleanHp, 1) : (str_starts_with($cleanHp, '8') ? '62' . $cleanHp : $cleanHp);

                        $alamatLengkap = $siswa->alamat ?? $siswa->pendaftaran->alamat ?? '-';
                        $isAktif = ($siswa->status_keaktifan ?? 'Aktif') === 'Aktif';

                        $materiTerakhir = (isset($siswa->presensis) && $siswa->presensis->isNotEmpty())
                            ? ($siswa->presensis->first()->materi_lagu ?? '-')
                            : 'Belum ada riwayat materi';
                        $instrumenTampil = $resolveInstrumenSiswa($siswa);
                    @endphp
                    <div class="bg-[#F9F7F4] rounded-[22px] p-4 space-y-3 text-xs text-[#23150B]"
                         x-show="!search || '{{ strtolower($siswa->nama_lengkap . ' ' . $siswa->id_siswa) }}'.includes(search.toLowerCase())">
                        <div class="flex items-start justify-between gap-2 border-b border-[#E6E0D6] pb-2.5">
                            <div>
                                <h4 class="font-extrabold text-sm">{{ $siswa->nama_lengkap }}</h4>
                                <span class="text-[11px] text-[#7A6B5E] font-semibold tabular-nums">ID: {{ $siswa->id_siswa }}</span>
                            </div>
                            <span class="cb-pill {{ $isAktif ? 'cb-pill-green' : 'cb-pill-white' }} text-[10px]">
                                {{ $isAktif ? 'Aktif' : ($siswa->status_keaktifan ?? 'Nonaktif') }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-[#7A6B5E] font-semibold">Instrumen:</span>
                            <span class="cb-pill cb-pill-peach text-[11px]">{{ $instrumenTampil }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-2 border-t border-[#E6E0D6]">
                            @if(!empty($waNumber))
                                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer"
                                   class="cb-btn-wa px-3 py-1.5 text-xs font-extrabold">
                                    WhatsApp
                                </a>
                            @else
                                <span class="text-[#7A6B5E]">WA: -</span>
                            @endif

                            <button type="button"
                                    @click="modalDetail = true; activeSiswa = {
                                        id_siswa: '{{ $siswa->id_siswa }}',
                                        nama: '{{ addslashes($siswa->nama_lengkap) }}',
                                        instrumen: '{{ addslashes($instrumenTampil) }}',
                                        no_hp: '{{ $noHpRaw ?: '-' }}',
                                        wa_link: '{{ !empty($waNumber) ? 'https://wa.me/' . $waNumber : '' }}',
                                        alamat: '{{ addslashes($alamatLengkap) }}',
                                        status: '{{ $siswa->status_keaktifan ?? 'Aktif' }}',
                                        tgl_masuk: '{{ $siswa->created_at ? $siswa->created_at->format('d M Y') : '-' }}',
                                        materi_terakhir: '{{ addslashes($materiTerakhir) }}'
                                    }"
                                    class="cb-btn-orange px-3.5 py-1.5 text-xs font-extrabold cursor-pointer">
                                Detail Siswa
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="bg-[#F9F7F4] rounded-[22px] p-6 text-center text-xs font-bold text-[#5C4331]">
                        Belum ada siswa ampuan saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- MODAL DETAIL SISWA -->
        <div x-show="modalDetail" x-cloak class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto">
            <div @click.outside="modalDetail = false" class="cb-modal-card max-w-md w-full p-6 sm:p-7 space-y-4">
                <div class="flex items-start justify-between gap-4 border-b-2 border-[#E6E0D6] pb-4">
                    <div>
                        <span class="cb-pill cb-pill-peach text-[10px]">Profil Akademik</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#23150B] mt-1" x-text="activeSiswa.nama"></h3>
                        <p class="text-[11px] text-[#7A6B5E] font-semibold" x-text="'ID Siswa: ' + activeSiswa.id_siswa"></p>
                    </div>
                    <button type="button" @click="modalDetail = false" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center cursor-pointer">✕</button>
                </div>

                <div class="space-y-3 text-xs max-h-[65vh] overflow-y-auto modern-scroll">
                    <div class="cb-info-box p-3.5 space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E] block">Akademik & Progres</span>
                        <div class="flex justify-between items-center">
                            <span class="text-[#5C4331] font-semibold">Instrumen</span>
                            <span class="cb-pill cb-pill-peach text-[11px]" x-text="activeSiswa.instrumen"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[#5C4331] font-semibold">Status Keaktifan</span>
                            <span class="cb-pill text-[11px]"
                                  :class="activeSiswa.status === 'Aktif' ? 'cb-pill-green' : 'cb-pill-white'"
                                  x-text="activeSiswa.status"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[#5C4331] font-semibold">Tanggal Bergabung</span>
                            <span class="font-bold text-[#23150B]" x-text="activeSiswa.tgl_masuk"></span>
                        </div>
                    </div>

                    <div class="cb-info-box p-3.5 space-y-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E] block">Kontak & Domisili</span>
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-[#5C4331] font-semibold">No. HP / WhatsApp</span>
                            <span class="font-bold text-[#23150B]" x-text="activeSiswa.no_hp"></span>
                        </div>
                        <div class="pt-2 border-t border-[#E6E0D6] space-y-1">
                            <span class="text-[#5C4331] font-semibold block">Alamat Lengkap</span>
                            <p class="font-bold text-[#23150B] leading-relaxed" x-text="activeSiswa.alamat"></p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="modalDetail = false" class="cb-btn-dark px-5 py-2 text-xs font-extrabold cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Dashboard Owner')
@section('body_class', 'bg-[#F9F7F4] overflow-x-hidden')

@push('styles')
<style>
    .cb-task-table.cb-table-izin { min-width: 640px; }

    @media (max-width: 639.98px) {
        .cb-stat-card {
            padding: 0.875rem !important;
            border-radius: 18px !important;
        }

        .cb-stat-card .cb-pill {
            font-size: 9px !important;
            padding: 0.25rem 0.5rem !important;
        }

        .cb-stat-card .cb-circle-btn {
            width: 1.85rem !important;
            height: 1.85rem !important;
        }

        .cb-stat-card p.text-2xl,
        .cb-stat-card p.text-lg {
            font-size: 1rem !important;
            line-height: 1.25 !important;
        }

        .cb-orange-panel {
            border-radius: 22px !important;
        }
    }
</style>
@endpush

@section('navbar')
    @include('owner.navbar')
@endsection

@section('content')
    @php
        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $sekarang = \Carbon\Carbon::now();
        $labelTanggal = $namaHari[$sekarang->dayOfWeek] . ', ' . $sekarang->format('d') . ' ' . $namaBulan[(int) $sekarang->format('n')];

        $antreanLagu = ($projects ?? collect())->where('status_project', 'Menunggu Lagu Guru');

        $mappingHari = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        $hariIniText = $mappingHari[$sekarang->dayOfWeek] ?? '';
        $tanggalHariIni = $sekarang->toDateString();

        $sumberJadwal = (isset($jadwals) && ($jadwals ?? collect())->isNotEmpty())
            ? collect($jadwals)
            : collect($jadwalHariIni ?? []);

        $jadwalAktifList = $sumberJadwal->filter(function ($item) use ($tanggalHariIni) {
            $jenis = $item->jenis_kelas ?? 'Reguler';
            if ($jenis === 'Trial') {
                return !empty($item->tgl_trial) && \Carbon\Carbon::parse($item->tgl_trial)->toDateString() >= $tanggalHariIni;
            }
            return true;
        });

        $jadwalHariIniList = $jadwalAktifList->filter(function ($item) use ($hariIniText, $tanggalHariIni) {
            $jenis = $item->jenis_kelas ?? 'Reguler';
            if ($jenis === 'Trial') {
                return \Carbon\Carbon::parse($item->tgl_trial)->toDateString() === $tanggalHariIni;
            }
            return empty($item->hari) || strcasecmp(trim($item->hari), trim($hariIniText)) === 0;
        });

        $siswaRegulerBimbingan = $jadwalAktifList
            ->filter(fn($item) => ($item->jenis_kelas ?? 'Reguler') === 'Reguler' && !empty($item->siswa))
            ->unique('id_siswa');
    @endphp

    <div x-data="{
            showNoticePassword: {{ session()->has('show_password_notice') ? 'true' : 'false' }},
            modalReport: false,
            previewFoto: null,
            statusKehadiran: 'Hadir',
            activeJadwal: { id_jadwal: '', id_siswa: '', namaSiswa: '', hari: '', jam: '', pertemuan_ke: 1 },
            modalAjukanProject: false,
            activeProjectSiswa: { id_siswa: '', namaSiswa: '' }
         }"
         class="space-y-5 sm:space-y-6 text-[#23150B] w-full max-w-full overflow-x-clip">

        <!-- HERO HEADER RINGKAS -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 animate-fade-up">
            <div class="min-w-0">
                <h1 class="cb-heading text-xl sm:text-3xl font-extrabold leading-tight">
                    Dashboard Owner
                </h1>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Ringkasan manajerial kursus, jadwal mengajar hari ini, dan izin siswa.
                </p>
            </div>
            <div class="flex items-center justify-between sm:justify-end gap-2 shrink-0">
                <span class="cb-pill cb-pill-lime text-[11px] sm:text-xs !px-3.5 sm:!px-4 !py-2 tabular-nums">
                    {{ $labelTanggal }}
                </span>
                <a href="{{ route('pengajar.jadwal') }}"
                   title="Lihat Jadwal"
                   class="cb-circle-btn cb-circle-outline hover:bg-[#EC6907] hover:border-[#EC6907] hover:text-white transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- NOTIFIKASI SUKSES -->
        @if(session('success'))
            <div class="cb-alert-success px-4 sm:px-5 py-3.5 text-xs font-extrabold flex items-start sm:items-center justify-between gap-3 animate-fade-up"
                 x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-start sm:items-center gap-2.5 min-w-0">
                    <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#23150B] text-[#EDF277] flex items-center justify-center shrink-0 mt-0.5 sm:mt-0">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.6" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span class="break-words">{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false"
                        class="text-[#23150B] hover:opacity-60 font-extrabold text-lg leading-none px-1 cursor-pointer shrink-0"
                        aria-label="Tutup notifikasi">×</button>
            </div>
        @endif

        <!-- ERROR VALIDASI -->
        @if($errors->any())
            <div class="cb-alert-warning px-4 sm:px-5 py-3.5 text-xs font-semibold space-y-1 animate-fade-up">
                <p class="font-extrabold">Terjadi kesalahan:</p>
                <ul class="list-disc list-inside font-medium space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- PERINGATAN PASSWORD BAWAAN -->
        @if(session('warning_password'))
            <div class="cb-alert-warning px-4 sm:px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 animate-fade-up">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#EC6907] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h4 class="font-extrabold text-[#23150B] text-xs sm:text-sm">Peringatan Keamanan</h4>
                        <p class="text-xs mt-0.5 leading-relaxed text-[#5C4331]">
                            Anda masih menggunakan password bawaan (tanggal lahir). Segera perbarui password akun Anda.
                        </p>
                    </div>
                </div>
                <a href="{{ route('staf.profil') }}"
                   class="w-full sm:w-auto text-center px-4 py-2.5 sm:py-2 rounded-full bg-[#23150B] text-[#EDF277] text-xs font-extrabold whitespace-nowrap hover:bg-[#EC6907] hover:text-white transition shrink-0">
                    Ganti Password
                </a>
            </div>
        @endif

        <!-- STAT CARD RINGKASAN (MOBILE 2x2, DESKTOP 3 KOLOM 1 BARIS) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-5 animate-fade-up">

            <!-- Siswa Aktif -->
            <a href="{{ route('owner.laporan.akademik') }}" class="cb-stat-card cb-card-stone min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-lime">Akademik</span>
                    <span class="cb-circle-btn bg-[#F9F7F4] text-[#23150B] shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-3.5 sm:mt-5">
                    <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E] truncate">Siswa Aktif</p>
                    <p class="text-2xl sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $totalSiswaAktif ?? 0 }}
                        <span class="text-[11px] sm:text-xs font-bold text-[#7A6B5E]">Siswa</span>
                    </p>
                </div>
            </a>

            <!-- Pendapatan Bulan Ini -->
            <a href="{{ route('owner.laporan.keuangan') }}" class="cb-stat-card cb-card-dark min-w-0">
                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-peach">Keuangan</span>
                    <span class="cb-circle-btn bg-[#EDF277] text-[#23150B] shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M7 17L17 7M17 7H8M17 7v9"/>
                        </svg>
                    </span>
                </div>
                <div class="relative z-10 mt-3.5 sm:mt-5">
                    <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#C7B9AC] truncate">Pendapatan Bulan Ini</p>
                    <p class="text-lg sm:text-2xl font-extrabold mt-1 tabular-nums leading-tight break-words">
                        Rp {{ number_format($totalPendapatanBulanIni ?? 0, 0, ',', '.') }}
                    </p>
                </div>
            </a>

            <!-- Total Staf -->
            <a href="{{ route('owner.laporan.sdm') }}" class="cb-stat-card cb-card-orange min-w-0">
                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-white">Tim</span>
                    <span class="cb-circle-btn bg-[#23150B] text-[#EDF277] shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M7 17L17 7M17 7H8M17 7v9"/>
                        </svg>
                    </span>
                </div>
                <div class="relative z-10 mt-3.5 sm:mt-5">
                    <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-white/85 truncate">Total Staf</p>
                    <p class="text-2xl sm:text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $totalStaf ?? 0 }}
                        <span class="text-[11px] sm:text-xs font-bold text-white/85">Orang</span>
                    </p>
                </div>
            </a>

        </div>

        <!-- ANTREAN LAGU PROJECT VIDEO -->
        @if($antreanLagu->isNotEmpty())
            <section class="cb-orange-panel p-4 sm:p-7 space-y-4 animate-fade-up">
                <div class="flex flex-wrap items-start sm:items-center justify-between gap-2.5">
                    <div class="min-w-0">
                        <h2 class="text-base sm:text-xl font-extrabold text-white tracking-tight">
                            Antrean Judul Lagu Project
                        </h2>
                        <p class="text-xs font-medium text-white/85 mt-0.5">
                            Siswa yang sudah menyetujui project video dan menunggu judul lagu.
                        </p>
                    </div>
                    <span class="cb-pill cb-pill-lime text-xs !px-3.5 sm:!px-4 !py-1.5 sm:!py-2 tabular-nums shrink-0">
                        {{ $antreanLagu->count() }} Antrean
                    </span>
                </div>

                <div class="space-y-3">
                    @foreach($antreanLagu as $item)
                        <form action="{{ route('pengajar.project.ajukan_lagu', $item->id_project) }}" method="POST"
                              class="bg-[#F9F7F4] p-3.5 sm:p-4 rounded-[20px] sm:rounded-[22px] flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                            @csrf
                            @method('PUT')

                            <div class="min-w-0">
                                <p class="font-extrabold text-sm text-[#23150B] truncate">{{ $item->siswa->nama_lengkap ?? '-' }}</p>
                                <p class="text-[11px] font-semibold text-[#7A6B5E]">Tgl Konfirmasi: {{ \Carbon\Carbon::parse($item->tgl_pengajuan)->format('d M Y') }}</p>
                            </div>

                            <div class="flex flex-col sm:flex-row w-full md:w-auto items-stretch sm:items-center gap-2">
                                <input type="text" name="judul_lagu" placeholder="Masukkan judul lagu..." required
                                       class="cb-input w-full sm:w-64 px-3.5 py-2.5 sm:py-2 text-xs font-semibold">
                                <button type="submit" class="cb-btn-dark px-4 py-2.5 sm:py-2 text-xs font-extrabold whitespace-nowrap cursor-pointer">
                                    Ajukan ke Team Project
                                </button>
                            </div>
                        </form>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- JADWAL MENGAJAR ANDA HARI INI -->
        <section class="cb-orange-panel p-4 sm:p-7 space-y-4 sm:space-y-5 animate-fade-up delay-1 scroll-mt-6" id="jurnal">
            <div class="flex flex-wrap items-start sm:items-center justify-between gap-2.5">
                <div class="min-w-0">
                    <h2 class="text-base sm:text-xl font-extrabold text-white tracking-tight">
                        Jadwal Mengajar Hari Ini
                    </h2>
                    <p class="text-xs font-medium text-white/85 mt-0.5">
                        {{ $hariIni ?? $hariIniText }}, {{ $sekarang->translatedFormat('d F Y') }}
                        @if($jadwalHariIniList->count() > 1)
                            <span> • Geser untuk melihat semua</span>
                        @endif
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs !px-3.5 sm:!px-4 !py-1.5 sm:!py-2 tabular-nums shrink-0">
                    {{ $jadwalHariIniList->count() }} Kelas
                </span>
            </div>

            <div class="flex flex-nowrap gap-3.5 sm:gap-4 overflow-x-auto modern-scroll pb-2 snap-x snap-mandatory scroll-smooth -mx-1 px-1">
                @forelse($jadwalHariIniList as $jHariIni)
                    @php
                        $isTrial = ($jHariIni->jenis_kelas ?? 'Reguler') === 'Trial';
                        $namaMurid = $isTrial
                            ? ($jHariIni->pendaftaran->nama_lengkap ?? 'Calon Siswa Trial')
                            : ($jHariIni->siswa->nama_lengkap ?? '-');
                        $kontakMurid = $isTrial
                            ? ($jHariIni->pendaftaran->no_hp_siswa ?? '-')
                            : ($jHariIni->siswa->no_hp_siswa ?? $jHariIni->siswa->pendaftaran->no_hp_siswa ?? '-');

                        $cleanHp = preg_replace('/[^0-9]/', '', $kontakMurid);
                        if (str_starts_with($cleanHp, '0')) {
                            $waNumber = '62' . substr($cleanHp, 1);
                        } elseif (str_starts_with($cleanHp, '8')) {
                            $waNumber = '62' . $cleanHp;
                        } else {
                            $waNumber = $cleanHp;
                        }

                        $pertemuanBerikutnya = (!$isTrial && !empty($jHariIni->id_siswa))
                            ? \App\Models\PresensiSiswaJurnal::where('id_siswa', $jHariIni->id_siswa)
                                ->whereIn('status_kehadiran_siswa', ['Hadir', 'Alpha'])
                                ->count() + 1
                            : 1;
                    @endphp

                    <div class="w-[82vw] max-w-[300px] sm:w-[300px] shrink-0 snap-start bg-[#F9F7F4] p-4 sm:p-5 rounded-[22px] sm:rounded-[24px] space-y-3.5 flex flex-col justify-between text-[#23150B]">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2 text-xs font-bold">
                                <span class="cb-pill cb-pill-peach text-[10px] sm:text-[11px] tabular-nums whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($jHariIni->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jHariIni->jam_selesai)->format('H:i') }}
                                </span>
                                @if($isTrial)
                                    <span class="cb-pill cb-pill-purple text-[10px] whitespace-nowrap">
                                        Trial{{ !empty($jHariIni->tgl_trial) ? ' (' . \Carbon\Carbon::parse($jHariIni->tgl_trial)->format('d/m') . ')' : '' }}
                                    </span>
                                @else
                                    <span class="cb-pill cb-pill-green text-[10px] whitespace-nowrap">
                                        Reguler
                                    </span>
                                @endif
                            </div>

                            <h4 class="font-extrabold text-sm sm:text-base text-[#23150B] truncate" title="{{ $namaMurid }}">
                                {{ $namaMurid }}
                            </h4>

                            <div class="flex items-center justify-between gap-2 text-[11px]">
                                <span class="truncate font-semibold text-[#7A6B5E]">Ruangan: <strong class="text-[#23150B]">{{ $jHariIni->kelas->nama_kelas ?? 'Studio Vokal' }}</strong></span>
                                @if(!empty($waNumber))
                                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer"
                                       class="cb-btn-wa px-2.5 py-1 text-[10px] font-extrabold whitespace-nowrap shrink-0">
                                        WhatsApp
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if(!$isTrial)
                            <div class="space-y-2 pt-3 border-t border-[#E6E0D6]">
                                <button type="button"
                                        @click="modalReport = true; previewFoto = null; statusKehadiran = 'Hadir'; activeJadwal = {
                                            id_jadwal: '{{ $jHariIni->id_jadwal }}',
                                            id_siswa: '{{ $jHariIni->id_siswa }}',
                                            namaSiswa: '{{ addslashes($namaMurid) }}',
                                            hari: '{{ $jHariIni->hari }}',
                                            jam: '{{ \Carbon\Carbon::parse($jHariIni->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jHariIni->jam_selesai)->format('H:i') }}',
                                            pertemuan_ke: {{ $pertemuanBerikutnya }}
                                        }"
                                        class="cb-btn-orange w-full py-2.5 sm:py-2 text-xs font-extrabold cursor-pointer">
                                    Isi Report
                                </button>

                                <button type="button"
                                        @click="modalAjukanProject = true; activeProjectSiswa = {
                                            id_siswa: '{{ $jHariIni->id_siswa }}',
                                            namaSiswa: '{{ addslashes($namaMurid) }}'
                                        }"
                                        class="cb-btn-stone w-full py-2.5 sm:py-2 text-xs font-extrabold cursor-pointer">
                                    Ajukan Project Video
                                </button>
                            </div>
                        @else
                            <div class="w-full bg-[#EFECE6] text-[#5C4331] text-[11px] font-bold py-2.5 px-3 rounded-2xl text-center">
                                Sesi Perkenalan & Evaluasi Trial
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="w-full py-10 px-4 text-center bg-[#F9F7F4] rounded-[22px] text-xs font-bold text-[#7A6B5E]">
                        Tidak ada jadwal kelas mengajar untuk Anda hari ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- REKAP IZIN SISWA (TABEL SERAGAM DENGAN DASHBOARD OPERASIONAL) -->
        <section id="rekap-izin-siswa" class="cb-orange-panel p-4 sm:p-7 animate-fade-up delay-2 scroll-mt-6">
            <div class="flex flex-wrap items-start sm:items-center justify-between gap-2.5 mb-4">
                <div class="min-w-0">
                    <h2 class="text-base sm:text-xl font-extrabold text-white tracking-tight">
                        Rekap Izin Siswa
                    </h2>
                    <p class="text-xs font-medium text-white/85 mt-0.5">
                        Izin yang tercatat tidak mengurangi kuota pertemuan siswa.
                    </p>
                </div>

                <span class="cb-pill cb-pill-lime text-xs !px-3.5 sm:!px-4 !py-1.5 sm:!py-2 tabular-nums shrink-0">
                    {{ ($daftarIzinPengajar ?? collect())->count() }} Riwayat
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs -mx-1 px-1">
                <table class="cb-task-table cb-table-izin text-left">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Jadwal</th>
                            <th>Alasan Izin</th>
                            <th class="text-center">Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($daftarIzinPengajar ?? collect()) as $izin)
                            @php
                                $alasan = $izin->alasan_izin ?? $izin->catatan_progres_belajar ?? '-';
                                $buktiUrl = !empty($izin->foto_presensi)
                                    ? (\Illuminate\Support\Str::startsWith($izin->foto_presensi, ['http://', 'https://'])
                                        ? $izin->foto_presensi
                                        : asset('images/presensi/' . ltrim($izin->foto_presensi, '/')))
                                    : null;
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap">
                                    <span class="cb-pill cb-pill-lime tabular-nums">
                                        {{ \Carbon\Carbon::parse($izin->tgl_pertemuan)->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="font-extrabold text-white text-[13px]">{{ $izin->siswa->nama_lengkap ?? $izin->siswa->nama_panggilan ?? $izin->id_siswa }}</div>
                                    <div class="text-[11px] font-medium text-[#FFE4CC] mt-0.5">{{ $izin->instrumen->nama_instrumen ?? ($izin->siswa->instrumen->nama_instrumen ?? 'Musik') }}</div>
                                </td>
                                <td class="font-bold text-white/95 whitespace-nowrap">
                                    @if($izin->jadwal)
                                        {{ $izin->jadwal->hari }} ({{ \Carbon\Carbon::parse($izin->jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($izin->jadwal->jam_selesai)->format('H:i') }})
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-[#FFF3E8] max-w-xs leading-relaxed">
                                    {{ $alasan }}
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    @if($buktiUrl)
                                        <a href="{{ $buktiUrl }}" target="_blank" rel="noopener noreferrer" class="cb-proof-btn">
                                            <span>Lihat</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M7 17L17 7M17 7H8M17 7v9"/>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="text-white/50 font-bold">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <p class="text-xs font-bold text-[#5C4331]">Belum ada pengajuan izin siswa untuk jadwal Anda.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Modal Peringatan Password -->
        <div x-show="showNoticePassword" x-cloak class="cb-backdrop flex items-center justify-center p-3 sm:p-4">
            <div class="cb-modal-card max-w-md w-full p-5 sm:p-8 text-center space-y-5">
                <div class="w-14 h-14 sm:w-16 sm:h-16 bg-[#EDF277] text-[#23150B] rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">
                    !
                </div>
                <div class="space-y-2">
                    <h3 class="text-lg sm:text-xl font-extrabold text-[#23150B]">Peringatan Keamanan Akun</h3>
                    <p class="text-xs text-[#5C4331] leading-relaxed">
                        Halo <strong>{{ Auth::user()->nama_lengkap }}</strong>! Anda saat ini masih menggunakan password default tanggal lahir. Demi keamanan akun Anda, mohon segera perbarui password Anda.
                    </p>
                </div>
                <div class="pt-2 space-y-2.5">
                    <a href="{{ route('staf.profil') }}" class="cb-btn-orange w-full py-3 px-4 text-xs font-extrabold flex items-center justify-center">
                        Ganti Password Sekarang
                    </a>
                    <button type="button" @click="showNoticePassword = false" class="cb-btn-stone w-full py-2.5 px-4 text-xs font-extrabold cursor-pointer">
                        Ingatkan Saya Nanti
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Isi Daily Report -->
        <div x-show="modalReport" x-cloak class="cb-backdrop flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
            <div @click.outside="modalReport = false; previewFoto = null" class="cb-modal-card max-w-lg w-full p-5 sm:p-7 space-y-5 max-h-[90dvh] overflow-y-auto modern-scroll">
                <div class="flex items-start justify-between gap-3 border-b-2 border-[#E6E0D6] pb-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="cb-pill cb-pill-stone text-[10px]">Jurnal Pertemuan</span>
                            <span class="cb-pill cb-pill-peach text-[10px]" x-text="'Pertemuan Ke-' + activeJadwal.pertemuan_ke"></span>
                        </div>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#23150B] mt-1.5 truncate" x-text="activeJadwal.namaSiswa"></h3>
                        <p class="text-xs text-[#7A6B5E] font-semibold" x-text="activeJadwal.hari + ' • ' + activeJadwal.jam"></p>
                    </div>
                    <button type="button" @click="modalReport = false; previewFoto = null" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center cursor-pointer shrink-0">✕</button>
                </div>

                <form action="{{ route('pengajar.report.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    <input type="hidden" name="id_jadwal" :value="activeJadwal.id_jadwal">
                    <input type="hidden" name="id_siswa" :value="activeJadwal.id_siswa">
                    <input type="hidden" name="tgl_pertemuan" value="{{ date('Y-m-d') }}">

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Status Kehadiran Siswa *</label>
                        <select name="status_kehadiran_siswa" x-model="statusKehadiran" required class="cb-select w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Alpha">Alpha (Tanpa Keterangan)</option>
                        </select>
                    </div>

                    <div x-show="statusKehadiran === 'Izin'" x-transition class="space-y-1.5">
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331]">Alasan Izin Siswa *</label>
                        <textarea name="alasan_izin" rows="3" :required="statusKehadiran === 'Izin'"
                                  placeholder="Tuliskan alasan izin siswa (misal: Sakit, acara keluarga, ujian sekolah)..."
                                  class="cb-input w-full px-4 py-2.5 text-sm"></textarea>
                        <p class="text-[10px] text-[#7A6B5E] font-semibold">* Status Izin tidak mengurangi kuota pertemuan siswa.</p>
                    </div>

                    <template x-if="statusKehadiran !== 'Izin'">
                        <div class="space-y-4">
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                    Materi / Lagu Latihan Hari Ini <span x-show="statusKehadiran === 'Hadir'">*</span>
                                </label>
                                <input type="text" name="materi_lagu" :required="statusKehadiran === 'Hadir'"
                                       placeholder="Contoh: Tangga nada C Mayor & latihan tempo"
                                       class="cb-input w-full px-4 py-2.5 text-sm">
                            </div>
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                    Catatan Progres Belajar / Evaluasi <span x-show="statusKehadiran === 'Hadir'">*</span>
                                </label>
                                <textarea name="catatan_progres_belajar" rows="3" :required="statusKehadiran === 'Hadir'"
                                          placeholder="Tuliskan progres siswa, kendala, atau latihan yang perlu diulang di rumah..."
                                          class="cb-input w-full px-4 py-2.5 text-sm"></textarea>
                            </div>
                        </div>
                    </template>

                    <div class="space-y-1.5">
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331]"
                               x-text="statusKehadiran === 'Izin' ? 'Foto Bukti Izin / Surat (Opsional)' : 'Foto Dokumentasi Kelas / Presensi Siswa'"></label>
                        <input type="file" name="foto_presensi" accept="image/jpeg,image/png,image/jpg,image/webp"
                               @change="const file = $event.target.files[0]; previewFoto = file ? URL.createObjectURL(file) : null;"
                               class="cb-input w-full px-3 py-2 text-xs file:cursor-pointer file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-extrabold file:bg-[#EC6907] file:text-white">
                        <p class="text-[10px] text-[#7A6B5E]">Format JPG/PNG/WEBP (Maks. 3MB).</p>

                        <template x-if="previewFoto">
                            <div class="mt-2 relative inline-block">
                                <img :src="previewFoto" alt="Preview Foto Presensi" class="h-28 w-auto rounded-xl object-cover border-2 border-[#E6E0D6]">
                            </div>
                        </template>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-3 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalReport = false; previewFoto = null" class="cb-btn-stone px-4 py-2.5 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-5 py-2.5 font-extrabold cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Ajukan Project Video -->
        <div x-show="modalAjukanProject" x-cloak class="cb-backdrop flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
            <div @click.outside="modalAjukanProject = false" class="cb-modal-card max-w-md w-full p-5 sm:p-7 space-y-5 max-h-[90dvh] overflow-y-auto modern-scroll">
                <div class="flex items-start justify-between gap-3 border-b-2 border-[#E6E0D6] pb-4">
                    <div class="min-w-0">
                        <span class="cb-pill cb-pill-peach text-[10px]">Penawaran Project</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#23150B] mt-1">Ajukan Project Video</h3>
                        <p class="text-xs text-[#7A6B5E] mt-0.5">Kirim penawaran pembuatan video ke dashboard siswa.</p>
                    </div>
                    <button type="button" @click="modalAjukanProject = false" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center cursor-pointer shrink-0">✕</button>
                </div>

                <form action="{{ route('pengajar.project.ajukan') }}" method="POST" class="space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Siswa Tujuan *</label>
                        <template x-if="activeProjectSiswa.id_siswa">
                            <div>
                                <input type="hidden" name="id_siswa" :value="activeProjectSiswa.id_siswa">
                                <input type="text" :value="activeProjectSiswa.namaSiswa" readonly class="cb-input w-full px-4 py-2.5 text-sm font-bold opacity-80 cursor-not-allowed">
                            </div>
                        </template>
                        <template x-if="!activeProjectSiswa.id_siswa">
                            <select name="id_siswa" required class="cb-select w-full px-4 py-2.5 text-sm font-semibold">
                                <option value="">-- Pilih Siswa Reguler Bimbingan --</option>
                                @foreach($siswaRegulerBimbingan as $jSiswa)
                                    <option value="{{ $jSiswa->id_siswa }}">
                                        {{ $jSiswa->siswa->nama_lengkap ?? '-' }} ({{ $jSiswa->siswa->instrumen->nama_instrumen ?? 'Musik' }})
                                    </option>
                                @endforeach
                            </select>
                        </template>
                    </div>

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Judul Lagu yang Dikuasai *</label>
                        <input type="text" name="judul_lagu" required placeholder="Contoh: River Flows in You - Yiruma" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-3 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalAjukanProject = false" class="cb-btn-stone px-4 py-2.5 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-5 py-2.5 font-extrabold cursor-pointer">Kirim Penawaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('pendapatanChart');
            if (!canvas || typeof Chart === 'undefined') return;

            const isMobile = window.innerWidth < 640;
            const ctx = canvas.getContext('2d');
            const dataPendapatan = @json($pendapatanBulanan ?? array_fill(0, 12, 0));

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: dataPendapatan,
                        backgroundColor: '#EDF277',
                        borderRadius: isMobile ? 8 : 12,
                        borderSkipped: false,
                        hoverBackgroundColor: '#23150B'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#23150B',
                            padding: 12,
                            cornerRadius: 12,
                            callbacks: {
                                label: function (context) {
                                    return ' Rp ' + Number(context.raw || 0).toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255,255,255,0.16)' },
                            border: { display: false },
                            ticks: {
                                maxTicksLimit: isMobile ? 4 : 6,
                                font: { family: 'Montserrat', size: isMobile ? 9 : 11, weight: '600' },
                                color: '#FFE4CC',
                                callback: function (value) {
                                    if (isMobile && value >= 1000000) {
                                        return 'Rp ' + (value / 1000000).toFixed(1).replace('.', ',') + 'jt';
                                    }
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: {
                                autoSkip: false,
                                maxRotation: isMobile ? 45 : 0,
                                minRotation: isMobile ? 45 : 0,
                                font: { family: 'Montserrat', size: isMobile ? 9 : 11, weight: '700' },
                                color: '#FFFFFF'
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
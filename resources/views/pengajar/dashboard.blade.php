@extends('layouts.app')

@section('title', 'Dashboard Pengajar')
@section('body_class', 'bg-[#F9F7F4] text-[#23150B] flex flex-col lg:flex-row')

@push('styles')
<style>
    .cb-file-input {
        background: #EFECE6;
        border: 1.5px solid #D7CFC4;
        border-radius: 18px;
        padding: 6px;
        color: #5C4331;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .cb-file-input:focus-within {
        border-color: #EC6907;
        background: #FFFFFF;
    }

    .cb-file-input::file-selector-button,
    .cb-file-input::-webkit-file-upload-button {
        background: #23150B;
        color: #FFFFFF;
        border: none;
        border-radius: 9999px;
        padding: 8px 14px;
        margin-right: 12px;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .cb-file-input::file-selector-button:hover,
    .cb-file-input::-webkit-file-upload-button:hover {
        background: #EC6907;
    }
</style>
@endpush

@section('navbar')
    @include('pengajar.navbar')
@endsection

@section('content')
    <div x-data="{
            showNoticePassword: {{ session()->has('show_password_notice') ? 'true' : 'false' }},
            modalReport: false,
            previewFoto: null,
            statusKehadiran: 'Hadir',
            activeJadwal: { id_jadwal: '', id_siswa: '', namaSiswa: '', hari: '', jam: '', pertemuan_ke: 1 },
            modalAjukanProject: false,
            activeProjectSiswa: { id_siswa: '', namaSiswa: '' }
         }"
         class="space-y-6 text-[#23150B]">

        @if(session('success'))
            <div class="cb-alert-success px-5 py-3.5 text-xs font-extrabold flex items-center justify-between animate-fade-up" x-data="{ show: true }" x-show="show">
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-full bg-[#23150B] text-[#EDF277] flex items-center justify-center text-xs font-extrabold shrink-0">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="cursor-pointer text-[#23150B] hover:opacity-70 font-extrabold text-base leading-none p-1">×</button>
            </div>
        @endif

        @if($errors->any())
            <div class="cb-alert-warning px-5 py-3.5 text-xs font-bold space-y-1 border border-[#EC6907]/40 animate-fade-up">
                <p class="font-extrabold text-[#23150B]">Terjadi kesalahan:</p>
                <ul class="list-disc list-inside text-[#5C4331]">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('warning_password'))
            <div class="cb-info-box p-4 flex items-start gap-3 animate-fade-up">
                <div class="w-9 h-9 rounded-full bg-[#EDF277] text-[#23150B] flex items-center justify-center shrink-0 font-extrabold">!</div>
                <div class="text-xs">
                    <h4 class="font-extrabold text-sm text-[#23150B]">Peringatan Keamanan</h4>
                    <p class="mt-0.5 text-[#5C4331]">
                        Anda masih menggunakan password bawaan (tanggal lahir). Silakan ganti di menu
                        <a href="{{ route('staf.profil') }}" class="font-extrabold text-[#EC6907] underline">Profil</a>.
                    </p>
                </div>
            </div>
        @endif

        @php
            $mappingHari = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
            $hariIniText = $mappingHari[\Carbon\Carbon::now()->dayOfWeek] ?? '';
            $tanggalHariIni = \Carbon\Carbon::now()->toDateString();
            $pertemuanMap = $pertemuanBerikutnyaMap ?? [];

            $jadwalAktifList = ($jadwals ?? collect())->filter(function ($item) use ($tanggalHariIni) {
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
                return strcasecmp(trim($item->hari), trim($hariIniText)) === 0;
            });

            $jumlahRegulerHariIni = $jadwalHariIniList->filter(fn($item) => ($item->jenis_kelas ?? 'Reguler') !== 'Trial')->count();
            $jumlahTrialHariIni   = $jadwalHariIniList->filter(fn($item) => ($item->jenis_kelas ?? 'Reguler') === 'Trial')->count();

            $siswaRegulerBimbingan = $jadwalAktifList
                ->filter(fn($item) => ($item->jenis_kelas ?? 'Reguler') === 'Reguler' && !empty($item->siswa))
                ->unique('id_siswa');
        @endphp

        <!-- PANEL UTAMA: JADWAL MENGAJAR HARI INI -->
        <section id="jurnal" class="cb-orange-panel p-5 sm:p-7 space-y-5 animate-fade-up">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-white/20 pb-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-lg sm:text-2xl font-extrabold tracking-tight text-white">
                            Jadwal Mengajar Hari Ini
                        </h1>
                        @if($jadwalHariIniList->isNotEmpty())
                            <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-white text-[10px] font-bold">
                                {{ $jumlahRegulerHariIni }} Reguler • {{ $jumlahTrialHariIni }} Trial
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-white/90">
                        Hari ini: <strong class="text-[#EDF277]">{{ $hariIniText }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</strong>
                        @if($jadwalHariIniList->count() > 1)
                            <span class="text-white/75">• Geser ke samping untuk melihat semua</span>
                        @endif
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs !px-3.5 !py-1.5 tabular-nums shrink-0">
                    {{ $jadwalHariIniList->count() }} Kelas Hari Ini
                </span>
            </div>

            <div class="flex flex-nowrap gap-4 overflow-x-auto modern-scroll pb-3 snap-x snap-mandatory scroll-smooth">
                @forelse($jadwalHariIniList as $jHariIni)
                    @php
                        $isTrial = ($jHariIni->jenis_kelas ?? 'Reguler') === 'Trial';
                        $namaMurid = $isTrial
                            ? ($jHariIni->pendaftaran->nama_lengkap ?? 'Calon Siswa Trial')
                            : ($jHariIni->siswa->nama_lengkap ?? '-');
                        $kontakMurid = $isTrial
                            ? ($jHariIni->pendaftaran->no_hp_siswa ?? '-')
                            : ($jHariIni->siswa->no_hp_siswa ?? $jHariIni->siswa->pendaftaran->no_hp_siswa ?? '-');
                        $namaInstrumen = $jHariIni->instrumen->nama_instrumen
                            ?? ($isTrial
                                ? ($jHariIni->pendaftaran->instrumen1->nama_instrumen ?? 'Trial')
                                : ($jHariIni->siswa->instrumen->nama_instrumen ?? 'Musik'));

                        $cleanHp = preg_replace('/[^0-9]/', '', $kontakMurid);
                        if (str_starts_with($cleanHp, '0')) {
                            $waNumber = '62' . substr($cleanHp, 1);
                        } elseif (str_starts_with($cleanHp, '8')) {
                            $waNumber = '62' . $cleanHp;
                        } else {
                            $waNumber = $cleanHp;
                        }

                        $jamLabel = \Carbon\Carbon::parse($jHariIni->jam_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($jHariIni->jam_selesai)->format('H:i');

                        $pertemuanBerikutnya = (!$isTrial && !empty($jHariIni->id_siswa))
                            ? ($pertemuanMap[(string) $jHariIni->id_siswa] ?? 1)
                            : 1;
                    @endphp

                    <div style="border-radius: 24px;"
                         class="w-[285px] sm:w-[320px] shrink-0 snap-start overflow-hidden bg-[#F9F7F4] border-2 border-[#E6E0D6] hover:border-[#23150B]/25 hover:-translate-y-0.5 transition-all text-[#23150B] p-5 flex flex-col justify-between gap-4 shadow-sm">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2 text-xs font-extrabold">
                                <span class="cb-pill cb-pill-peach tabular-nums">
                                    {{ $jamLabel }}
                                </span>
                                @if($isTrial)
                                    <span class="cb-pill cb-pill-purple text-[10px]">
                                        Trial • {{ \Carbon\Carbon::parse($jHariIni->tgl_trial)->format('d/m') }}
                                    </span>
                                @else
                                    <span class="cb-pill cb-pill-green text-[10px]">
                                        Ke-{{ $pertemuanBerikutnya }}
                                    </span>
                                @endif
                            </div>

                            <div class="space-y-1">
                                <h3 class="font-extrabold text-base text-[#23150B] truncate" title="{{ $namaMurid }}">
                                    {{ $namaMurid }}
                                </h3>
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="cb-pill cb-pill-sky text-[10px]">{{ $namaInstrumen }}</span>
                                    <span class="text-[11px] font-semibold text-[#7A6B5E]">
                                        {{ $isTrial ? 'Kelas Trial' : 'Reguler' }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 text-[11px] text-[#7A6B5E] bg-white border border-[#E6E0D6] rounded-2xl px-3.5 py-2.5">
                                <span class="truncate font-semibold">
                                    Ruangan: <strong class="text-[#23150B]">{{ $jHariIni->kelas->nama_kelas ?? '-' }}</strong>
                                </span>
                                @if(!empty($waNumber))
                                    <a href="https://wa.me/{{ $waNumber }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="cb-btn-wa px-3 py-1 text-[10px] font-extrabold shrink-0">
                                        WhatsApp
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if(!$isTrial)
                            <div class="space-y-2 pt-3 border-t border-[#E6E0D6]">
                                <button type="button"
                                        @click="modalReport = true; previewFoto = null; statusKehadiran = 'Hadir'; activeJadwal = {
                                            id_jadwal: @js($jHariIni->id_jadwal),
                                            id_siswa: @js($jHariIni->id_siswa),
                                            namaSiswa: @js($namaMurid),
                                            hari: @js($jHariIni->hari),
                                            jam: @js($jamLabel),
                                            pertemuan_ke: {{ $pertemuanBerikutnya }}
                                        }"
                                        class="cb-btn-orange w-full py-2.5 px-3.5 text-xs font-extrabold cursor-pointer">
                                    Isi Report
                                </button>

                                <button type="button"
                                        @click="modalAjukanProject = true; activeProjectSiswa = {
                                            id_siswa: @js($jHariIni->id_siswa),
                                            namaSiswa: @js($namaMurid)
                                        }"
                                        class="cb-btn-stone w-full py-2 px-3.5 text-xs font-extrabold cursor-pointer">
                                    Ajukan Project Video
                                </button>
                            </div>
                        @else
                            <div class="pt-3 border-t border-[#E6E0D6]">
                                <div class="cb-pill cb-pill-purple w-full justify-center py-2 text-[11px]">
                                    Sesi Perkenalan & Evaluasi Trial
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div style="border-radius: 22px;"
                         class="w-full py-10 text-center overflow-hidden bg-[#F9F7F4] text-xs font-bold text-[#5C4331]">
                        Tidak ada jadwal kelas mengajar untuk Anda hari ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- IZIN SISWA ANDA -->
        <section class="cb-orange-panel p-5 sm:p-7 space-y-4 animate-fade-up">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/20 pb-4">
                <h2 class="text-base sm:text-lg font-extrabold tracking-wide uppercase text-white">
                    Izin Siswa Anda
                </h2>
                <span class="cb-pill cb-pill-lime text-xs tabular-nums">
                    {{ ($daftarIzinPengajar ?? collect())->count() }} Riwayat
                </span>
            </div>

            <div class="space-y-3">
                @forelse(($daftarIzinPengajar ?? collect()) as $izin)
                    @php
                        $alasan = $izin->alasan_izin ?? $izin->catatan_progres_belajar ?? '-';
                        $buktiUrl = !empty($izin->foto_presensi)
                            ? (\Illuminate\Support\Str::startsWith($izin->foto_presensi, ['http://', 'https://'])
                                ? $izin->foto_presensi
                                : asset('images/presensi/' . ltrim($izin->foto_presensi, '/')))
                            : null;
                    @endphp
                    <div style="border-radius: 22px;"
                         class="bg-[#F9F7F4] border border-[#E6E0D6] overflow-hidden p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-[#23150B]">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-extrabold text-sm">
                                    {{ $izin->siswa->nama_lengkap ?? $izin->siswa->nama_panggilan ?? $izin->id_siswa }}
                                </span>
                                <span class="cb-pill cb-pill-sky text-[10px]">
                                    {{ $izin->instrumen->nama_instrumen ?? ($izin->siswa->instrumen->nama_instrumen ?? 'Musik') }}
                                </span>
                            </div>
                            <p class="text-[#7A6B5E] font-semibold">
                                {{ \Carbon\Carbon::parse($izin->tgl_pertemuan)->translatedFormat('d M Y') }}
                                @if($izin->jadwal)
                                    • {{ $izin->jadwal->hari }} ({{ \Carbon\Carbon::parse($izin->jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($izin->jadwal->jam_selesai)->format('H:i') }})
                                @endif
                            </p>
                            <p class="bg-[#EFECE6] px-3 py-2 rounded-2xl text-[#5C4331] font-medium">
                                Alasan: {{ $alasan }}
                            </p>
                        </div>

                        <div class="flex sm:flex-col items-end gap-2 shrink-0">
                            <span class="cb-pill cb-pill-sky text-[10px]">Izin</span>
                            @if($buktiUrl)
                                <a href="{{ $buktiUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="cb-btn-dark px-3 py-1.5 text-[11px] font-extrabold">
                                    Lihat Bukti
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="border-radius: 22px;"
                         class="bg-[#F9F7F4] overflow-hidden py-8 text-center text-xs font-bold text-[#5C4331]">
                        Belum ada pengajuan izin siswa untuk jadwal Anda.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- MODAL PERINGATAN PASSWORD -->
        <div x-show="showNoticePassword" x-cloak class="cb-backdrop flex items-center justify-center p-4">
            <div class="cb-modal-card max-w-md w-full p-6 sm:p-7 text-center space-y-5">
                <div class="w-14 h-14 bg-[#EDF277] text-[#23150B] rounded-full flex items-center justify-center mx-auto text-xl font-extrabold">!</div>
                <div class="space-y-1.5">
                    <h3 class="text-lg font-extrabold text-[#23150B]">Peringatan Keamanan Akun</h3>
                    <p class="text-xs text-[#5C4331] leading-relaxed">
                        Halo <strong>{{ Auth::user()->nama_lengkap }}</strong>, Anda masih menggunakan password bawaan tanggal lahir. Segera perbarui password Anda.
                    </p>
                </div>
                <div class="space-y-2">
                    <a href="{{ route('staf.profil') }}" class="cb-btn-orange w-full py-3 text-xs font-extrabold">
                        Ganti Password Sekarang
                    </a>
                    <button type="button" @click="showNoticePassword = false" class="cb-btn-stone w-full py-2.5 text-xs font-extrabold cursor-pointer">
                        Ingatkan Nanti
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL ISI REPORT -->
        <div x-show="modalReport" x-cloak class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto">
            <div @click.outside="modalReport = false; previewFoto = null" class="cb-modal-card max-w-lg w-full p-6 sm:p-7 space-y-5 max-h-[90vh] overflow-y-auto modern-scroll">
                <div class="flex items-start justify-between border-b-2 border-[#E6E0D6] pb-4">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="cb-pill cb-pill-dark text-[10px]">Jurnal Pertemuan</span>
                            <span class="cb-pill cb-pill-lime text-[10px]" x-text="'Pertemuan Ke-' + activeJadwal.pertemuan_ke"></span>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#23150B] mt-1.5" x-text="activeJadwal.namaSiswa"></h3>
                        <p class="text-xs text-[#7A6B5E] font-semibold" x-text="activeJadwal.hari + ' • ' + activeJadwal.jam"></p>
                    </div>
                    <button type="button" @click="modalReport = false; previewFoto = null" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center cursor-pointer">✕</button>
                </div>

                <form action="{{ route('pengajar.report.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    <input type="hidden" name="id_jadwal" :value="activeJadwal.id_jadwal">
                    <input type="hidden" name="id_siswa" :value="activeJadwal.id_siswa">
                    <input type="hidden" name="tgl_pertemuan" value="{{ date('Y-m-d') }}">

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Status Kehadiran Siswa *</label>
                        <select name="status_kehadiran_siswa" x-model="statusKehadiran" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Alpha">Alpha (Tanpa Keterangan)</option>
                        </select>
                    </div>

                    <div x-show="statusKehadiran === 'Izin'" x-transition class="space-y-1.5">
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331]">Alasan Izin Siswa *</label>
                        <textarea name="alasan_izin" rows="3" :required="statusKehadiran === 'Izin'" class="cb-input w-full px-4 py-2.5 text-sm"></textarea>
                    </div>

                    <template x-if="statusKehadiran !== 'Izin'">
                        <div class="space-y-4">
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Materi / Lagu Latihan *</label>
                                <input type="text" name="materi_lagu" :required="statusKehadiran === 'Hadir'" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Catatan Progres Belajar *</label>
                                <textarea name="catatan_progres_belajar" rows="3" :required="statusKehadiran === 'Hadir'" class="cb-input w-full px-4 py-2.5 text-sm"></textarea>
                            </div>
                        </div>
                    </template>

                    <div class="space-y-1.5">
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331]">Foto Dokumentasi / Bukti</label>
                                <input type="file"
                                    name="foto_presensi"
                                    accept="image/jpeg,image/png,image/jpg,image/webp"
                                    @change="const file = $event.target.files[0]; previewFoto = file ? URL.createObjectURL(file) : null;"
                                    class="cb-file-input w-full text-xs font-semibold cursor-pointer">
                               <template x-if="previewFoto">
                            <img :src="previewFoto" alt="Preview" class="h-28 w-auto rounded-2xl object-cover border border-[#E6E0D6] mt-2">
                        </template>
                    </div>

                    <div class="flex justify-end gap-2.5 pt-3 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalReport = false; previewFoto = null" class="cb-btn-stone px-4 py-2.5 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-6 py-2.5 font-extrabold cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL AJUKAN PROJECT VIDEO -->
        <div x-show="modalAjukanProject" x-cloak class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto">
            <div @click.outside="modalAjukanProject = false" class="cb-modal-card max-w-md w-full p-6 sm:p-7 space-y-5">
                <div class="flex items-start justify-between border-b-2 border-[#E6E0D6] pb-4">
                    <div>
                        <span class="cb-pill cb-pill-peach text-[10px]">Penawaran Project</span>
                        <h3 class="text-lg font-extrabold text-[#23150B] mt-1">Ajukan Project Video</h3>
                    </div>
                    <button type="button" @click="modalAjukanProject = false" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center cursor-pointer">✕</button>
                </div>

                <form action="{{ route('pengajar.project.ajukan') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Siswa Tujuan *</label>
                        <template x-if="activeProjectSiswa.id_siswa">
                            <div>
                                <input type="hidden" name="id_siswa" :value="activeProjectSiswa.id_siswa">
                                <input type="text" :value="activeProjectSiswa.namaSiswa" readonly class="cb-input w-full px-4 py-2.5 text-sm font-bold opacity-80">
                            </div>
                        </template>
                        <template x-if="!activeProjectSiswa.id_siswa">
                            <select name="id_siswa" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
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
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Judul Lagu *</label>
                        <input type="text" name="judul_lagu" required placeholder="Contoh: River Flows in You - Yiruma" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>

                    <div class="flex justify-end gap-2.5 pt-3 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalAjukanProject = false" class="cb-btn-stone px-4 py-2.5 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-6 py-2.5 font-extrabold cursor-pointer">Kirim Penawaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
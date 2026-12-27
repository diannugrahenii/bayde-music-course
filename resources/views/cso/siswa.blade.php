@extends('layouts.app')

@section('title', 'Manajemen Data Siswa')
@section('body_class', 'bg-[#F9F7F4]')

@push('styles')
<style>
    .cb-task-table.cb-table-siswa { min-width: 820px; }
</style>
@endpush

@section('navbar')
    @include('cso.navbar')
@endsection

@section('content')
    <div x-data="{
        modalNotifSukses: {{ (session('success') && !session('reset_password_result')) ? 'true' : 'false' }},
        modalNotifError: {{ $errors->any() ? 'true' : 'false' }},
        modalResetPassword: {{ session('reset_password_result') ? 'true' : 'false' }},
        activeTab: 'Aktif',
        searchQuery: ''
    }" class="space-y-6 text-[#23150B]">

        @php
            $jumlahKuotaMenipis = collect($siswaList)->filter(function ($s) {
                return $s->status_keaktifan === 'Aktif' && ($s->sisa_kuota ?? 0) <= 1;
            })->count();

            $jumlahCourseBaru = isset($pengajuanCourseBaru) ? $pengajuanCourseBaru->count() : 0;
        @endphp

        <!-- HERO HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 animate-fade-up">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight">
                        Manajemen Data Siswa
                    </h1>
                    <span class="cb-pill cb-pill-lime text-[11px] !px-3.5 !py-1.5 tabular-nums">
                        {{ count($siswaList ?? []) }} Siswa
                    </span>
                </div>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Kelola informasi profil, keaktifan belajar, kuota sesi, dan pengajuan course baru.
                </p>
            </div>
        </div>

        @if($jumlahCourseBaru > 0)
            <div id="pengajuan-course-baru"
                 class="cb-orange-panel p-5 sm:p-6 space-y-3.5 animate-fade-up delay-1"
                 x-data="{ modalSetujui: null, modalTolak: null }">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-white/20 pb-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="text-sm font-extrabold uppercase tracking-wider text-white">
                                Pengajuan Course Baru Menunggu Persetujuan
                            </h2>
                            <span class="cb-pill cb-pill-lime text-[10px] tabular-nums">
                                {{ $jumlahCourseBaru }}
                            </span>
                        </div>
                        <p class="text-xs font-medium text-white/85 mt-0.5">
                            Menyetujui akan membuat jadwal baru terpisah tanpa menimpa instrumen utama siswa.
                        </p>
                    </div>
                </div>

                <div class="space-y-2.5">
                    @foreach($pengajuanCourseBaru as $pg)
                        @php
                            $pgId = $pg->getKey() ?? $pg->id_ganti_instrumen ?? $pg->id_ganti ?? $pg->id;
                            $tglAjuan = $pg->tanggal_daftar ?? $pg->tanggal_ganti ?? $pg->created_at;
                        @endphp
                        <div class="bg-[#F9F7F4] rounded-[22px] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3 text-xs">
                            <div class="space-y-1">
                                <p class="font-extrabold text-[#23150B]">
                                    {{ $pg->siswa->nama_lengkap ?? 'Siswa #' . $pg->id_siswa }}
                                    <span class="text-[#7A6B5E] font-semibold">• {{ $pg->instrumenLama->nama_instrumen ?? '-' }} +</span>
                                    <span class="text-[#EC6907]">{{ $pg->instrumenBaru->nama_instrumen ?? '-' }}</span>
                                </p>
                                <p class="text-[11px] font-medium text-[#7A6B5E]">
                                    Diajukan: {{ $tglAjuan ? \Carbon\Carbon::parse($tglAjuan)->translatedFormat('d M Y, H:i') : '-' }}
                                </p>
                                @if(!empty($pg->catatan))
                                    <p class="text-[#5C4331] font-medium">Catatan Siswa: {{ $pg->catatan }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button"
                                        @click="modalSetujui = @js((string) $pgId)"
                                        class="cb-btn-lime px-4 py-2 font-extrabold cursor-pointer">
                                    Setujui & Jadwalkan
                                </button>
                                <button type="button"
                                        @click="modalTolak = @js((string) $pgId)"
                                        class="cb-btn-danger px-4 py-2 font-extrabold cursor-pointer">
                                    Tolak
                                </button>
                            </div>
                        </div>

                        <!-- Modal Setujui & Jadwalkan Course Baru -->
                        <div x-show="modalSetujui === @js((string) $pgId)" x-cloak
                             class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto">
                            <div @click.outside="modalSetujui = null" class="cb-modal-card max-w-md w-full p-6 space-y-4">
                                <div class="flex items-start justify-between gap-3 border-b-2 border-[#E6E0D6] pb-3">
                                    <div>
                                        <span class="cb-pill cb-pill-green">Penjadwalan Course Baru</span>
                                        <h3 class="text-base font-extrabold text-[#23150B] mt-1">
                                            {{ $pg->instrumenBaru->nama_instrumen ?? '-' }}
                                        </h3>
                                        <p class="text-xs font-medium text-[#7A6B5E] mt-0.5">
                                            Siswa: <strong class="text-[#23150B]">{{ $pg->siswa->nama_lengkap ?? '-' }}</strong>
                                        </p>
                                    </div>
                                    <button type="button" @click="modalSetujui = null" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition cursor-pointer">
                                        ✕
                                    </button>
                                </div>

                                @if(!empty($pgId))
                                <form action="{{ route('cso.course_baru.setujui', $pgId) }}" method="POST" class="space-y-3.5 text-xs">
                                    @csrf
                                    <div>
                                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Pengajar <span class="text-[#EC6907]">*</span></label>
                                        <select name="id_staf" required class="cb-input w-full px-3 py-2.5 font-semibold">
                                            <option value="">-- Pilih Pengajar --</option>
                                            @foreach($stafList ?? [] as $staf)
                                                <option value="{{ $staf->id_staf }}">{{ $staf->nama_lengkap }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Ruang Kelas <span class="text-[#EC6907]">*</span></label>
                                        <select name="id_kelas" required class="cb-input w-full px-3 py-2.5 font-semibold">
                                            <option value="">-- Pilih Ruangan --</option>
                                            @foreach($kelasList ?? [] as $kelas)
                                                <option value="{{ $kelas->id_kelas }}">{{ $kelas->nama_kelas }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="grid grid-cols-3 gap-2">
                                        <div>
                                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Hari <span class="text-[#EC6907]">*</span></label>
                                            <select name="hari" required class="cb-input w-full px-2.5 py-2.5 font-semibold">
                                                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h)
                                                    <option value="{{ $h }}">{{ $h }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Mulai <span class="text-[#EC6907]">*</span></label>
                                            <input type="time" name="jam_mulai" required class="cb-input w-full px-2.5 py-2 font-semibold">
                                        </div>
                                        <div>
                                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Selesai <span class="text-[#EC6907]">*</span></label>
                                            <input type="time" name="jam_selesai" required class="cb-input w-full px-2.5 py-2 font-semibold">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Catatan CSO (Opsional)</label>
                                        <input type="text" name="catatan_cso" class="cb-input w-full px-3 py-2 font-semibold" placeholder="Misal: Mulai minggu depan">
                                    </div>

                                    <div class="flex justify-end gap-2 pt-3 border-t-2 border-[#E6E0D6]">
                                        <button type="button" @click="modalSetujui = null" class="cb-btn-stone px-4 py-2 font-extrabold cursor-pointer">
                                            Batal
                                        </button>
                                        <button type="submit" class="cb-btn-orange px-5 py-2 font-extrabold cursor-pointer">
                                            Simpan & Setujui
                                        </button>
                                    </div>
                                </form>
                                @endif
                            </div>
                        </div>

                        <!-- Modal Tolak Course Baru -->
                        <div x-show="modalTolak === @js((string) $pgId)" x-cloak
                             class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto">
                            <div @click.outside="modalTolak = null" class="cb-modal-card max-w-md w-full p-6 space-y-4">
                                <div class="flex items-start justify-between gap-3 border-b-2 border-[#E6E0D6] pb-3">
                                    <div>
                                        <span class="cb-pill cb-pill-peach">Konfirmasi Penolakan</span>
                                        <h3 class="text-base font-extrabold text-[#23150B] mt-1">Tolak Pengajuan Course Baru</h3>
                                        <p class="text-xs font-medium text-[#7A6B5E] mt-0.5">
                                            Siswa: <strong class="text-[#23150B]">{{ $pg->siswa->nama_lengkap ?? '-' }}</strong> ({{ $pg->instrumenBaru->nama_instrumen ?? '-' }})
                                        </p>
                                    </div>
                                    <button type="button" @click="modalTolak = null" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition cursor-pointer">
                                        ✕
                                    </button>
                                </div>

                                <form action="{{ route('cso.course_baru.tolak', $pgId) }}" method="POST" class="space-y-3.5 text-xs">
                                    @csrf
                                    <div>
                                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">Alasan Penolakan <span class="text-[#EC6907]">*</span></label>
                                        <textarea name="alasan_penolakan" rows="3" required class="cb-input w-full px-3 py-2 font-semibold" placeholder="Contoh: Slot pengajar instrumen tersebut sedang penuh"></textarea>
                                    </div>
                                    <div class="flex justify-end gap-2 pt-3 border-t-2 border-[#E6E0D6]">
                                        <button type="button" @click="modalTolak = null" class="cb-btn-stone px-4 py-2 font-extrabold cursor-pointer">
                                            Batal
                                        </button>
                                        <button type="submit" class="cb-btn-danger px-4 py-2 font-extrabold cursor-pointer">
                                            Konfirmasi Tolak
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- PANEL UTAMA -->
        <div class="cb-orange-panel p-5 sm:p-7 space-y-5 animate-fade-up delay-1">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-white/20 pb-4">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="activeTab = 'Aktif'"
                            :class="activeTab === 'Aktif' ? 'bg-[#EDF277] text-[#23150B]' : 'bg-[#F9F7F4] text-[#23150B] hover:bg-white'"
                            class="px-4 py-2 rounded-full text-xs font-extrabold transition cursor-pointer">
                        Siswa Aktif
                    </button>

                    <button type="button" @click="activeTab = 'Cuti'"
                            :class="activeTab === 'Cuti' ? 'bg-[#EDF277] text-[#23150B]' : 'bg-[#F9F7F4] text-[#23150B] hover:bg-white'"
                            class="px-4 py-2 rounded-full text-xs font-extrabold transition cursor-pointer">
                        Siswa Cuti
                    </button>

                    <button type="button" @click="activeTab = 'Nonaktif'"
                            :class="activeTab === 'Nonaktif' ? 'bg-[#EDF277] text-[#23150B]' : 'bg-[#F9F7F4] text-[#23150B] hover:bg-white'"
                            class="px-4 py-2 rounded-full text-xs font-extrabold transition cursor-pointer">
                        Nonaktif
                    </button>
                </div>

                <div class="relative w-full md:w-72">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7A6B5E]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                        </svg>
                    </span>
                    <input type="text"
                           x-model.trim="searchQuery"
                           placeholder="Cari nama atau ID siswa..."
                           class="cb-input !bg-[#F9F7F4] w-full pl-9 pr-8 py-2 text-xs font-semibold">
                    <button type="button"
                            x-show="searchQuery.length > 0"
                            @click="searchQuery = ''"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#7A6B5E] hover:text-[#23150B] font-extrabold text-sm cursor-pointer"
                            title="Hapus pencarian"
                            x-cloak>
                        ×
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table cb-table-siswa text-left">
                    <thead>
                        <tr>
                            <th>ID Siswa</th>
                            <th>Nama Lengkap</th>
                            <th>Instrumen</th>
                            <th class="text-center">Sisa Kuota</th>
                            <th>Status</th>
                            <th>Kontak Siswa</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-pendaftaran">
                        @forelse($siswaList as $siswa)
                            @php
                                $sisa = $siswa->sisa_kuota ?? 0;
                                $keywordCari = strtolower(trim($siswa->nama_lengkap . ' ' . $siswa->nama_panggilan . ' ' . $siswa->id_siswa));
                            @endphp
                            <tr data-search="{{ $keywordCari }}"
                                data-status="{{ $siswa->status_keaktifan }}"
                                data-sisa="{{ $sisa }}"
                                x-show="(
                                    activeTab === 'KuotaMenipis'
                                        ? ($el.dataset.status === 'Aktif' && Number($el.dataset.sisa) <= 1)
                                        : (activeTab === $el.dataset.status)
                                ) && (searchQuery === '' || $el.dataset.search.includes(searchQuery.toLowerCase()))">
                                <td class="font-extrabold text-[#23150B] whitespace-nowrap tabular-nums">{{ $siswa->id_siswa }}</td>
                                <td>
                                    <div class="font-extrabold text-[#23150B] text-[13px]">{{ $siswa->nama_lengkap }}</div>
                                    <div class="text-[11px] font-medium text-[#7A6B5E]">Panggilan: {{ $siswa->nama_panggilan }}</div>
                                </td>
                                <td>
                                    @php
                                        $instrumenUtamaId   = $siswa->id_instrumen;
                                        $instrumenUtamaNama = $siswa->instrumen->nama_instrumen ?? '-';
                                        $courseTambahan = collect($siswa->pendaftaranCourseBaru ?? [])
                                            ->filter(fn($pg) => strtolower(trim((string) ($pg->status_cso ?? ''))) === 'disetujui')
                                            ->map(fn($pg) => $pg->instrumenBaru)
                                            ->filter(fn($inst) => $inst && (string) $inst->id_instrumen !== (string) $instrumenUtamaId)
                                            ->unique('id_instrumen')
                                            ->values();
                                    @endphp
                                    <div class="flex flex-col items-start gap-1">
                                        <span class="cb-pill cb-pill-sky">
                                            {{ $instrumenUtamaNama }}
                                        </span>
                                        @foreach($courseTambahan as $instTambahan)
                                            <span class="cb-pill cb-pill-peach text-[10px]">
                                                + {{ $instTambahan->nama_instrumen }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    @php
                                        $badgeKuota = match(true) {
                                            $sisa <= 0  => 'cb-pill-peach',
                                            $sisa == 1  => 'cb-pill-lime',
                                            default     => 'cb-pill-green',
                                        };
                                    @endphp

                                    <div class="inline-flex flex-col items-center">
                                        <span class="cb-pill {{ $badgeKuota }} tabular-nums">
                                            {{ $sisa }} Sesi
                                        </span>
                                        <span class="text-[10px] font-semibold text-[#7A6B5E] mt-1 tabular-nums">
                                            Terpakai {{ $siswa->kuota_terpakai ?? 0 }} / {{ $siswa->total_kuota ?? 0 }}
                                        </span>

                                        @if($siswa->status_keaktifan === 'Aktif' && $sisa <= 1)
                                            <span class="text-[10px] font-extrabold text-rose-600 mt-0.5">
                                                {{ $sisa <= 0 ? 'Kuota Habis (Tagih SPP)' : 'Sisa 1 Pertemuan' }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="whitespace-nowrap">
                                    @if($siswa->status_keaktifan == 'Aktif')
                                        <span class="cb-pill cb-pill-green">Aktif</span>
                                    @elseif($siswa->status_keaktifan == 'Cuti')
                                        <span class="cb-pill cb-pill-lime">Cuti</span>
                                    @else
                                        <span class="cb-pill cb-pill-peach">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap">
                                    @php
                                        $noHp = $siswa->no_hp_siswa ?? ($siswa->pendaftaran->no_hp_siswa ?? '-');
                                        $cleanHp = preg_replace('/[^0-9]/', '', $noHp);

                                        if (str_starts_with($cleanHp, '0')) {
                                            $waNumber = '62' . substr($cleanHp, 1);
                                        } elseif (str_starts_with($cleanHp, '8')) {
                                            $waNumber = '62' . $cleanHp;
                                        } else {
                                            $waNumber = $cleanHp;
                                        }

                                        $sisaSesi = $siswa->sisa_kuota ?? 0;
                                        $pesanWa = ($siswa->status_keaktifan === 'Aktif' && $sisaSesi <= 1)
                                            ? urlencode("Halo {$siswa->nama_lengkap}, kami dari admin Bayde Music Course ingin menginformasikan bahwa sisa kuota pertemuan kelas Anda saat ini tersisa {$sisaSesi} sesi. Silakan melakukan pembayaran SPP untuk melanjutkan jadwal berikutnya. Terima kasih!")
                                            : urlencode("Halo {$siswa->nama_lengkap}, kami dari admin Bayde Music Course.");
                                    @endphp

                                    @if(!empty($waNumber))
                                        <div class="flex flex-col items-start gap-1">
                                            <span class="font-bold text-[#23150B] tabular-nums">{{ $noHp }}</span>
                                            <a href="https://wa.me/{{ $waNumber }}?text={{ $pesanWa }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="cb-btn-dark px-2.5 py-1 text-[11px] font-extrabold">
                                                WhatsApp
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-[#7A6B5E]">-</span>
                                    @endif
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <button type="button"
                                            onclick='bukaModalEditSiswa(@json($siswa))'
                                            class="cb-btn-lime px-3.5 py-1.5 text-[11px] font-extrabold cursor-pointer">
                                        Edit Data Siswa
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <p class="text-xs font-bold text-[#5C4331]">
                                        Belum ada data siswa di dalam database.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL HASIL RESET PASSWORD -->
        @if(session('reset_password_result'))
            @php $res = session('reset_password_result'); @endphp
            <div x-show="modalResetPassword"
                 x-cloak
                 @click.self="modalResetPassword = false"
                 class="cb-backdrop fixed inset-0 z-[70] flex items-center justify-center p-4 overflow-y-auto">
                <div class="cb-modal-card max-w-md w-full p-6 space-y-4 my-auto">
                    <div class="flex items-start justify-between gap-3 border-b-2 border-[#E6E0D6] pb-3">
                        <div>
                            <span class="cb-pill cb-pill-lime text-[10px]">Reset Berhasil</span>
                            <h3 class="text-lg font-extrabold text-[#23150B] mt-1">Password Baru Berhasil Dibuat</h3>
                            <p class="text-xs font-medium text-[#5C4331] mt-0.5">
                                Siswa: <strong>{{ $res['nama'] }}</strong> ({{ $res['no_hp'] ?? '-' }})
                            </p>
                        </div>
                        <button type="button"
                                @click="modalResetPassword = false"
                                class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer"
                                aria-label="Tutup pop-up password baru">
                            ✕
                        </button>
                    </div>

                    <div class="flex items-center justify-between bg-[#F9F7F4] border-2 border-[#23150B]/15 rounded-2xl px-4 py-3 gap-3">
                        <code id="kodePasswordBaru" class="text-lg font-extrabold tracking-widest text-[#EC6907] break-all">
                            {{ $res['kode_baru'] }}
                        </code>
                        <button type="button"
                                onclick="salinKodePassword(@js($res['kode_baru']), this)"
                                class="cb-btn-dark px-3.5 py-1.5 text-xs font-extrabold cursor-pointer shrink-0">
                            Salin Kode
                        </button>
                    </div>

                    <p class="text-[11px] font-medium text-[#5C4331] leading-relaxed">
                        *Segera sampaikan kode ini kepada siswa via WhatsApp. Kode tidak akan ditampilkan lagi setelah pop-up ditutup atau halaman dimuat ulang.
                    </p>

                    <div class="flex justify-end pt-2 border-t-2 border-[#E6E0D6]">
                        <button type="button"
                                @click="modalResetPassword = false"
                                class="cb-btn-orange px-5 py-2.5 text-xs font-extrabold cursor-pointer">
                            Selesai
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- MODAL NOTIF SUKSES -->
        <div x-show="modalNotifSukses" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-14 h-14 bg-[#EDF277] text-[#23150B] rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">
                    ✓
                </div>
                <h3 class="text-lg font-extrabold text-[#23150B]">Berhasil!</h3>
                <p class="text-xs font-medium text-[#5C4331]">{{ session('success') }}</p>
                <button type="button" @click="modalNotifSukses = false" class="cb-btn-dark w-full py-2.5 font-extrabold text-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>

        <!-- MODAL NOTIF ERROR -->
        <div x-show="modalNotifError" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-14 h-14 bg-rose-500 text-white rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">
                    ✕
                </div>
                <h3 class="text-lg font-extrabold text-[#23150B]">Gagal!</h3>
                <div class="text-xs font-semibold text-rose-700 space-y-1 text-left bg-rose-50 p-3.5 rounded-2xl border border-rose-200">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" @click="modalNotifError = false" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs rounded-full transition cursor-pointer">
                    Mengerti / Kembali
                </button>
            </div>
        </div>

        <!-- MODAL EDIT STATUS KEAKTIFAN SISWA -->
        <div id="modalEditSiswa" onclick="if (event.target === this) tutupModalEditSiswa()" class="cb-backdrop hidden items-center justify-center p-4 overflow-y-auto">
            <div class="cb-modal-card max-w-md w-full overflow-hidden relative flex flex-col">

                <div class="px-6 pt-5 pb-3 flex items-start justify-between gap-3 border-b-2 border-[#E6E0D6]">
                    <div>
                        <span id="label_id_siswa" class="cb-pill cb-pill-peach mb-1">
                            ID: -
                        </span>
                        <h3 class="text-lg font-extrabold text-[#23150B] tracking-tight leading-snug">Edit Status Keaktifan</h3>
                        <p id="label_nama_siswa" class="text-xs font-semibold text-[#7A6B5E] mt-0.5">-</p>
                    </div>
                    <button type="button" onclick="tutupModalEditSiswa()" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form id="formEditSiswa" method="POST" action="" class="px-6 py-4 space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="edit_status_keaktifan" class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                            Status Keaktifan <span class="text-[#EC6907]">*</span>
                        </label>
                        <select name="status_keaktifan" id="edit_status_keaktifan" required
                                class="cb-input w-full px-3.5 py-2.5 text-sm font-semibold cursor-pointer">
                            <option value="Aktif">Aktif</option>
                            <option value="Cuti">Cuti</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-end pt-3 border-t-2 border-[#E6E0D6] gap-2.5">
                        <button type="button" onclick="tutupModalEditSiswa()" class="cb-btn-stone px-4 py-2 font-extrabold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="cb-btn-orange px-5 py-2 font-extrabold cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

                <!-- Bagian Reset Password (form terpisah di luar formEditSiswa) -->
                <div class="px-6 pb-5 pt-3 border-t-2 border-[#E6E0D6] bg-[#F9F7F4]/60">
                    <form id="formResetPasswordSiswa"
                          method="POST"
                          action=""
                          onsubmit="return bukaModalKonfirmasiResetPassword(this)"
                          class="flex items-center justify-between gap-3 text-xs">
                        @csrf
                        <div>
                            <p class="font-extrabold uppercase tracking-wider text-[#5C4331]">Reset Password</p>
                            <p class="text-[11px] font-medium text-[#7A6B5E] mt-0.5">
                                Buat password baru acak untuk akun siswa ini.
                            </p>
                        </div>
                        <button type="submit"
                                class="cb-btn-dark px-3.5 py-2 text-[11px] font-extrabold shrink-0 cursor-pointer">
                            Reset Password
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL KONFIRMASI RESET PASSWORD -->
        <div id="modalKonfirmasiResetPassword"
             onclick="if (event.target === this) tutupModalKonfirmasiResetPassword()"
             class="cb-backdrop fixed inset-0 z-[70] hidden items-center justify-center p-4 overflow-y-auto">
            <div class="cb-modal-card max-w-md w-full p-6 space-y-5 my-auto">
                <div class="space-y-1.5">
                    <span class="cb-pill cb-pill-peach text-[10px]">Konfirmasi Keamanan</span>
                    <h3 class="text-lg font-extrabold text-[#23150B]">Reset Password Siswa?</h3>
                    <p class="text-xs font-medium text-[#5C4331] leading-relaxed">
                        Password lama akun <strong id="konfirmasi_reset_nama_siswa" class="text-[#23150B]">-</strong> akan diganti dengan password baru acak.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t-2 border-[#E6E0D6]">
                    <button type="button"
                            onclick="tutupModalKonfirmasiResetPassword()"
                            class="cb-btn-stone px-4 py-2 text-xs font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="button"
                            onclick="submitResetPasswordSiswa()"
                            class="cb-btn-dark px-5 py-2 text-xs font-extrabold cursor-pointer">
                        Ya, Reset Password
                    </button>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        let namaSiswaAktif = '';
        let formResetPasswordPending = null;

        function bukaModalEditSiswa(siswa) {
            namaSiswaAktif = siswa.nama_lengkap || '-';

            document.getElementById('label_id_siswa').innerText = 'ID Siswa: ' + siswa.id_siswa;
            document.getElementById('label_nama_siswa').innerText = namaSiswaAktif;
            document.getElementById('edit_status_keaktifan').value = siswa.status_keaktifan || 'Aktif';

            document.getElementById('formEditSiswa').action = '/cso/siswa/' + siswa.id_siswa;
            document.getElementById('formResetPasswordSiswa').action = '/cso/siswa/' + siswa.id_siswa + '/reset-password';

            const el = document.getElementById('modalEditSiswa');
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function tutupModalEditSiswa() {
            const el = document.getElementById('modalEditSiswa');
            el.classList.remove('flex');
            el.classList.add('hidden');
        }

        function bukaModalKonfirmasiResetPassword(formEl) {
            formResetPasswordPending = formEl;
            const labelNama = document.getElementById('konfirmasi_reset_nama_siswa');
            if (labelNama) {
                labelNama.innerText = namaSiswaAktif || '-';
            }

            const modal = document.getElementById('modalKonfirmasiResetPassword');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
            return false;
        }

        function tutupModalKonfirmasiResetPassword() {
            const modal = document.getElementById('modalKonfirmasiResetPassword');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
            formResetPasswordPending = null;
        }

        function submitResetPasswordSiswa() {
            if (!formResetPasswordPending) return;
            const form = formResetPasswordPending;
            formResetPasswordPending = null;
            tutupModalKonfirmasiResetPassword();
            form.submit();
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                tutupModalKonfirmasiResetPassword();
                tutupModalEditSiswa();
                const root = document.querySelector('[x-data]');
                if (root && window.Alpine) {
                    const data = window.Alpine.$data(root);
                    if (data) data.modalResetPassword = false;
                }
            }
        });

        function salinKodePassword(kode, tombol) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(kode).then(() => {
                    tombol.textContent = 'Tersalin!';
                }).catch(() => {
                    salinFallback(kode, tombol);
                });
            } else {
                salinFallback(kode, tombol);
            }
        }

        function salinFallback(kode, tombol) {
            const temp = document.createElement('textarea');
            temp.value = kode;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            tombol.textContent = 'Tersalin!';
        }
    </script>
@endpush
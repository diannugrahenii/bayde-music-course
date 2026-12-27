@extends('layouts.app')

@section('title', 'Project Video & Tagihan')
@section('body_class', 'bg-[#F9F7F4]')

@push('styles')
<style>
    .cb-task-table.cb-table-project { min-width: 760px; }
</style>
@endpush

@section('navbar')
    @include('cso.navbar')
@endsection

@section('content')
    <div x-data="{ filterStatus: 'Semua', search: '' }" class="space-y-6 text-[#23150B]">

        @php
            $baseProjects = (isset($projects) && $projects->isNotEmpty())
                ? $projects
                : \App\Models\ProjectVideo::with(['siswa.pendaftaran', 'siswa.instrumen', 'instrumen', 'staf'])
                    ->orderBy('updated_at', 'desc')
                    ->get();

            $semuaProject = $baseProjects->filter(function ($item) {
                return strtolower(trim((string) ($item->status_project ?? ''))) !== 'ditolak siswa';
            })->values();

            $siswaLunasProject = isset($siswaLunasProject)
                ? (array) $siswaLunasProject
                : \App\Models\Pembayaran::where('jenis_pembayaran', 'LIKE', '%Project%')
                    ->where('status_verifikasi', 'Lunas')
                    ->pluck('id_siswa')
                    ->filter()
                    ->unique()
                    ->toArray();

            $listTagihanProject = $semuaProject->filter(function ($item) use ($siswaLunasProject) {
                $st = strtolower(trim((string) ($item->status_project ?? '')));
                $isDiupload = in_array($st, ['diupload', 'di upload']);
                $sudahBayar = in_array($item->id_siswa, $siswaLunasProject);

                return $isDiupload && !$sudahBayar;
            })->values();

            $normStatus = fn($item) => strtolower(trim((string) ($item->status_project ?? '')));
            $jmlPerencanaan = $semuaProject->filter(fn($p) => $normStatus($p) === 'perencanaan')->count();
            $jmlTakeEditing = $semuaProject->filter(fn($p) => in_array($normStatus($p), ['proses take', 'editing']))->count();
            $jmlSiapTagihan = $listTagihanProject->count();
            $jmlSelesai     = $semuaProject->filter(fn($p) => $normStatus($p) === 'selesai')->count();
        @endphp

        <!-- HERO HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 animate-fade-up">
            <div>
                <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight">
                    Project Video & Tagihan
                </h1>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Pantau progres produksi video siswa dan kirim tagihan yang sudah tayang di YouTube.
                </p>
            </div>
        </div>

        <!-- NOTIFIKASI SUKSES -->
        @if(session('success'))
            <div class="cb-alert-success px-4 sm:px-5 py-3.5 text-xs font-extrabold flex items-center justify-between gap-3 animate-fade-up" x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center gap-2.5">
                    <span class="w-6 h-6 rounded-full bg-[#23150B] text-[#EDF277] flex items-center justify-center text-xs font-extrabold shrink-0">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" class="text-[#23150B] hover:opacity-60 font-extrabold text-base leading-none shrink-0 cursor-pointer">×</button>
            </div>
        @endif

        @if($errors->any())
            <div class="cb-alert-warning px-4 sm:px-5 py-3.5 text-xs font-semibold space-y-1 animate-fade-up">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- RINGKASAN STATUS PROJECT (COLOR-BLOCK GRID) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5 animate-fade-up">

            <!-- Card 1: Perencanaan (Stone Cream) -->
            <div class="cb-stat-card cb-card-stone">
                <div class="flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-lime">Tahap Awal</span>
                    <span class="cb-circle-btn bg-[#F9F7F4] text-[#23150B]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E]">Perencanaan</p>
                    <p class="text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $jmlPerencanaan }}
                        <span class="text-xs font-bold text-[#7A6B5E]">Video</span>
                    </p>
                </div>
            </div>

            <!-- Card 2: Take & Editing (Espresso Dark #23150B) -->
            <div class="cb-stat-card cb-card-dark">
                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-peach">Produksi</span>
                    <span class="cb-circle-btn bg-[#EDF277] text-[#23150B]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </span>
                </div>
                <div class="relative z-10 mt-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#C7B9AC]">Take & Editing</p>
                    <p class="text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $jmlTakeEditing }}
                        <span class="text-xs font-bold text-[#C7B9AC]">Video</span>
                    </p>
                </div>
            </div>

            <!-- Card 3: Siap Tagihan (Hero Brand #EC6907) -->
            <div class="cb-stat-card cb-card-orange">
                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-white">Tagih WA</span>
                    <span class="cb-circle-btn bg-[#23150B] text-[#EDF277]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <div class="relative z-10 mt-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-white/85">Siap Tagihan</p>
                    <p class="text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $jmlSiapTagihan }}
                        <span class="text-xs font-bold text-white/85">Video</span>
                    </p>
                </div>
            </div>

            <!-- Card 4: Selesai (Stone Cream) -->
            <div class="cb-stat-card cb-card-stone">
                <div class="flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-dark">Selesai</span>
                    <span class="cb-circle-btn bg-[#F9F7F4] text-[#23150B]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E]">Selesai</p>
                    <p class="text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $jmlSelesai }}
                        <span class="text-xs font-bold text-[#7A6B5E]">Video</span>
                    </p>
                </div>
            </div>

        </div>

        <!-- CARD TAGIHAN PROJECT VIDEO (KIRIM TAGIHAN) -->
        @if($listTagihanProject->isNotEmpty())
            <div class="cb-orange-panel p-5 sm:p-6 space-y-4 animate-fade-up delay-1">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/20 pb-4">
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-white uppercase tracking-wide">
                            Tagihan Project Video (Sudah Upload YouTube)
                        </h2>
                        <p class="text-xs font-medium text-white/85 mt-0.5">
                            Kirim informasi tagihan ke siswa via WhatsApp. Input pembayaran dilakukan di menu <strong class="text-[#EDF277]">Keuangan</strong>.
                        </p>
                    </div>
                    <span class="cb-pill cb-pill-lime text-xs !px-4 !py-1.5 tabular-nums self-start sm:self-auto shrink-0">
                        {{ $listTagihanProject->count() }} Menunggu Bayar
                    </span>
                </div>

                <div class="space-y-3">
                    @foreach($listTagihanProject as $tp)
                        @php
                            $namaSiswa = $tp->siswa->nama_lengkap ?? 'Siswa';

                            $pendaftaran = $tp->siswa->pendaftaran ?? null;
                            if (!$pendaftaran && !empty($tp->siswa->id_pendaftaran)) {
                                $pendaftaran = \App\Models\Pendaftaran::where('id_pendaftaran', $tp->siswa->id_pendaftaran)->first();
                            }
                            if (!$pendaftaran && !empty($tp->siswa->nama_lengkap)) {
                                $pendaftaran = \App\Models\Pendaftaran::where('nama_lengkap', $tp->siswa->nama_lengkap)->first();
                            }

                            $rawHp = $pendaftaran->no_wa
                                  ?? $pendaftaran->no_whatsapp
                                  ?? $pendaftaran->no_hp
                                  ?? $pendaftaran->no_hp_siswa
                                  ?? $pendaftaran->no_hp_ortu
                                  ?? $pendaftaran->no_telp
                                  ?? $pendaftaran->telepon
                                  ?? $tp->siswa->no_hp_siswa
                                  ?? $tp->siswa->no_wa
                                  ?? '';

                            $cleanHp = preg_replace('/[^0-9]/', '', $rawHp);
                            if (str_starts_with($cleanHp, '0')) {
                                $noHp = '62' . substr($cleanHp, 1);
                            } elseif (str_starts_with($cleanHp, '8')) {
                                $noHp = '62' . $cleanHp;
                            } else {
                                $noHp = $cleanHp;
                            }

                            $pesanWa = urlencode("Halo {$namaSiswa}! Kabar gembira, Project Video kamu yang berjudul *{$tp->judul_lagu}* sudah tayang di YouTube Bayde Music Course:\n{$tp->link_video}\n\nSilakan melakukan penyelesaian administrasi/pembayaran project video ya. Terima kasih!");
                        @endphp

                        <div class="bg-[#F9F7F4] p-4 rounded-[22px] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center flex-wrap gap-2">
                                    <span class="font-extrabold text-sm text-[#23150B]">{{ $namaSiswa }}</span>
                                    @if(!empty($tp->link_video))
                                        <a href="{{ $tp->link_video }}" target="_blank" rel="noopener noreferrer"
                                           class="cb-pill cb-pill-peach hover:brightness-95 transition">
                                            Lihat YouTube
                                        </a>
                                    @endif
                                </div>
                                <p class="text-xs text-[#5C4331]">
                                    Lagu: <span class="font-extrabold text-[#23150B]">{{ $tp->judul_lagu }}</span>
                                </p>
                            </div>

                            <div class="w-full sm:w-auto flex items-center justify-end gap-2">
                                <a href="{{ !empty($noHp) ? 'https://wa.me/'.$noHp.'?text='.$pesanWa : 'https://api.whatsapp.com/send?text='.$pesanWa }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="cb-btn-wa w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 text-xs font-extrabold whitespace-nowrap">
                                    Kirim Tagihan
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- PEMANTAUAN PROGRES SEMUA PROJECT VIDEO -->
        <div class="cb-orange-panel p-5 sm:p-7 space-y-5 animate-fade-up delay-1">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 border-b border-white/20 pb-4">
                <div>
                    <h2 class="text-sm sm:text-base font-extrabold uppercase tracking-wider text-white">
                        Pemantauan Progres Project Video
                    </h2>
                    <p class="text-xs font-medium text-white/85 mt-0.5">
                        Pantau seluruh tahapan produksi video siswa mulai dari konfirmasi hingga selesai.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                    <input type="text"
                           x-model="search"
                           placeholder="Cari siswa, lagu, atau guru..."
                           class="cb-input !bg-[#F9F7F4] w-full sm:w-56 px-3.5 py-2 text-xs font-semibold">

                    <select x-model="filterStatus"
                            class="cb-input !bg-[#F9F7F4] px-3.5 py-2 text-xs font-extrabold cursor-pointer">
                        <option value="Semua">Semua Status</option>
                        <option value="Menunggu Konfirmasi Siswa">Menunggu Konfirmasi Siswa</option>
                        <option value="Perencanaan">Perencanaan</option>
                        <option value="Proses Take">Proses Take</option>
                        <option value="Editing">Editing</option>
                        <option value="Diupload">Diupload</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table cb-table-project text-left">
                    <thead>
                        <tr>
                            <th>Siswa & Instrumen</th>
                            <th>Judul Lagu</th>
                            <th>Pembimbing</th>
                            <th>Status Progres</th>
                            <th>Link YouTube</th>
                            <th>Update Terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semuaProject as $proj)
                            @php
                                $st = $proj->status_project ?? 'Perencanaan';
                                $badgeCls = match($st) {
                                    'Menunggu Konfirmasi Siswa' => 'cb-pill-white',
                                    'Perencanaan'               => 'cb-pill-lime',
                                    'Proses Take'               => 'cb-pill-sky',
                                    'Editing'                   => 'cb-pill-peach',
                                    'Diupload'                  => 'cb-pill-peach',
                                    'Selesai'                   => 'cb-pill-green',
                                    default                     => 'cb-pill-white',
                                };
                                $namaInstrumenProj = $proj->instrumen->nama_instrumen ?? $proj->siswa->instrumen->nama_instrumen ?? 'Musik';
                                $keySearch = strtolower(($proj->siswa->nama_lengkap ?? '') . ' ' . ($proj->judul_lagu ?? '') . ' ' . ($proj->staf->nama_lengkap ?? '') . ' ' . $namaInstrumenProj);
                            @endphp
                            <tr data-search="{{ $keySearch }}"
                                data-status="{{ $st }}"
                                x-show="(filterStatus === 'Semua' || filterStatus === $el.dataset.status) && (!search.trim() || $el.dataset.search.includes(search.toLowerCase().trim()))">
                                <td>
                                    <div class="font-extrabold text-[#23150B]">{{ $proj->siswa->nama_lengkap ?? '-' }}</div>
                                    <span class="inline-block mt-0.5 text-[10px] font-extrabold text-[#EC6907]">
                                        {{ $namaInstrumenProj }}
                                    </span>
                                </td>
                                <td class="font-extrabold text-[#23150B]">{{ $proj->judul_lagu }}</td>
                                <td class="text-[#5C4331] font-bold">{{ $proj->staf->nama_lengkap ?? '-' }}</td>
                                <td class="whitespace-nowrap">
                                    <span class="cb-pill {{ $badgeCls }} text-[10px]">
                                        {{ $st }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap">
                                    @if(!empty($proj->link_video))
                                        <a href="{{ $proj->link_video }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1 text-rose-600 hover:underline font-extrabold">
                                            <span>Buka Link</span>
                                        </a>
                                    @else
                                        <span class="text-[#7A6B5E] italic">-</span>
                                    @endif
                                </td>
                                <td class="text-[#5C4331] font-bold whitespace-nowrap tabular-nums">
                                    {{ \Carbon\Carbon::parse($proj->updated_at ?? $proj->created_at)->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <p class="text-xs font-bold text-[#5C4331]">
                                        Belum ada data project video yang tercatat.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
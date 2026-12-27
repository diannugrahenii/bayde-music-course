@extends('layouts.app')

@section('title', 'Kelola Project Video')
@section('body_class', 'bg-[#F9F7F4] text-[#23150B] flex flex-col lg:flex-row')

@section('navbar')
    @include('pengajar.navbar')
@endsection

@section('content')
    @php
        $allProjects = ($projects ?? collect())->whereNotIn('status_project', ['Menunggu Lagu Guru', 'Ditolak Siswa']);
        $isDrumView = !empty($isYeriDrum);
        $labelKategori = $kategoriTimProject ?? ($isDrumView ? 'Drum' : 'Gitar, Vokal, Piano & Biola');

        $normStatus = fn($item) => strtolower(trim((string) ($item->status_project ?? '')));
        $jmlPerencanaan = $allProjects->filter(fn($p) => $normStatus($p) === 'perencanaan')->count();
        $jmlTakeEditing = $allProjects->filter(fn($p) => in_array($normStatus($p), ['proses take', 'editing']))->count();
        $jmlDiupload    = $allProjects->filter(fn($p) => in_array($normStatus($p), ['diupload', 'di upload']))->count();
        $jmlSelesai     = $allProjects->filter(fn($p) => $normStatus($p) === 'selesai')->count();

        $resolveInstrumenProject = function ($project) {
            if (!empty($project->instrumen?->nama_instrumen)) {
                return $project->instrumen->nama_instrumen;
            }

            $siswa = $project->siswa ?? null;
            $tglAcuan = $project->tgl_pengajuan ?? $project->created_at ?? null;
            $riwayatGanti = $siswa?->gantiInstrumen ?? $siswa?->ganti_instrumen ?? null;

            if (!empty($tglAcuan) && $riwayatGanti && method_exists($riwayatGanti, 'isNotEmpty') && $riwayatGanti->isNotEmpty()) {
                $tglData = \Carbon\Carbon::parse($tglAcuan);
                $waktuData = !empty($project->created_at) ? \Carbon\Carbon::parse($project->created_at) : null;

                $perpindahanSetelahnya = $riwayatGanti
                    ->sortBy(fn($item) => \Carbon\Carbon::parse($item->tanggal_ganti)->timestamp)
                    ->first(function ($item) use ($tglData, $waktuData) {
                        $tglGanti = \Carbon\Carbon::parse($item->tanggal_ganti);

                        if ($tglGanti->toDateString() > $tglData->toDateString()) {
                            return true;
                        }

                        if ($tglGanti->toDateString() === $tglData->toDateString() && $waktuData) {
                            return $waktuData->lte($tglGanti);
                        }

                        return false;
                    });

                if ($perpindahanSetelahnya?->instrumenLama?->nama_instrumen) {
                    return $perpindahanSetelahnya->instrumenLama->nama_instrumen;
                }
            }

            return $siswa?->instrumen?->nama_instrumen ?? 'Musik';
        };
    @endphp

    <div x-data="{
            filterStatus: 'Semua',
            search: '',
            modalUpdate: false,
            showSuccess: {{ session('success') ? 'true' : 'false' }},
            editData: { id: '', namaSiswa: '', judulLagu: '', status_project: '', link_video: '' }
         }"
         class="space-y-6 text-[#23150B]">

        @if($errors->any())
            <div class="cb-alert-warning p-4 text-xs font-bold space-y-1 border border-[#EC6907]/40 animate-fade-up">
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

            <!-- Card 3: Diupload (Hero Brand #EC6907) -->
            <div class="cb-stat-card cb-card-orange">
                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-white">YouTube</span>
                    <span class="cb-circle-btn bg-[#23150B] text-[#EDF277]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                    </span>
                </div>
                <div class="relative z-10 mt-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-white/85">Diupload</p>
                    <p class="text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $jmlDiupload }}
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

        <!-- Panel Utama Daftar Project Video -->
        <section class="cb-orange-panel p-5 sm:p-7 space-y-5 animate-fade-up">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 border-b border-white/20 pb-5">
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-lg sm:text-2xl font-extrabold text-white tracking-tight">
                            Manajemen Project Video
                        </h1>
                        <span class="cb-pill cb-pill-lime text-xs tabular-nums">
                            {{ $allProjects->count() }} Project
                        </span>
                    </div>
                    <p class="text-xs text-white/90 mt-1">
                        @if($isDrumView)
                            Antrean project video instrumen Drum.
                        @else
                            Antrean project video instrumen Gitar, Vokal, Piano, dan Biola.
                        @endif
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                    <div class="relative w-full sm:w-56">
                        <input type="text"
                               x-model="search"
                               placeholder="Cari siswa atau lagu..."
                               class="cb-input w-full pl-9 pr-3.5 py-2.5 text-xs font-semibold">
                        <svg class="w-4 h-4 text-[#7A6B5E] absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>

                    <select x-model="filterStatus"
                            class="cb-select px-3.5 py-2.5 text-xs font-bold cursor-pointer">
                        <option value="Semua">Semua Status</option>
                        <option value="Perencanaan">Perencanaan</option>
                        <option value="Proses Take">Proses Take Video</option>
                        <option value="Editing">Editing</option>
                        <option value="Diupload">Diupload</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
            </div>

            <!-- Tabel Desktop -->
            <div class="hidden md:block overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table text-left">
                    <thead>
                        <tr>
                            <th>Tgl Pengajuan</th>
                            <th>Siswa & Instrumen</th>
                            <th>Judul Lagu</th>
                            <th>Guru Pembimbing</th>
                            <th>Status Progres</th>
                            <th>Link YouTube</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allProjects as $project)
                            @php
                                $pkProject = $project->id_project ?? $project->id;
                                $status = $project->status_project ?? 'Perencanaan';
                                $namaInstrumenProject = $resolveInstrumenProject($project);
                                $pillClass = match($status) {
                                    'Perencanaan' => 'cb-pill-peach',
                                    'Proses Take' => 'cb-pill-sky',
                                    'Editing'     => 'cb-pill-purple',
                                    'Diupload'    => 'cb-pill-lime',
                                    'Selesai'     => 'cb-pill-green',
                                    default       => 'cb-pill-white',
                                };
                                $searchKey = strtolower(($project->siswa->nama_lengkap ?? '') . ' ' . ($project->judul_lagu ?? '') . ' ' . ($project->staf->nama_lengkap ?? '') . ' ' . $namaInstrumenProject);
                            @endphp
                            <tr x-show="(filterStatus === 'Semua' || filterStatus === '{{ $status }}') && (!search || '{{ addslashes($searchKey) }}'.includes(search.toLowerCase()))">
                                <td class="font-semibold text-[#5C4331] whitespace-nowrap tabular-nums">
                                    {{ \Carbon\Carbon::parse($project->tgl_pengajuan)->format('d M Y') }}
                                </td>
                                <td>
                                    <div class="font-extrabold text-sm text-[#23150B]">{{ $project->siswa->nama_lengkap ?? '-' }}</div>
                                    <span class="cb-pill cb-pill-peach text-[10px] mt-1">{{ $namaInstrumenProject }}</span>
                                </td>
                                <td class="font-bold text-[#23150B]">{{ $project->judul_lagu }}</td>
                                <td class="text-[#5C4331] font-semibold">{{ $project->staf->nama_lengkap ?? '-' }}</td>
                                <td class="whitespace-nowrap">
                                    <span class="cb-pill {{ $pillClass }} text-[10px]">{{ $status }}</span>
                                </td>
                                <td class="whitespace-nowrap">
                                    @if(!empty($project->link_video))
                                        <a href="{{ $project->link_video }}" target="_blank" rel="noopener noreferrer"
                                           class="cb-btn-dark px-3 py-1.5 text-[11px] font-extrabold">
                                            Tonton Video
                                        </a>
                                    @else
                                        <span class="text-[#7A6B5E] italic">Belum diupload</span>
                                    @endif
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <button type="button"
                                            @click="modalUpdate = true; editData = {
                                                id: '{{ $pkProject }}',
                                                namaSiswa: '{{ addslashes($project->siswa->nama_lengkap ?? '-') }}',
                                                judulLagu: '{{ addslashes($project->judul_lagu) }}',
                                                status_project: '{{ $status }}',
                                                link_video: '{{ $project->link_video ?? '' }}'
                                            }"
                                            class="cb-btn-orange px-3.5 py-2 text-xs font-extrabold cursor-pointer">
                                        Update Progres
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center font-bold text-[#5C4331]">
                                    Belum ada antrean project video untuk kategori {{ $labelKategori }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Card Mobile -->
            <div class="grid grid-cols-1 gap-3.5 md:hidden">
                @forelse($allProjects as $project)
                    @php
                        $pkProject = $project->id_project ?? $project->id;
                        $status = $project->status_project ?? 'Perencanaan';
                        $namaInstrumenProject = $resolveInstrumenProject($project);
                        $pillClass = match($status) {
                            'Perencanaan' => 'cb-pill-peach',
                            'Proses Take' => 'cb-pill-sky',
                            'Editing'     => 'cb-pill-purple',
                            'Diupload'    => 'cb-pill-lime',
                            'Selesai'     => 'cb-pill-green',
                            default       => 'cb-pill-white',
                        };
                        $searchKey = strtolower(($project->siswa->nama_lengkap ?? '') . ' ' . ($project->judul_lagu ?? '') . ' ' . ($project->staf->nama_lengkap ?? '') . ' ' . $namaInstrumenProject);
                    @endphp
                    <div class="bg-[#F9F7F4] rounded-[22px] p-4 space-y-3 text-xs text-[#23150B]"
                         x-show="(filterStatus === 'Semua' || filterStatus === '{{ $status }}') && (!search || '{{ addslashes($searchKey) }}'.includes(search.toLowerCase()))">
                        <div class="flex items-start justify-between gap-2 border-b border-[#E6E0D6] pb-2.5">
                            <div>
                                <h4 class="font-extrabold text-sm">{{ $project->siswa->nama_lengkap ?? '-' }}</h4>
                                <span class="text-[11px] text-[#7A6B5E] font-semibold">
                                    {{ $namaInstrumenProject }} • {{ \Carbon\Carbon::parse($project->tgl_pengajuan)->format('d M Y') }}
                                </span>
                            </div>
                            <span class="cb-pill {{ $pillClass }} text-[10px] shrink-0">{{ $status }}</span>
                        </div>

                        <div class="bg-[#EFECE6] p-3 rounded-2xl space-y-1">
                            <p class="font-extrabold text-[#23150B]">{{ $project->judul_lagu }}</p>
                            <p class="text-[11px] text-[#5C4331]">Pembimbing: <strong>{{ $project->staf->nama_lengkap ?? '-' }}</strong></p>
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-1">
                            @if(!empty($project->link_video))
                                <a href="{{ $project->link_video }}" target="_blank" rel="noopener noreferrer"
                                   class="cb-btn-dark px-3 py-1.5 text-xs font-extrabold">
                                    Tonton Video
                                </a>
                            @else
                                <span class="text-[11px] text-[#7A6B5E] italic">Link belum ada</span>
                            @endif

                            <button type="button"
                                    @click="modalUpdate = true; editData = {
                                        id: '{{ $pkProject }}',
                                        namaSiswa: '{{ addslashes($project->siswa->nama_lengkap ?? '-') }}',
                                        judulLagu: '{{ addslashes($project->judul_lagu) }}',
                                        status_project: '{{ $status }}',
                                        link_video: '{{ $project->link_video ?? '' }}'
                                    }"
                                    class="cb-btn-orange px-3.5 py-2 text-xs font-extrabold cursor-pointer">
                                Update Progres
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="bg-[#F9F7F4] rounded-[22px] p-6 text-center text-xs font-bold text-[#5C4331]">
                        Belum ada antrean project video untuk kategori {{ $labelKategori }}.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- MODAL UPDATE PROGRES -->
        <div x-show="modalUpdate" x-cloak class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto">
            <div @click.outside="modalUpdate = false" class="cb-modal-card max-w-md w-full p-6 sm:p-7 space-y-5 max-h-[90vh] overflow-y-auto modern-scroll">
                <div class="flex items-start justify-between gap-4 border-b-2 border-[#E6E0D6] pb-4">
                    <div>
                        <span class="cb-pill cb-pill-peach text-[10px]">Produksi Video</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#23150B] mt-1">Update Progres Project</h3>
                        <p class="text-xs text-[#EC6907] font-bold mt-0.5" x-text="editData.namaSiswa + ' — ' + editData.judulLagu"></p>
                    </div>
                    <button type="button" @click="modalUpdate = false" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center cursor-pointer">✕</button>
                </div>

                <form :action="'{{ url('/pengajar/project-video') }}/' + editData.id" method="POST" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Tahap / Status Produksi *</label>
                        <select name="status_project" x-model="editData.status_project" required class="cb-select w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="Perencanaan">Perencanaan (Persiapan Take)</option>
                            <option value="Proses Take">Proses Take Video</option>
                            <option value="Editing">Proses Editing</option>
                            <option value="Diupload">Diupload</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Link Video YouTube</label>
                        <input type="url" name="link_video" x-model="editData.link_video"
                               placeholder="https://youtu.be/... atau https://www.youtube.com/watch?v=..."
                               class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                        <div class="cb-info-box p-3 mt-2 text-[11px] leading-relaxed">
                            Jika video sudah diupload ke YouTube dan link diisi, ubah status ke <strong>"Diupload"</strong> agar CSO dapat memproses administrasi lanjutan.
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalUpdate = false" class="cb-btn-stone px-4 py-2.5 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-5 py-2.5 font-extrabold cursor-pointer">Simpan Progres</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL SUKSES -->
        @if(session('success'))
            <div x-show="showSuccess" x-init="setTimeout(() => showSuccess = false, 4000)" x-cloak class="cb-backdrop flex items-center justify-center p-4">
                <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                    <div class="w-14 h-14 bg-[#EDF277] text-[#23150B] rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">✓</div>
                    <h3 class="text-lg font-extrabold text-[#23150B]">Berhasil Diperbarui!</h3>
                    <p class="text-xs font-medium text-[#5C4331]">{{ session('success') }}</p>
                    <button type="button" @click="showSuccess = false" class="cb-btn-dark w-full py-2.5 text-xs font-extrabold cursor-pointer">Tutup</button>
                </div>
            </div>
        @endif
    </div>
@endsection

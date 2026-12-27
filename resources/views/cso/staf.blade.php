@extends('layouts.app')

@section('title', 'Kelola Data Staf - Bayde Music Course')
@section('body_class', 'bg-[#F9F7F4]')

@push('styles')
<style>
    .cb-task-table.cb-table-staf { min-width: 840px; }
</style>
@endpush

@section('navbar')
    @include('cso.navbar')
@endsection

@section('content')
    <div x-data="{
            modalNotifSukses: {{ session('success') ? 'true' : 'false' }},
            modalNotifError: {{ $errors->any() && !session('success') ? 'true' : 'false' }}
         }" class="space-y-6 text-[#23150B]">

        <!-- HERO HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 animate-fade-up">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight">
                        Kelola Data Staf
                    </h1>
                    <span class="cb-pill cb-pill-lime text-[11px] !px-3.5 !py-1.5 tabular-nums">
                        {{ count($stafList ?? []) }} Orang
                    </span>
                </div>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Manajemen data staf, spesialisasi, dan akses role pengguna sistem.
                </p>
            </div>

            <button type="button"
                    onclick="openTambahStafModal()"
                    class="cb-btn-orange font-extrabold text-xs py-2.5 px-5 inline-flex items-center gap-2 shrink-0 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Staf</span>
            </button>
        </div>

        @php
            $pecahBadgeSpesialisasi = function (?string $spesRaw): array {
                $raw = trim((string) $spesRaw);
                if ($raw === '') {
                    return [];
                }
                if (preg_match('/^(.+?)\s*\(([^)]+)\)\s*$/u', $raw, $m)) {
                    return array_values(array_filter([
                        trim($m[1]),
                        trim($m[2]),
                    ]));
                }
                return [$raw];
            };
        @endphp

        <!-- PANEL UTAMA (DESKTOP) -->
        <div id="tampilanDaftarStaf" class="hidden md:block cb-orange-panel p-5 sm:p-7 animate-fade-up delay-1">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                        Daftar Staf Terdaftar
                    </h2>
                    <p class="text-xs font-medium text-white/85 mt-0.5">
                        Atur profil, spesialisasi, multi-role, dan reset password akun staf.
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs !px-4 !py-2 tabular-nums">
                    Total: {{ count($stafList ?? []) }}
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table cb-table-staf text-left">
                    <thead>
                        <tr>
                            <th>Staf</th>
                            <th>Posisi / Spesialisasi</th>
                            <th>No. HP / WA</th>
                            <th>Tanggal Lahir</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stafList as $stafItem)
                            @php
                                $spesUtama = trim($stafItem->spesialisasi ?? '');
                                $badgeSpesList = $pecahBadgeSpesialisasi($spesUtama);
                                $roleNames = $stafItem->roles ? $stafItem->roles->pluck('nama_role')->filter()->values() : collect();
                            @endphp
                            <tr data-id="{{ $stafItem->id_staf }}"
                                data-nama="{{ e($stafItem->nama_lengkap) }}"
                                data-email="{{ e($stafItem->email) }}"
                                data-telp="{{ e($stafItem->no_hp_staf) }}"
                                data-spesialisasi="{{ e($stafItem->spesialisasi) }}"
                                data-roles='@json($stafItem->roles ? $stafItem->roles->pluck("id_role") : [])'
                                data-status="{{ e($stafItem->status) }}"
                                data-alamat="{{ e($stafItem->alamat) }}"
                                data-tgl="{{ e($stafItem->tanggal_lahir) }}"
                                data-foto="{{ e($stafItem->foto) }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        @if(!empty($stafItem->foto) && file_exists(public_path('images/staf/' . $stafItem->foto)))
                                            <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-[#E6E0D6] bg-[#EFECE6] shrink-0">
                                                <img src="{{ asset('images/staf/' . $stafItem->foto) }}"
                                                     alt="{{ $stafItem->nama_lengkap }}"
                                                     class="w-full h-full object-cover">
                                            </div>
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-[#FFE8D6] text-[#EC6907] flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-extrabold text-[#23150B] text-[13px]">{{ $stafItem->nama_lengkap }}</div>
                                            <div class="text-[11px] font-medium text-[#7A6B5E] truncate">{{ $stafItem->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @foreach($badgeSpesList as $bSpes)
                                            <span class="cb-pill cb-pill-peach">{{ $bSpes }}</span>
                                        @endforeach

                                        @foreach($roleNames as $rName)
                                            @if(strtolower($rName) !== strtolower($spesUtama) && !str_contains(strtolower($spesUtama), strtolower($rName)))
                                                <span class="cb-pill cb-pill-white">{{ $rName }}</span>
                                            @endif
                                        @endforeach

                                        @if(empty($badgeSpesList) && $roleNames->isEmpty())
                                            <span class="cb-pill cb-pill-peach">Staf</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-[#23150B] font-bold whitespace-nowrap tabular-nums">{{ $stafItem->no_hp_staf ?? '-' }}</td>
                                <td class="text-[#5C4331] font-bold whitespace-nowrap tabular-nums">{{ $stafItem->tanggal_lahir ?? '-' }}</td>
                                <td class="text-center whitespace-nowrap">
                                    @if($stafItem->status == 'Aktif')
                                        <span class="cb-pill cb-pill-green">Aktif</span>
                                    @else
                                        <span class="cb-pill cb-pill-white">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <button type="button" onclick="openEditModal(this)" class="cb-btn-lime font-extrabold px-4 py-1.5 text-[11px] cursor-pointer">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <p class="text-xs font-bold text-[#5C4331]">
                                        Belum ada data staf terdaftar di database.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PANEL UTAMA (MOBILE CARD) -->
        <div class="md:hidden cb-orange-panel p-4 space-y-3 animate-fade-up delay-1">
            @forelse($stafList as $stafItem)
                @php
                    $spesUtama = trim($stafItem->spesialisasi ?? '');
                    $badgeSpesList = $pecahBadgeSpesialisasi($spesUtama);
                    $roleNames = $stafItem->roles ? $stafItem->roles->pluck('nama_role')->filter()->values() : collect();
                @endphp
                <div class="p-4 rounded-[22px] bg-[#F9F7F4] space-y-3"
                     data-id="{{ $stafItem->id_staf }}"
                     data-nama="{{ e($stafItem->nama_lengkap) }}"
                     data-email="{{ e($stafItem->email) }}"
                     data-telp="{{ e($stafItem->no_hp_staf) }}"
                     data-spesialisasi="{{ e($stafItem->spesialisasi) }}"
                     data-roles='@json($stafItem->roles ? $stafItem->roles->pluck("id_role") : [])'
                     data-status="{{ e($stafItem->status) }}"
                     data-alamat="{{ e($stafItem->alamat) }}"
                     data-tgl="{{ e($stafItem->tanggal_lahir) }}"
                     data-foto="{{ e($stafItem->foto) }}">

                    <div class="flex items-start justify-between gap-2.5 border-b border-[#E6E0D6] pb-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if(!empty($stafItem->foto) && file_exists(public_path('images/staf/' . $stafItem->foto)))
                                <div class="w-11 h-11 rounded-full overflow-hidden border-2 border-[#E6E0D6] bg-[#EFECE6] shrink-0">
                                    <img src="{{ asset('images/staf/' . $stafItem->foto) }}"
                                         alt="{{ $stafItem->nama_lengkap }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="w-11 h-11 rounded-full bg-[#FFE8D6] text-[#EC6907] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h4 class="font-extrabold text-sm text-[#23150B] truncate">{{ $stafItem->nama_lengkap }}</h4>
                                <p class="text-[11px] font-medium text-[#7A6B5E] truncate">{{ $stafItem->email }}</p>
                            </div>
                        </div>

                        @if($stafItem->status == 'Aktif')
                            <span class="cb-pill cb-pill-green shrink-0">Aktif</span>
                        @else
                            <span class="cb-pill cb-pill-white shrink-0">Nonaktif</span>
                        @endif
                    </div>

                    <div class="cb-info-box p-3 space-y-2 text-xs">
                        <div class="space-y-1">
                            <span class="text-[#7A6B5E] text-[11px] font-semibold block">Posisi / Spesialisasi:</span>
                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach($badgeSpesList as $bSpes)
                                    <span class="cb-pill cb-pill-peach">{{ $bSpes }}</span>
                                @endforeach
                                @foreach($roleNames as $rName)
                                    @if(strtolower($rName) !== strtolower($spesUtama) && !str_contains(strtolower($spesUtama), strtolower($rName)))
                                        <span class="cb-pill cb-pill-white">{{ $rName }}</span>
                                    @endif
                                @endforeach
                                @if(empty($badgeSpesList) && $roleNames->isEmpty())
                                    <span class="cb-pill cb-pill-peach">Staf</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[#7A6B5E] text-[11px] font-semibold">No. HP / WA:</span>
                            <span class="font-extrabold text-[#23150B] tabular-nums">{{ $stafItem->no_hp_staf ?? '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[#7A6B5E] text-[11px] font-semibold">Tgl Lahir:</span>
                            <span class="font-bold text-[#5C4331] tabular-nums">{{ $stafItem->tanggal_lahir ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="pt-1 flex items-center justify-end">
                        <button type="button" onclick="openEditModal(this)" class="cb-btn-dark font-extrabold px-4 py-1.5 text-xs cursor-pointer">
                            Edit
                        </button>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs font-bold text-[#5C4331] bg-[#F9F7F4] rounded-[22px]">
                    Belum ada data staf terdaftar di database.
                </div>
            @endforelse
        </div>

        <!-- MODAL NOTIF SUKSES -->
        <div x-show="modalNotifSukses" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-14 h-14 bg-[#EDF277] text-[#23150B] rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">✓</div>
                <h3 class="text-lg font-extrabold text-[#23150B]">Berhasil!</h3>
                <p class="text-xs font-medium text-[#5C4331] leading-relaxed">{{ session('success') }}</p>
                <button type="button" @click="modalNotifSukses = false" class="cb-btn-dark w-full py-2.5 font-extrabold text-xs cursor-pointer">Tutup</button>
            </div>
        </div>

        <!-- MODAL NOTIF ERROR -->
        <div x-show="modalNotifError" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-14 h-14 bg-rose-500 text-white rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">✕</div>
                <h3 class="text-lg font-extrabold text-[#23150B]">Gagal!</h3>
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
    </div>

    <!-- MODAL TAMBAH STAF -->
    <div id="tambahStafModal" onclick="if (event.target === this) closeTambahStafModal()" class="cb-backdrop hidden items-center justify-center p-4 overflow-y-auto">
        <div class="cb-modal-card max-w-2xl w-full p-6 sm:p-8 my-8 relative max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-4 border-b-2 border-[#E6E0D6] pb-4 mb-5">
                <div>
                    <span class="cb-pill cb-pill-lime">Data Staf</span>
                    <h2 class="text-xl font-extrabold text-[#23150B] mt-1.5">Tambah Staf Baru</h2>
                </div>
                <button type="button" aria-label="Tutup modal" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer" onclick="closeTambahStafModal()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form id="tambahStafForm" action="{{ route('cso.staf.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs" autocomplete="off">
                @csrf
                <input type="hidden" name="spesialisasi" id="tambahSpesialisasiFinal">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Nama Lengkap <span class="text-[#EC6907]">*</span></label>
                        <input type="text" name="nama_lengkap" required placeholder="Nama lengkap staf" value="{{ old('nama_lengkap') }}" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Tanggal Lahir <span class="text-[#EC6907]">*</span></label>
                        <input type="date" name="tanggal_lahir" required value="{{ old('tanggal_lahir') }}" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">No. HP / WhatsApp <span class="text-[#EC6907]">*</span></label>
                        <input type="text" name="no_hp_staf" required placeholder="08xxxxxxxxxx" value="{{ old('no_hp_staf') }}" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Spesialisasi Utama <span class="text-[#EC6907]">*</span></label>
                        <select id="tambahSpesialisasiSelect" onchange="syncTambahGuruField()" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="">-- Pilih Spesialisasi --</option>
                            @foreach($rolesList ?? [] as $role)
                                @php $namaRole = is_object($role) ? $role->nama_role : $role; @endphp
                                <option value="{{ $namaRole }}">{{ ucfirst($namaRole) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="tambahGuruWrapper" class="hidden cb-final-box p-4 space-y-1.5">
                    <label for="tambahInstrumenGuru" class="block font-extrabold uppercase tracking-wider text-[#23150B]">
                        Instrumen / Bidang Guru <span id="tambahGuruRequiredMark" class="text-[#EC6907]">*</span>
                    </label>
                    <input type="text" id="tambahInstrumenGuru" placeholder="Contoh: Vokal, Drum, Gitar, Piano & Biola" class="cb-input w-full !bg-white px-4 py-2 text-sm font-semibold">
                </div>

                <div>
                    <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-2">Akses Multi-Role / Jabatan</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($rolesList ?? [] as $role)
                            @if(is_object($role))
                                <label class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#EFECE6] border border-[#D7CFC4] text-xs font-bold text-[#23150B] cursor-pointer hover:border-[#EC6907] has-[:checked]:bg-[#23150B] has-[:checked]:text-[#EDF277] transition">
                                    <input type="checkbox" name="roles[]" value="{{ $role->id_role }}" data-role-name="{{ strtolower($role->nama_role) }}" onchange="syncTambahGuruField()" class="tambah-role-checkbox w-3.5 h-3.5 accent-[#EC6907]">
                                    <span>{{ $role->nama_role }}</span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Email <span class="text-[#EC6907]">*</span></label>
                        <input type="email" name="email" required placeholder="email@baydemusic.com" value="{{ old('email') }}" autocomplete="off" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Status <span class="text-[#EC6907]">*</span></label>
                        <select name="status" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Foto Profil Staf</label>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg,image/webp" class="cb-input w-full px-3 py-2 text-xs file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-[#EC6907] file:text-white cursor-pointer">
                </div>

                <div>
                    <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Alamat Lengkap <span class="text-[#EC6907]">*</span></label>
                    <textarea name="alamat" rows="2" required placeholder="Alamat domisili staf" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">{{ old('alamat') }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-4 border-t-2 border-[#E6E0D6]">
                    <button type="button" onclick="closeTambahStafModal()" class="cb-btn-stone px-5 py-2.5 font-extrabold cursor-pointer">Batal</button>
                    <button type="submit" class="cb-btn-orange px-6 py-2.5 font-extrabold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT STAF -->
    <div id="editStafModal" onclick="if (event.target === this) closeEditModal()" class="cb-backdrop hidden items-center justify-center p-4 overflow-y-auto">
        <div class="cb-modal-card max-w-2xl w-full p-6 sm:p-8 my-8 relative max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-4 border-b-2 border-[#E6E0D6] pb-4 mb-5">
                <div>
                    <span class="cb-pill cb-pill-peach">Perbarui Data</span>
                    <h2 class="text-xl font-extrabold text-[#23150B] mt-1.5">Edit Data Staf</h2>
                </div>
                <button type="button" aria-label="Tutup modal" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer" onclick="closeEditModal()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form id="editStafForm" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="editStafId">
                <input type="hidden" name="spesialisasi" id="editSpesialisasiFinal">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Nama Lengkap <span class="text-[#EC6907]">*</span></label>
                        <input type="text" name="nama_lengkap" id="editNama" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="editTanggal" class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">No. HP / WhatsApp <span class="text-[#EC6907]">*</span></label>
                        <input type="text" name="no_hp_staf" id="editHp" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Spesialisasi Utama <span class="text-[#EC6907]">*</span></label>
                        <select id="editSpesialisasiSelect" onchange="syncEditGuruField()" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="">-- Pilih Spesialisasi --</option>
                            @foreach($rolesList ?? [] as $role)
                                @php $namaRole = is_object($role) ? $role->nama_role : $role; @endphp
                                <option value="{{ $namaRole }}">{{ ucfirst($namaRole) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="editGuruWrapper" class="hidden cb-final-box p-4 space-y-1.5">
                    <label for="editInstrumenGuru" class="block font-extrabold uppercase tracking-wider text-[#23150B]">
                        Instrumen / Bidang Guru <span id="editGuruRequiredMark" class="text-[#EC6907]">*</span>
                    </label>
                    <input type="text" id="editInstrumenGuru" placeholder="Contoh: Vokal, Drum, Gitar, Piano & Biola" class="cb-input w-full !bg-white px-4 py-2 text-sm font-semibold">
                    <p class="text-[11px] font-medium text-[#5C4331]">
                        Jika spesialisasi utama Guru, akan disimpan sebagai <span class="font-extrabold text-[#23150B]">Guru <Instrumen></span>.
                    </p>
                </div>

                <div>
                    <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-2">Akses Multi-Role / Jabatan</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($rolesList ?? [] as $role)
                            @if(is_object($role))
                                <label class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#EFECE6] border border-[#D7CFC4] text-xs font-bold text-[#23150B] cursor-pointer hover:border-[#EC6907] has-[:checked]:bg-[#23150B] has-[:checked]:text-[#EDF277] transition">
                                    <input type="checkbox" name="roles[]" value="{{ $role->id_role }}" data-role-name="{{ strtolower($role->nama_role) }}" onchange="syncEditGuruField()" class="edit-role-checkbox w-3.5 h-3.5 accent-[#EC6907]">
                                    <span>{{ $role->nama_role }}</span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Email <span class="text-[#EC6907]">*</span></label>
                        <input type="email" name="email" id="editEmail" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Status <span class="text-[#EC6907]">*</span></label>
                        <select name="status" id="editStatus" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Foto Profil</label>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg,image/webp" class="cb-input w-full px-3 py-2 text-xs file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-[#EC6907] file:text-white cursor-pointer">
                </div>

                <div>
                    <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Alamat Lengkap <span class="text-[#EC6907]">*</span></label>
                    <textarea name="alamat" id="editAlamat" rows="2" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold"></textarea>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2.5 pt-4 border-t-2 border-[#E6E0D6]">
                    <button type="button" onclick="openResetPasswordModalFromEdit()" class="cb-btn-stone px-4 py-2.5 font-extrabold cursor-pointer inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                        <span>Reset Password</span>
                    </button>

                    <div class="flex items-center gap-2.5">
                        <button type="button" onclick="closeEditModal()" class="cb-btn-stone px-5 py-2.5 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-6 py-2.5 font-extrabold cursor-pointer">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL RESET PASSWORD STAF -->
    <div id="resetPasswordModal" onclick="if (event.target === this) closeResetPasswordModal()" class="cb-backdrop !z-[10000] hidden items-center justify-center p-4 overflow-y-auto">
        <div class="cb-modal-card max-w-md w-full p-6 sm:p-7 my-8 relative">
            <div class="flex items-start justify-between gap-4 border-b-2 border-[#E6E0D6] pb-4 mb-5">
                <div>
                    <span class="cb-pill cb-pill-sky">Konfirmasi Reset</span>
                    <h2 class="text-xl font-extrabold text-[#23150B] mt-1.5">Reset Password Staf</h2>
                </div>
                <button type="button" aria-label="Tutup modal" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer" onclick="closeResetPasswordModal()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form id="resetPasswordForm" method="POST" class="space-y-4 text-xs">
                @csrf

                <div class="cb-info-box p-3.5 space-y-0.5">
                    <p class="font-extrabold text-sm text-[#23150B]" id="resetStafNama">-</p>
                    <p class="text-[11px] font-medium text-[#7A6B5E]" id="resetStafEmail">-</p>
                </div>

                <div id="resetInfoBox" class="cb-final-box p-3.5 space-y-1">
                    <p id="resetTglHint" class="text-xs font-bold text-[#23150B] leading-relaxed"></p>
                    <p id="resetNoteSub" class="text-[11px] font-medium text-[#5C4331] leading-relaxed">
                        Staf tetap akan diminta mengganti password saat login berikutnya.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-4 border-t-2 border-[#E6E0D6]">
                    <button type="button" onclick="closeResetPasswordModal()" class="cb-btn-stone px-5 py-2.5 font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="resetPasswordSubmitBtn" class="cb-btn-dark px-6 py-2.5 font-extrabold cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        Ya, Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let activeEditStafData = null;

        function hasRoleGuru(checkboxSelector) {
            const checkedBoxes = document.querySelectorAll(checkboxSelector + ':checked');
            for (const box of checkedBoxes) {
                const roleName = (box.dataset.roleName || '').toLowerCase().trim();
                if (roleName.includes('guru') || roleName.includes('pengajar')) {
                    return true;
                }
            }
            return false;
        }

        function isSpesialisasiGuru(selectEl) {
            const spesVal = (selectEl.value || '').toLowerCase().trim();
            return spesVal.includes('guru') || spesVal.includes('pengajar');
        }

        function formatSpesialisasiGuru(selectVal, instrumenVal) {
            const cleanIns = (instrumenVal || '').trim();
            if (!cleanIns) {
                return (selectVal || '').trim();
            }
            if (/^guru\b/i.test(cleanIns)) {
                return cleanIns;
            }
            const prefix = /^pengajar\b/i.test(selectVal || '') ? 'Pengajar' : 'Guru';
            return `${prefix} ${cleanIns}`;
        }

        function syncGuruWrapper(selectEl, wrapper, inputIns, markEl, checkboxSelector) {
            const spesGuru = isSpesialisasiGuru(selectEl);
            const roleGuru = hasRoleGuru(checkboxSelector);

            if (spesGuru || roleGuru) {
                wrapper.classList.remove('hidden');
                inputIns.required = spesGuru;
                if (markEl) markEl.classList.toggle('hidden', !spesGuru);
            } else {
                wrapper.classList.add('hidden');
                inputIns.required = false;
                inputIns.value = '';
                if (markEl) markEl.classList.add('hidden');
            }
        }

        function syncTambahGuruField() {
            syncGuruWrapper(
                document.getElementById('tambahSpesialisasiSelect'),
                document.getElementById('tambahGuruWrapper'),
                document.getElementById('tambahInstrumenGuru'),
                document.getElementById('tambahGuruRequiredMark'),
                '.tambah-role-checkbox'
            );
        }

        function syncEditGuruField() {
            syncGuruWrapper(
                document.getElementById('editSpesialisasiSelect'),
                document.getElementById('editGuruWrapper'),
                document.getElementById('editInstrumenGuru'),
                document.getElementById('editGuruRequiredMark'),
                '.edit-role-checkbox'
            );
        }

        function susunSpesialisasiFinal(selectEl, inputIns) {
            const spesSelectVal = (selectEl.value || '').trim();
            const instrumenVal = (inputIns.value || '').trim();

            if (isSpesialisasiGuru(selectEl) && instrumenVal !== '') {
                return formatSpesialisasiGuru(spesSelectVal, instrumenVal);
            }

            if (instrumenVal !== '') {
                const labelGuru = formatSpesialisasiGuru('Guru', instrumenVal);
                return spesSelectVal ? `${spesSelectVal} (${labelGuru})` : labelGuru;
            }

            return spesSelectVal;
        }

        document.getElementById('tambahStafForm').addEventListener('submit', function () {
            const selectEl = document.getElementById('tambahSpesialisasiSelect');
            const inputIns = document.getElementById('tambahInstrumenGuru');
            const finalInput = document.getElementById('tambahSpesialisasiFinal');

            finalInput.value = susunSpesialisasiFinal(selectEl, inputIns);
        });

        document.getElementById('editStafForm').addEventListener('submit', function () {
            const selectEl = document.getElementById('editSpesialisasiSelect');
            const inputIns = document.getElementById('editInstrumenGuru');
            const finalInput = document.getElementById('editSpesialisasiFinal');

            finalInput.value = susunSpesialisasiFinal(selectEl, inputIns);
        });

        function openTambahStafModal() {
            const el = document.getElementById('tambahStafModal');
            el.classList.remove('hidden');
            el.classList.add('flex');
            syncTambahGuruField();
        }

        function closeTambahStafModal() {
            const el = document.getElementById('tambahStafModal');
            el.classList.remove('flex');
            el.classList.add('hidden');
        }

        function openEditModal(btn) {
            const item = btn.closest('[data-id]');
            if (!item) return;

            activeEditStafData = {
                id: item.dataset.id,
                nama: item.dataset.nama || '-',
                email: item.dataset.email || '-',
                tgl: item.dataset.tgl || '',
            };

            document.getElementById('editStafId').value = item.dataset.id;
            document.getElementById('editNama').value = item.dataset.nama;
            document.getElementById('editEmail').value = item.dataset.email;
            document.getElementById('editTanggal').value = item.dataset.tgl;
            document.getElementById('editHp').value = item.dataset.telp;
            document.getElementById('editStatus').value = item.dataset.status;
            document.getElementById('editAlamat').value = item.dataset.alamat;

            let activeRoles = [];
            try {
                activeRoles = JSON.parse(item.dataset.roles || '[]');
            } catch (e) {
                activeRoles = [];
            }

            document.querySelectorAll('.edit-role-checkbox').forEach(checkbox => {
                checkbox.checked = activeRoles.includes(parseInt(checkbox.value));
            });

            const spesVal = (item.dataset.spesialisasi || '').trim();
            const selectEl = document.getElementById('editSpesialisasiSelect');
            const inputIns = document.getElementById('editInstrumenGuru');

            const comboMatch = spesVal.match(/^(.+?)\s*\((?:guru|pengajar)\s+(.+?)\)$/i);
            if (comboMatch) {
                const jabatanUtama = comboMatch[1].trim();
                const instrumenOnly = comboMatch[2].trim();

                let matchedOption = '';
                for (const opt of selectEl.options) {
                    if (opt.value.toLowerCase().trim() === jabatanUtama.toLowerCase()) {
                        matchedOption = opt.value;
                        break;
                    }
                }
                selectEl.value = matchedOption || jabatanUtama;
                inputIns.value = instrumenOnly;
            } else if (/^(guru|pengajar)\s+/i.test(spesVal)) {
                const prefixMatch = spesVal.match(/^(guru|pengajar)\s+(.+)$/i);
                const prefixWord = prefixMatch ? prefixMatch[1].toLowerCase() : 'guru';
                const instrumenOnly = prefixMatch ? prefixMatch[2].trim() : spesVal;

                let matchedOption = '';
                for (const opt of selectEl.options) {
                    if (opt.value.toLowerCase().trim() === prefixWord) {
                        matchedOption = opt.value;
                        break;
                    }
                }
                selectEl.value = matchedOption || 'guru';
                inputIns.value = instrumenOnly;
            } else {
                selectEl.value = spesVal;
                inputIns.value = '';
            }

            syncEditGuruField();

            document.getElementById('editStafForm').action = '{{ url("cso/staf") }}/' + item.dataset.id;
            const el = document.getElementById('editStafModal');
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeEditModal() {
            const el = document.getElementById('editStafModal');
            el.classList.remove('flex');
            el.classList.add('hidden');
        }

        function openResetPasswordModalFromEdit() {
            if (!activeEditStafData) return;

            const currentTgl = document.getElementById('editTanggal').value || activeEditStafData.tgl;
            const currentNama = document.getElementById('editNama').value || activeEditStafData.nama;
            const currentEmail = document.getElementById('editEmail').value || activeEditStafData.email;

            closeEditModal();

            document.getElementById('resetStafNama').textContent = currentNama || '-';
            document.getElementById('resetStafEmail').textContent = currentEmail || '-';

            const infoBox = document.getElementById('resetInfoBox');
            const hintEl = document.getElementById('resetTglHint');
            const noteSub = document.getElementById('resetNoteSub');
            const submitBtn = document.getElementById('resetPasswordSubmitBtn');

            const rawTgl = (currentTgl || '').trim();
            const match = rawTgl.match(/^(\d{4})-(\d{2})-(\d{2})/);

            if (match) {
                const dmy = `${match[3]}${match[2]}${match[1]}`;
                infoBox.className = 'cb-final-box p-3.5 space-y-1';
                hintEl.innerHTML = `Password akan langsung direset ke tanggal lahir: <span class="font-extrabold tracking-wide">${dmy}</span>`;
                noteSub.classList.remove('hidden');
                submitBtn.disabled = false;
            } else if (!rawTgl) {
                infoBox.className = 'cb-info-box p-3.5 space-y-1';
                hintEl.textContent = 'Tanggal lahir staf belum diisi. Lengkapi terlebih dahulu di menu Edit sebelum mereset password.';
                noteSub.classList.add('hidden');
                submitBtn.disabled = true;
            } else {
                infoBox.className = 'cb-final-box p-3.5 space-y-1';
                hintEl.textContent = 'Password akan langsung direset ke tanggal lahir staf (format dmY).';
                noteSub.classList.remove('hidden');
                submitBtn.disabled = false;
            }

            document.getElementById('resetPasswordForm').action = '{{ url("cso/staf") }}/' + activeEditStafData.id + '/reset-password';
            const el = document.getElementById('resetPasswordModal');
            el.classList.remove('hidden');
            el.classList.add('flex');
        }

        function closeResetPasswordModal() {
            const el = document.getElementById('resetPasswordModal');
            el.classList.remove('flex');
            el.classList.add('hidden');

            if (activeEditStafData) {
                const editModal = document.getElementById('editStafModal');
                editModal.classList.remove('hidden');
                editModal.classList.add('flex');
            }
        }
    </script>
@endpush
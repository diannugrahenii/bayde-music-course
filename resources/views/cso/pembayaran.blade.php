@extends('layouts.app')

@section('title', 'Manajemen Pembayaran & Keuangan')
@section('body_class', 'bg-[#F9F7F4]')

@push('styles')
<style>
    .cb-task-table { min-width: 820px; }
    .cb-task-table.cb-table-master { min-width: 560px; }
    .cb-tab-active { background: #23150B; color: #EDF277; border-radius: 9999px; }
    .cb-tab-inactive { background: #EFECE6; color: #5C4331; border-radius: 9999px; }
    .cb-tab-inactive:hover { background: #E4DFD6; color: #23150B; }
</style>
@endpush

@section('navbar')
    @include('cso.navbar')
@endsection

@section('content')
    <div x-data="{
        activeTab: 'riwayat',
        modalTambah: false,
        modalTarifTambah: false,
        modalTarifEdit: false,
        modalHapusTarif: false,
        editTarifId: '',
        editTarifAction: '',
        hapusTarifAction: '',
        editTarifJenis: '',
        editTarifNominal: 0,
        modalBukti: false,
        buktiUrl: '',
        buktiJudul: '',
        buktiIsPdf: false,
        modalNotifSukses: {{ session('success') ? 'true' : 'false' }},
        modalNotifError: {{ $errors->any() ? 'true' : 'false' }},
        lihatBukti(url, judul) {
            this.buktiUrl = url;
            this.buktiJudul = judul;
            this.buktiIsPdf = url.toLowerCase().split('?')[0].endsWith('.pdf');
            this.modalBukti = true;
        },
        bukaEditTarif(id, jenis, nominal) {
            this.editTarifId = id;
            this.editTarifAction = '{{ url('cso/tarif-pembayaran') }}/' + id;
            this.hapusTarifAction = '{{ url('cso/tarif-pembayaran') }}/' + id;
            this.editTarifJenis = jenis;
            this.editTarifNominal = nominal;
            this.modalTarifEdit = true;
        },
        mintaHapusTarif() {
            this.modalTarifEdit = false;
            this.modalHapusTarif = true;
        }
    }" class="space-y-6 text-[#23150B]">

        <!-- HERO HEADER SECTION -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 animate-fade-up">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight">
                        Pembayaran & Keuangan
                    </h1>
                    <span class="cb-pill cb-pill-lime text-[11px] !px-3.5 !py-1.5 tabular-nums">
                        {{ count($pembayaranList ?? []) }} Transaksi
                    </span>
                </div>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Kelola riwayat pembayaran siswa dan pengaturan nominal biaya.
                </p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button type="button"
                        x-show="activeTab === 'master'"
                        @click="modalTarifTambah = true"
                        class="cb-btn-orange font-extrabold text-xs py-2.5 px-5 inline-flex items-center gap-2 shrink-0 cursor-pointer"
                        x-cloak>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Jenis Biaya</span>
                </button>

                <button type="button"
                        x-show="activeTab === 'riwayat'"
                        @click="modalTambah = true"
                        class="cb-btn-orange font-extrabold text-xs py-2.5 px-5 inline-flex items-center gap-2 shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Input Pembayaran</span>
                </button>
            </div>
        </div>

        <!-- TAB NAVIGASI PILL -->
        <div class="flex flex-wrap items-center gap-2.5 animate-fade-up">
            <button type="button"
                    @click="activeTab = 'riwayat'"
                    :class="activeTab === 'riwayat' ? 'cb-tab-active' : 'cb-tab-inactive'"
                    class="px-5 py-2.5 text-xs font-extrabold transition cursor-pointer">
                Riwayat Transaksi
            </button>

            <button type="button"
                    @click="activeTab = 'master'"
                    :class="activeTab === 'master' ? 'cb-tab-active' : 'cb-tab-inactive'"
                    class="px-5 py-2.5 text-xs font-extrabold transition inline-flex items-center gap-2 cursor-pointer">
                <span>Master Nominal Pembayaran</span>
                <span :class="activeTab === 'master' ? 'bg-[#EDF277] text-[#23150B]' : 'bg-[#DDD7CC] text-[#23150B]'"
                      class="px-2 py-0.5 rounded-full text-[10px] font-extrabold tabular-nums">
                    {{ count($tarifList ?? []) }}
                </span>
            </button>
        </div>

        <!-- TAB 1: RIWAYAT PEMBAYARAN -->
        <div x-show="activeTab === 'riwayat'" class="cb-orange-panel p-5 sm:p-7 animate-fade-up delay-1">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                        Riwayat Transaksi Masuk
                    </h2>
                    <p class="text-xs font-medium text-white/85 mt-0.5">
                        Seluruh catatan pembayaran yang telah diverifikasi.
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs !px-4 !py-2 tabular-nums">
                    Total: {{ count($pembayaranList ?? []) }}
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table text-left">
                    <thead>
                        <tr>
                            <th>No. Nota</th>
                            <th>Tanggal</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Pembayaran</th>
                            <th>Nominal</th>
                            <th>Metode</th>
                            <th class="text-center">Bukti</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembayaranList ?? [] as $bayar)
                            @php
                                $badgeJenis = match($bayar->jenis_pembayaran) {
                                    'Project Video' => 'cb-pill-purple',
                                    'SPP Bulanan'   => 'cb-pill-sky',
                                    default         => 'cb-pill-peach',
                                };

                                $namaSiswaBayar = $bayar->siswa->nama_lengkap
                                    ?? \App\Models\Pendaftaran::where('id_pendaftaran', $bayar->id_siswa)->value('nama_lengkap')
                                    ?? '-';

                                $fileBukti = $bayar->bukti_pembayaran ?? null;
                                $urlBukti = null;
                                if (!empty($fileBukti)) {
                                    if (str_starts_with($fileBukti, 'http')) {
                                        $urlBukti = $fileBukti;
                                    } elseif (file_exists(public_path('images/bukti_pembayaran/' . $fileBukti))) {
                                        $urlBukti = asset('images/bukti_pembayaran/' . $fileBukti);
                                    } else {
                                        $urlBukti = asset('storage/' . ltrim($fileBukti, '/'));
                                    }
                                }

                                $judulBukti = 'Nota ' . $bayar->id_pembayaran . ' - ' . $namaSiswaBayar;
                                $nominalDiskon = (int) ($bayar->nominal_diskon ?? 0);
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap">
                                    <span class="cb-pill cb-pill-white tabular-nums">
                                        {{ $bayar->id_pembayaran }}
                                    </span>
                                </td>
                                <td class="text-[#FFE4CC] font-bold whitespace-nowrap tabular-nums">
                                    {{ \Carbon\Carbon::parse($bayar->tgl_bayar)->format('d/m/Y') }}
                                </td>
                                <td class="font-extrabold text-white text-[13px]">
                                    {{ $namaSiswaBayar }}
                                </td>
                                <td class="whitespace-nowrap">
                                    <span class="cb-pill {{ $badgeJenis }}">
                                        {{ $bayar->jenis_pembayaran }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap tabular-nums">
                                    <div class="font-extrabold text-[#EDF277] text-[13px]">
                                        Rp {{ number_format($bayar->nominal, 0, ',', '.') }}
                                    </div>
                                    @if($nominalDiskon > 0)
                                        <div class="text-[10px] font-bold text-[#FFE4CC] mt-0.5">
                                            Diskon -Rp {{ number_format($nominalDiskon, 0, ',', '.') }}
                                            @if(!empty($bayar->keterangan_diskon))
                                                ({{ $bayar->keterangan_diskon }})
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="text-white/95 font-bold whitespace-nowrap">
                                    {{ $bayar->metode_pembayaran }}
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    @if($urlBukti)
                                        <button type="button"
                                                @click="lihatBukti(@js($urlBukti), @js($judulBukti))"
                                                class="cb-btn-lime inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-extrabold cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <span>Lihat</span>
                                        </button>
                                    @else
                                        <span class="text-white/50 font-bold">—</span>
                                    @endif
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <span class="cb-pill cb-pill-green">
                                        {{ $bayar->status_verifikasi }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <div class="w-12 h-12 mx-auto mb-2.5 rounded-full bg-[#EFECE6] text-[#EC6907] flex items-center justify-center">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs font-bold text-[#5C4331]">
                                        Belum ada data pembayaran yang dicatat. Silakan klik tombol "Input Pembayaran" di atas.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: MASTER JENIS & NOMINAL PEMBAYARAN -->
        <div x-show="activeTab === 'master'" class="cb-orange-panel p-5 sm:p-7 animate-fade-up delay-1" x-cloak>
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                        Master Nominal Pembayaran
                    </h2>
                    <p class="text-xs font-medium text-white/85 mt-0.5">
                        Atur nominal default yang otomatis muncul saat menginput pembayaran.
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs !px-4 !py-2 tabular-nums">
                    {{ count($tarifList ?? []) }} Jenis
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table cb-table-master text-left">
                    <thead>
                        <tr>
                            <th class="w-16">No</th>
                            <th>Jenis Pembayaran</th>
                            <th>Nominal Default</th>
                            <th class="text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tarifList ?? [] as $idx => $tarif)
                            <tr>
                                <td class="whitespace-nowrap">
                                    <span class="cb-pill cb-pill-white tabular-nums">{{ $idx + 1 }}</span>
                                </td>
                                <td class="font-extrabold text-white text-[13px]">
                                    {{ $tarif->jenis_pembayaran }}
                                </td>
                                <td class="font-extrabold text-[#EDF277] whitespace-nowrap tabular-nums text-[13px]">
                                    Rp {{ number_format($tarif->nominal, 0, ',', '.') }}
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <button type="button"
                                            @click="bukaEditTarif(@js($tarif->id_tarif), @js($tarif->jenis_pembayaran), {{ (int) $tarif->nominal }})"
                                            class="cb-btn-lime font-extrabold text-[11px] px-4 py-1.5 cursor-pointer">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <p class="text-xs font-bold text-[#5C4331]">
                                        Belum ada data master nominal pembayaran. Klik "+ Tambah Jenis Biaya" di atas.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah Master Tarif -->
        <div x-show="modalTarifTambah"
             @click.self="modalTarifTambah = false"
             class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-md w-full p-6 space-y-4">
                <div class="flex items-start justify-between gap-3 border-b-2 border-[#E6E0D6] pb-3.5">
                    <div>
                        <span class="cb-pill cb-pill-lime">Data Master</span>
                        <h3 class="text-lg font-extrabold text-[#23150B] mt-1.5">Tambah Jenis & Nominal Biaya</h3>
                    </div>
                    <button type="button" @click="modalTarifTambah = false"
                            class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('cso.tarif.store') }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Jenis Pembayaran <span class="text-[#EC6907]">*</span></label>
                        <input type="text" name="jenis_pembayaran" required placeholder="Contoh: SPP Bulanan, Registrasi, Ujian Kenaikan Grade"
                               class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Nominal Default (Rp) <span class="text-[#EC6907]">*</span></label>
                        <input type="number" name="nominal" min="0" required placeholder="Contoh: 400000"
                               class="cb-input w-full px-4 py-2.5 text-sm font-bold [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalTarifTambah = false" class="cb-btn-stone px-5 py-2.5 font-extrabold cursor-pointer">Batal</button>
                        <button type="submit" class="cb-btn-orange px-6 py-2.5 font-extrabold cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Master Tarif -->
        <div x-show="modalTarifEdit"
             @click.self="modalTarifEdit = false"
             class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-md w-full p-6 space-y-4">
                <div class="flex items-start justify-between gap-3 border-b-2 border-[#E6E0D6] pb-3.5">
                    <div>
                        <span class="cb-pill cb-pill-peach">Perbarui Master</span>
                        <h3 class="text-lg font-extrabold text-[#23150B] mt-1.5">Edit Jenis & Nominal Biaya</h3>
                    </div>
                    <button type="button" @click="modalTarifEdit = false"
                            class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form :action="editTarifAction" method="POST" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Jenis Pembayaran <span class="text-[#EC6907]">*</span></label>
                        <input type="text" name="jenis_pembayaran" x-model="editTarifJenis" required
                               class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">Nominal Default (Rp) <span class="text-[#EC6907]">*</span></label>
                        <input type="number" name="nominal" x-model="editTarifNominal" min="0" required
                               class="cb-input w-full px-4 py-2.5 text-sm font-bold [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                    </div>
                    <div class="flex items-center justify-between gap-2 pt-3 border-t-2 border-[#E6E0D6]">
                        <button type="button"
                                @click="mintaHapusTarif()"
                                class="cb-btn-danger px-4 py-2.5 font-extrabold cursor-pointer inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Hapus</span>
                        </button>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="modalTarifEdit = false" class="cb-btn-stone px-4 py-2.5 font-extrabold cursor-pointer">Batal</button>
                            <button type="submit" class="cb-btn-orange px-5 py-2.5 font-extrabold cursor-pointer">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Konfirmasi Hapus Master Tarif -->
        <div x-show="modalHapusTarif"
             @click.self="modalHapusTarif = false; modalTarifEdit = true"
             class="cb-backdrop !z-[10000] flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-12 h-12 bg-rose-100 text-rose-700 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div class="space-y-1">
                    <span class="cb-pill cb-pill-peach">Konfirmasi Hapus</span>
                    <h3 class="text-lg font-extrabold text-[#23150B] pt-1">Hapus Jenis Biaya?</h3>
                    <p class="text-xs font-medium text-[#5C4331] leading-relaxed">
                        Jenis pembayaran <span class="font-extrabold text-[#23150B]" x-text="editTarifJenis"></span> akan dihapus permanen dari master nominal.
                    </p>
                </div>

                <form :action="hapusTarifAction" method="POST" class="flex items-center gap-2 pt-2">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            @click="modalHapusTarif = false; modalTarifEdit = true"
                            class="cb-btn-stone flex-1 py-2.5 font-extrabold text-xs cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs rounded-full transition cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Modal Preview Bukti Pembayaran -->
        <div x-show="modalBukti"
             @click.self="modalBukti = false"
             class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-lg w-full p-5 sm:p-6 space-y-4">
                <div class="flex items-start justify-between gap-3 border-b-2 border-[#E6E0D6] pb-3.5">
                    <div class="min-w-0">
                        <span class="cb-pill cb-pill-lime">Bukti Pembayaran</span>
                        <h3 class="text-sm sm:text-base font-extrabold text-[#23150B] mt-1.5 truncate" x-text="buktiJudul"></h3>
                    </div>
                    <button type="button" @click="modalBukti = false"
                            class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition cursor-pointer shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="bg-[#EFECE6] rounded-2xl p-3 flex items-center justify-center max-h-[65vh] overflow-auto">
                    <template x-if="!buktiIsPdf">
                        <img :src="buktiUrl" alt="Bukti Pembayaran" class="max-h-[58vh] w-auto rounded-xl object-contain">
                    </template>
                    <template x-if="buktiIsPdf">
                        <iframe :src="buktiUrl" class="w-full h-[58vh] rounded-xl border-0"></iframe>
                    </template>
                </div>

                <div class="flex items-center justify-between gap-2 pt-2 border-t-2 border-[#E6E0D6]">
                    <a :href="buktiUrl" target="_blank" rel="noopener noreferrer"
                       class="text-xs font-extrabold text-[#EC6907] hover:underline inline-flex items-center gap-1">
                        <span>Buka di Tab Baru</span>
                    </a>
                    <button type="button" @click="modalBukti = false" class="cb-btn-dark px-5 py-2 font-extrabold text-xs cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal Notifikasi Sukses -->
        <div x-show="modalNotifSukses" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-12 h-12 bg-[#EDF277] text-[#23150B] rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">✓</div>
                <h3 class="text-lg font-extrabold text-[#23150B]">Berhasil!</h3>
                <p class="text-xs font-medium text-[#5C4331] leading-relaxed">{{ session('success') }}</p>
                <button type="button" @click="modalNotifSukses = false" class="cb-btn-dark w-full py-2.5 font-extrabold text-xs cursor-pointer">Tutup</button>
            </div>
        </div>

        <!-- Modal Notifikasi Error -->
        <div x-show="modalNotifError" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-12 h-12 bg-rose-500 text-white rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">✕</div>
                <h3 class="text-lg font-extrabold text-[#23150B]">Gagal!</h3>
                <div class="text-xs font-semibold text-rose-700 space-y-1 text-left bg-rose-50 p-3.5 rounded-2xl">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" @click="modalNotifError = false" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs rounded-full transition cursor-pointer">Mengerti / Kembali</button>
            </div>
        </div>

        <!-- Modal Form Input Pembayaran -->
        <div x-show="modalTambah"
             @click.self="modalTambah = false"
             class="cb-backdrop flex items-center justify-center p-4 overflow-y-auto" x-cloak>
            <div class="cb-modal-card max-w-lg w-full p-5 sm:p-7 space-y-5 max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-start justify-between gap-4 border-b-2 border-[#E6E0D6] pb-4">
                    <div>
                        <span class="cb-pill cb-pill-lime">Keuangan</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#23150B] mt-1.5">Form Input Pembayaran</h3>
                    </div>
                    <button type="button" @click="modalTambah = false" aria-label="Tutup modal"
                            class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('cso.pembayaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs"
                      x-data='{
                          metode: "Transfer",
                          jenisDipilih: "",
                          nominalInput: 0,
                          pakaiDiskon: false,
                          diskonInput: 0,
                          keteranganDiskon: "",
                          tarifItems: @json(($tarifList ?? collect())->map(fn($t) => [
                              "jenis" => $t->jenis_pembayaran,
                              "nominal" => $t->nominal,
                          ])->values()),
                          get totalAkhir() {
                              const awal = Number(this.nominalInput) || 0;
                              const disc = this.pakaiDiskon ? Math.max(0, Number(this.diskonInput) || 0) : 0;
                              return Math.max(0, awal - disc);
                          },
                          pilihJenis() {
                              if (!this.jenisDipilih) {
                                  this.nominalInput = 0;
                                  return;
                              }
                              const target = this.jenisDipilih.toLowerCase();
                              const match = this.tarifItems.find(item => {
                                  const j = (item.jenis || "").toLowerCase();
                                  if (j === target) return true;
                                  if (target === "pendaftaran") return j.includes("daftar") || j.includes("regist");
                                  if (target === "spp bulanan") return j.includes("spp");
                                  if (target === "project video") return j.includes("project") || j.includes("video");
                                  if (target === "konser") return j.includes("konser") || j.includes("pentas");
                                  return false;
                              });
                              this.nominalInput = match ? Number(match.nominal) : 0;
                          }
                      }'>
                    @csrf

                    <!-- Pilih Siswa -->
                    <div x-data='{
                        open: false,
                        search: "",
                        selectedId: "",
                        selectedLabel: "-- Pilih Siswa / Calon Siswa --",
                        optionsSiswa: @json(($gabungSiswa ?? collect())->map(fn($item) => [
                            "id"   => (string) $item->id_siswa,
                            "name" => $item->nama_lengkap . " (" . $item->id_siswa . ")",
                        ])),
                        get filteredSiswa() {
                            if (!this.search) return this.optionsSiswa;
                            return this.optionsSiswa.filter(s => s.name.toLowerCase().includes(this.search.toLowerCase()));
                        }
                    }' class="relative">
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                            Pilih Siswa / Calon Siswa <span class="text-[#EC6907]">*</span>
                        </label>

                        <input type="hidden" name="id_siswa" :value="selectedId" required>

                        <div @click="open = !open"
                             :class="open ? 'border-[#EC6907] bg-white' : 'border-[#D7CFC4] bg-[#EFECE6]'"
                             class="w-full border-[1.5px] rounded-2xl px-4 py-2.5 text-sm font-semibold cursor-pointer flex justify-between items-center transition">
                            <span x-text="selectedLabel" :class="selectedId ? 'text-[#23150B]' : 'text-[#8C7B6E]'"></span>
                            <svg class="w-4 h-4 text-[#7A6B5E] transition-transform" :class="open ? 'rotate-180 text-[#EC6907]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>

                        <div x-show="open" @click.away="open = false" class="absolute z-20 w-full mt-1.5 bg-white border-[1.5px] border-[#D7CFC4] rounded-2xl shadow-lg max-h-60 overflow-y-auto p-2" x-cloak>
                            <input type="text" x-model="search" placeholder="Ketik nama siswa..."
                                   class="w-full bg-[#EFECE6] rounded-xl px-3 py-2 text-xs font-semibold text-[#23150B] mb-2 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#EC6907]/30 transition">

                            <template x-for="siswa in filteredSiswa" :key="siswa.id">
                                <div @click="selectedId = siswa.id; selectedLabel = siswa.name; open = false; search = ''"
                                     class="px-3 py-2 text-xs font-bold text-[#23150B] hover:bg-[#FFE8D6] hover:text-[#EC6907] rounded-xl cursor-pointer transition"
                                     x-text="siswa.name">
                                </div>
                            </template>

                            <div x-show="filteredSiswa.length === 0" class="px-3 py-3 text-xs text-[#8C7B6E] italic text-center">
                                Siswa tidak ditemukan...
                            </div>
                        </div>
                    </div>

                    <!-- Jenis Pembayaran -->
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                            Jenis Pembayaran <span class="text-[#EC6907]">*</span>
                        </label>
                        <select name="jenis_pembayaran"
                                x-model="jenisDipilih"
                                @change="pilihJenis()"
                                required
                                class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="">-- Pilih Jenis Pembayaran --</option>
                            @foreach(['Pendaftaran', 'SPP Bulanan', 'Project Video', 'Konser'] as $jenisEnum)
                                @php
                                    $tarifCocok = ($tarifList ?? collect())->first(function ($t) use ($jenisEnum) {
                                        $j = strtolower(trim($t->jenis_pembayaran ?? ''));
                                        $target = strtolower($jenisEnum);
                                        if ($j === $target) return true;
                                        if ($target === 'pendaftaran') return str_contains($j, 'daftar') || str_contains($j, 'regist');
                                        if ($target === 'spp bulanan') return str_contains($j, 'spp');
                                        if ($target === 'project video') return str_contains($j, 'project') || str_contains($j, 'video');
                                        if ($target === 'konser') return str_contains($j, 'konser') || str_contains($j, 'pentas');
                                        return false;
                                    });
                                @endphp
                                <option value="{{ $jenisEnum }}">
                                    {{ $jenisEnum }}{{ $tarifCocok ? ' (Rp ' . number_format($tarifCocok->nominal, 0, ',', '.') . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nominal & Tanggal -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                Nominal Default (Rp) <span class="text-[#EC6907]">*</span>
                            </label>
                            <input type="hidden" name="nominal" :value="totalAkhir">
                            <input type="number"
                                   x-model="nominalInput"
                                   disabled
                                   placeholder="Pilih jenis pembayaran..."
                                   class="w-full bg-[#E6E0D6] border-[1.5px] border-[#D7CFC4] rounded-2xl px-4 py-2.5 text-sm font-extrabold text-[#5C4331] placeholder:font-normal placeholder:text-[#8C7B6E] cursor-not-allowed select-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                        </div>
                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                Tanggal Bayar <span class="text-[#EC6907]">*</span>
                            </label>
                            <input type="date" name="tgl_bayar" value="{{ date('Y-m-d') }}" required
                                   class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                        </div>
                    </div>

                    <!-- Diskon Bersyarat -->
                    <div class="cb-info-box p-3.5 space-y-3" x-show="nominalInput > 0" x-cloak>
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="pakai_diskon" value="1" x-model="pakaiDiskon"
                                   @change="if (!pakaiDiskon) { diskonInput = 0; keteranganDiskon = ''; }"
                                   class="w-4 h-4 rounded accent-[#EC6907]">
                            <span class="font-extrabold text-[#23150B]">Terapkan Diskon / Potongan (Jika Memenuhi Syarat)</span>
                        </label>

                        <div x-show="pakaiDiskon" x-transition class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">
                                    Potongan Diskon (Rp) *
                                </label>
                                <input type="number"
                                       name="nominal_diskon"
                                       x-model="diskonInput"
                                       min="0"
                                       :max="nominalInput"
                                       :required="pakaiDiskon"
                                       placeholder="Contoh: 50000"
                                       class="cb-input !bg-white w-full px-3.5 py-2 text-sm font-bold [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                            </div>
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1">
                                    Alasan / Syarat Diskon *
                                </label>
                                <input type="text"
                                       name="keterangan_diskon"
                                       x-model="keteranganDiskon"
                                       :required="pakaiDiskon"
                                       placeholder="Contoh: Promo Kakak Adik"
                                       class="cb-input !bg-white w-full px-3.5 py-2 text-sm font-semibold">
                            </div>
                        </div>

                        <div x-show="pakaiDiskon" class="flex items-center justify-between pt-2 border-t border-[#E6E0D6]">
                            <span class="font-extrabold text-[#5C4331]">Total Dibayar Setelah Diskon:</span>
                            <span class="text-sm font-extrabold text-[#EC6907] tabular-nums"
                                  x-text="'Rp ' + totalAkhir.toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                            Metode Pembayaran <span class="text-[#EC6907]">*</span>
                        </label>
                        <select name="metode_pembayaran" x-model="metode" required class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                            <option value="Transfer">Transfer Bank</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Cash">Cash</option>
                        </select>
                    </div>

                    <!-- Input Bukti Pembayaran -->
                    <div x-data='{
                        cameraOpen: false,
                        cameraError: "",
                        capturedPreview: "",
                        hasFile: false,
                        stream: null,
                        facingMode: "environment",
                        async startCamera() {
                            this.cameraError = "";
                            this.cameraOpen = true;
                            await this.$nextTick();
                            this.initStream();
                        },
                        async initStream() {
                            this.stopStreamOnly();
                            try {
                                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                                    this.cameraError = "Browser tidak mendukung akses kamera langsung. Silakan gunakan tombol Pilih File.";
                                    return;
                                }
                                this.stream = await navigator.mediaDevices.getUserMedia({
                                    video: { facingMode: { ideal: this.facingMode } },
                                    audio: false
                                });
                                if (this.$refs.videoPreview) {
                                    this.$refs.videoPreview.srcObject = this.stream;
                                }
                            } catch (err) {
                                this.cameraError = "Kamera tidak dapat diakses atau izin kamera ditolak. Pastikan izin kamera aktif atau gunakan Pilih File.";
                            }
                        },
                        switchCamera() {
                            this.facingMode = this.facingMode === "environment" ? "user" : "environment";
                            this.initStream();
                        },
                        capturePhoto() {
                            const video = this.$refs.videoPreview;
                            const canvas = this.$refs.photoCanvas;
                            const fileInput = this.$refs.buktiFileInput;
                            if (!video || !canvas || !fileInput) return;

                            const width = video.videoWidth || 1280;
                            const height = video.videoHeight || 720;
                            canvas.width = width;
                            canvas.height = height;

                            const ctx = canvas.getContext("2d");
                            ctx.drawImage(video, 0, 0, width, height);

                            canvas.toBlob((blob) => {
                                if (!blob) return;
                                const fileName = "bukti-pembayaran-" + Date.now() + ".jpg";
                                const file = new File([blob], fileName, { type: "image/jpeg" });

                                const dataTransfer = new DataTransfer();
                                dataTransfer.items.add(file);
                                fileInput.files = dataTransfer.files;

                                this.capturedPreview = URL.createObjectURL(blob);
                                this.hasFile = true;
                                this.closeCamera();
                            }, "image/jpeg", 0.9);
                        },
                        onFileChange(event) {
                            const file = event.target.files[0];
                            if (!file) {
                                this.capturedPreview = "";
                                this.hasFile = false;
                                return;
                            }
                            this.hasFile = true;
                            if (file.type && file.type.startsWith("image/")) {
                                this.capturedPreview = URL.createObjectURL(file);
                            } else {
                                this.capturedPreview = "";
                            }
                        },
                        clearFile() {
                            if (this.$refs.buktiFileInput) {
                                this.$refs.buktiFileInput.value = "";
                            }
                            this.capturedPreview = "";
                            this.hasFile = false;
                        },
                        stopStreamOnly() {
                            if (this.stream) {
                                this.stream.getTracks().forEach(track => track.stop());
                                this.stream = null;
                            }
                        },
                        closeCamera() {
                            this.stopStreamOnly();
                            this.cameraOpen = false;
                            this.cameraError = "";
                        }
                    }'
                    x-effect="if (!modalTambah) { closeCamera(); }">

                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331]">
                                Bukti Pembayaran
                                <span x-show="metode !== 'Cash'" class="text-[#EC6907]">*</span>
                            </label>

                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                        @click="startCamera()"
                                        class="cb-btn-lime inline-flex items-center gap-1.5 px-3 py-1.5 font-extrabold text-[11px] cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span>Buka Kamera</span>
                                </button>

                                <button type="button"
                                        x-show="hasFile"
                                        @click="clearFile()"
                                        class="cb-btn-stone px-2.5 py-1.5 font-extrabold text-[11px] hover:bg-rose-100 hover:text-rose-700 cursor-pointer"
                                        x-cloak>
                                    Hapus
                                </button>
                            </div>
                        </div>

                        <div x-show="cameraOpen" class="mb-3 rounded-2xl bg-[#23150B] p-3 space-y-3" x-cloak>
                            <div x-show="cameraError" class="rounded-xl bg-rose-50 text-rose-700 p-3 text-xs font-semibold" x-text="cameraError"></div>

                            <div x-show="!cameraError" class="relative overflow-hidden rounded-xl bg-black aspect-video flex items-center justify-center">
                                <video x-ref="videoPreview" autoplay playsinline muted class="w-full h-full object-cover"></video>
                            </div>

                            <canvas x-ref="photoCanvas" class="hidden"></canvas>

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <button type="button"
                                        @click="switchCamera()"
                                        class="px-3.5 py-2 rounded-full bg-[#3B281B] hover:bg-[#523927] text-white font-bold text-[11px] transition cursor-pointer">
                                    Ganti Kamera
                                </button>

                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="closeCamera()"
                                            class="px-3.5 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold text-[11px] transition cursor-pointer">
                                        Batal
                                    </button>
                                    <button type="button"
                                            x-show="!cameraError"
                                            @click="capturePhoto()"
                                            class="cb-btn-orange px-4 py-2 font-extrabold text-[11px] cursor-pointer">
                                        Ambil Foto
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div x-show="capturedPreview" class="mb-3 rounded-2xl bg-[#FFE8D6] p-3 flex items-center gap-3" x-cloak>
                            <img :src="capturedPreview" alt="Preview Bukti Pembayaran" class="w-20 h-20 object-cover rounded-xl shrink-0">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-extrabold text-[#23150B]">Foto bukti siap dikirim</p>
                                <p class="text-[11px] text-[#5C4331] mt-0.5">Kamu bisa mengambil ulang lewat tombol Buka Kamera atau memilih file lain.</p>
                            </div>
                        </div>

                        <input type="file"
                               x-ref="buktiFileInput"
                               name="bukti_pembayaran"
                               @change="onFileChange($event)"
                               accept="image/jpeg,image/png,image/jpg,image/webp,application/pdf"
                               :required="metode !== 'Cash'"
                               class="cb-input w-full px-3 py-2 text-xs file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-[#EC6907] file:text-white hover:file:brightness-105 cursor-pointer">
                        <p class="text-[11px] text-[#7A6B5E] mt-1">
                            Bisa langsung via kamera atau pilih file JPG, PNG, WEBP, maupun PDF (Maks. 5MB).
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-4 border-t-2 border-[#E6E0D6]">
                        <button type="button" @click="modalTambah = false" class="cb-btn-stone px-5 py-2.5 text-xs font-extrabold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="cb-btn-orange px-6 py-2.5 text-xs font-extrabold cursor-pointer">
                            Simpan & Verifikasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
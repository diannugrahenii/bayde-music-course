@extends('layouts.app')

@section('title', 'Konfirmasi Pendaftaran')
@section('body_class', 'bg-[#F9F7F4]')

@push('styles')
<style>
    .cb-task-table { min-width: 760px; }
    .cb-select { background: #EFECE6; color: #23150B; border: 1.5px solid #D7CFC4; border-radius: 9999px; transition: border-color 0.15s ease, background 0.15s ease; }
    .cb-select:focus { outline: none; border-color: #EC6907; background: #FFFFFF; }
    .cb-btn-wa { background: #16A34A; color: #FFFFFF; border-radius: 9999px; transition: background 0.15s ease, transform 0.12s ease; }
    .cb-btn-wa:hover { background: #15803D; transform: translateY(-1px); }
    .cb-info-box { background: #EFECE6; border: 1.5px solid #E2DBD0; border-radius: 22px; }
    .cb-final-box { background: #FFE8D6; border: 1.5px solid #EC6907; border-radius: 24px; }
    .cb-final-select { background: #FFFFFF; border: 1.5px solid #D7CFC4; border-radius: 9999px; color: #23150B; }
    .cb-final-select:focus { outline: none; border-color: #EC6907; }
</style>
@endpush

@section('navbar')
    @include('cso.navbar')
@endsection

@section('content')
    @php
        $statusRows = collect($pendaftaran)->map(function ($item) {
            $st = $item->status_pendaftaran ?? 'Pending';
            return in_array($st, ['Trial', 'Terjadwal Trial']) ? 'Trial' : 'Pending';
        })->values();
    @endphp

    <div x-data='{
        filterStatus: "Semua",
        statusRows: @json($statusRows),
        modalNotifSukses: {{ session("success") ? "true" : "false" }},
        modalNotifError: {{ $errors->any() ? "true" : "false" }},
        get jumlahTampil() {
            if (this.filterStatus === "Semua") return this.statusRows.length;
            return this.statusRows.filter(st => st === this.filterStatus).length;
        }
    }' class="space-y-6 text-[#23150B]">

        <!-- HERO HEADER & FILTER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 animate-fade-up">
            <div>
                <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight">
                    Pendaftaran Siswa Baru
                </h1>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Verifikasi data calon siswa baru dan tentukan instrumen konsentrasi final.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <select x-model="filterStatus"
                            class="cb-select appearance-none pl-4 pr-10 py-2.5 text-xs font-extrabold cursor-pointer">
                        <option value="Semua">Semua Status</option>
                        <option value="Pending">Baru</option>
                        <option value="Trial">Terjadwal Trial</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-[#23150B]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </div>
                </div>

                <a href="{{ route('pendaftaran.create') }}" target="_blank"
                   class="cb-btn-orange font-extrabold text-xs py-2.5 px-5 inline-flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Form Pendaftaran</span>
                </a>
            </div>
        </div>

        <!-- PANEL UTAMA DAFTAR PENDAFTARAN (#EC6907, KARTU TERANG #F9F7F4) -->
        <div id="kontenKonfirmasi" class="cb-orange-panel p-5 sm:p-7 animate-fade-up delay-1">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                        Daftar Antrean Pendaftar
                    </h2>
                    <p class="text-xs font-medium text-white/85 mt-0.5">
                        Diperbarui otomatis setiap 10 detik tanpa reload halaman.
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs !px-4 !py-2 tabular-nums">
                    Total: <span class="ml-1" x-text="jumlahTampil">{{ count($pendaftaran) }}</span>
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table text-left">
                    <thead>
                        <tr>
                            <th>ID Pendaftaran</th>
                            <th>Nama Siswa</th>
                            <th>Pilihan Instrumen</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-pendaftaran">
                        @forelse($pendaftaran as $item)
                            @php
                                $st = $item->status_pendaftaran ?? 'Pending';
                                $isTrialStatus = in_array($st, ['Trial', 'Terjadwal Trial']);
                                $kategoriFilter = $isTrialStatus ? 'Trial' : 'Pending';
                                $badgeStatus = match($st) {
                                    'Terjadwal Trial', 'Trial' => 'cb-pill-sky',
                                    default                    => 'cb-pill-lime',
                                };
                            @endphp
                            <tr x-show="filterStatus === 'Semua' || filterStatus === '{{ $kategoriFilter }}'">
                                <td class="whitespace-nowrap">
                                    <span class="cb-pill cb-pill-white tabular-nums">
                                        {{ $item->id_pendaftaran }}
                                    </span>
                                </td>

                                <td>
                                    <div class="font-extrabold text-white text-[13px]">{{ $item->nama_lengkap }}</div>
                                    <div class="text-[11px] font-medium text-[#FFE4CC] mt-0.5 tabular-nums">WA: {{ $item->no_hp_siswa ?? '-' }}</div>
                                </td>

                                <td>
                                    <div class="flex flex-wrap gap-1.5">
                                        @if($item->instrumenSatu)
                                            <span class="cb-pill cb-pill-peach">
                                                {{ $item->instrumenSatu->nama_instrumen }}
                                            </span>
                                        @endif

                                        @if($item->instrumenDua)
                                            <span class="cb-pill cb-pill-peach">
                                                {{ $item->instrumenDua->nama_instrumen }}
                                            </span>
                                        @endif

                                        @if(!$item->instrumenSatu && !$item->instrumenDua)
                                            <span class="text-xs text-white/60 italic">Belum ada instrumen</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="whitespace-nowrap">
                                    <span class="cb-pill {{ $badgeStatus }}">
                                        {{ $st }}
                                    </span>
                                </td>

                                <td class="text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2 flex-wrap">
                                        <button type="button"
                                                onclick='bukaDetailPendaftaran(@json($item))'
                                                class="cb-btn-lime px-3.5 py-2 text-[11px] font-extrabold cursor-pointer">
                                            Lihat Dokumen
                                        </button>

                                        @php
                                            $nomorHp = preg_replace('/[^0-9]/', '', $item->no_hp_siswa);
                                            if (substr($nomorHp, 0, 1) === '0') {
                                                $nomorHp = '62' . substr($nomorHp, 1);
                                            }
                                            $pesanWa = urlencode("Halo {$item->nama_panggilan}, terima kasih telah mendaftar di Bayde Music Course (ID: {$item->id_pendaftaran}). Kami ingin mengonfirmasi terkait penjadwalan kelas *trial*. Kira-kira bersedia hadir untuk jadwal *trial* di hari dan jam berapa ya? Terima kasih, kami tunggu konfirmasinya");
                                        @endphp

                                        <a href="https://wa.me/{{ $nomorHp }}?text={{ $pesanWa }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="cb-btn-wa inline-flex items-center gap-1.5 px-3.5 py-2 text-[11px] font-extrabold"
                                           title="Kirim pesan WhatsApp ke {{ $item->nama_panggilan }}">
                                            <span>WhatsApp</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <div class="w-12 h-12 mx-auto mb-2.5 rounded-full bg-[#EFECE6] text-[#EC6907] flex items-center justify-center">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs font-bold text-[#5C4331]">Belum ada data pendaftaran yang menunggu konfirmasi.</p>
                                </td>
                            </tr>
                        @endforelse

                        @if(count($pendaftaran) > 0)
                            <tr x-show="jumlahTampil === 0" x-cloak>
                                <td colspan="5" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <div class="w-12 h-12 mx-auto mb-2.5 rounded-full bg-[#EFECE6] text-[#EC6907] flex items-center justify-center">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs font-bold text-[#5C4331]">Belum ada data pendaftaran untuk status yang dipilih.</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL NOTIF SUKSES -->
        <div x-show="modalNotifSukses" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-12 h-12 bg-[#EDF277] text-[#23150B] rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">
                    ✓
                </div>
                <h3 class="text-lg font-extrabold text-[#23150B]">Berhasil!</h3>
                <p class="text-xs font-medium text-[#5C4331]">{{ session('success') }}</p>
                <button @click="modalNotifSukses = false" class="cb-btn-dark w-full py-2.5 font-extrabold text-xs cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>

        <!-- MODAL NOTIF ERROR -->
        <div x-show="modalNotifError" class="cb-backdrop flex items-center justify-center p-4" x-cloak>
            <div class="cb-modal-card max-w-sm w-full p-6 text-center space-y-4">
                <div class="w-12 h-12 bg-rose-500 text-white rounded-full flex items-center justify-center mx-auto text-2xl font-extrabold">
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
                <button @click="modalNotifError = false" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs rounded-full transition cursor-pointer">
                    Mengerti / Kembali
                </button>
            </div>
        </div>

        <!-- MODAL LIHAT DOKUMEN -->
        <div id="modalDetailPendaftaran" class="cb-backdrop flex items-center justify-center hidden p-4 overflow-y-auto">
            <div class="cb-modal-card max-w-2xl w-full p-6 sm:p-8 my-8 relative max-h-[90vh] overflow-y-auto">

                <div class="flex items-start justify-between pb-4 border-b-2 border-[#E6E0D6] mb-6 gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span id="detail_id_badge" class="cb-pill cb-pill-dark">ID: -</span>
                            <span id="detail_status_badge" class="cb-pill cb-pill-lime">Menunggu Konfirmasi</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-[#23150B] tracking-tight">Dokumen Pendaftaran Siswa</h3>
                        <p class="text-xs font-medium text-[#7A6B5E] mt-0.5">Periksa detail data dan tentukan instrumen konsentrasi final.</p>
                    </div>
                    <button type="button" onclick="tutupDetailPendaftaran()"
                            class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition cursor-pointer shrink-0"
                            aria-label="Tutup modal">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-6 text-sm">
                    <div>
                        <h4 class="text-[11px] font-extrabold uppercase tracking-wider text-[#8C7B6E] mb-2.5">1. Data Calon Siswa</h4>
                        <div class="cb-info-box grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 sm:p-5">
                            <div>
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">Nama Lengkap:</span>
                                <span id="detail_nama_lengkap" class="font-extrabold text-[#23150B]">-</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">Nama Panggilan:</span>
                                <span id="detail_nama_panggilan" class="font-extrabold text-[#23150B]">-</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">Pilihan Instrumen:</span>
                                <span id="detail_instrumen" class="font-extrabold text-[#EC6907]">-</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">No. HP / WhatsApp Siswa:</span>
                                <span id="detail_no_hp" class="font-extrabold text-[#23150B] tabular-nums">-</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">Tempat & Tanggal Lahir:</span>
                                <span id="detail_ttl" class="font-bold text-[#23150B]">-</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">Umur:</span>
                                <span id="detail_umur" class="font-bold text-[#23150B]">-</span>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">Nama Asal Sekolah:</span>
                                <span id="detail_sekolah" class="font-bold text-[#23150B]">-</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-[11px] font-extrabold uppercase tracking-wider text-[#8C7B6E] mb-2.5">2. Data Orang Tua / Wali & Domisili</h4>
                        <div class="cb-info-box grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 sm:p-5">
                            <div>
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">Nama Orang Tua / Wali:</span>
                                <span id="detail_orang_tua" class="font-bold text-[#23150B]">-</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">Pekerjaan Orang Tua:</span>
                                <span id="detail_pekerjaan" class="font-bold text-[#23150B]">-</span>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-[11px] font-semibold text-[#7A6B5E] block">Alamat Lengkap:</span>
                                <span id="detail_alamat" class="font-bold text-[#23150B] leading-relaxed">-</span>
                            </div>
                        </div>
                    </div>

                    <form id="formKonfirmasiDetail"
                          method="POST"
                          action=""
                          @submit.prevent="bukaModalKonfirmasiPendaftaran($event.target)">
                        @csrf
                        @method('PUT')

                        <div class="cb-final-box p-4 sm:p-5 space-y-2 mb-4">
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-[#23150B]">
                                Pilih Instrumen Konsentrasi Final (Pasca-Trial) *
                            </label>
                            <select name="id_instrumen_final" id="select_instrumen_final" required
                                    class="cb-final-select w-full px-4 py-2.5 text-sm font-bold cursor-pointer">
                                <option value="">-- Pilih Instrumen Utama --</option>
                            </select>
                            <p id="hint_instrumen_final" class="text-xs font-medium text-[#5C4331] mt-1">
                                Tentukan 1 instrumen utama dari pilihan trial yang akan ditekuni oleh siswa.
                            </p>
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t-2 border-[#E6E0D6] gap-3">
                            <button type="button" onclick="tutupDetailPendaftaran()"
                                    class="px-5 py-2.5 rounded-full bg-[#EFECE6] hover:bg-[#E2DDD4] text-[#23150B] font-extrabold text-xs transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" id="btn_submit_konfirmasi"
                                    class="cb-btn-orange font-extrabold py-2.5 px-6 text-xs sm:text-sm flex items-center gap-2 cursor-pointer">
                                <span>Konfirmasi Pendaftaran</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL KONFIRMASI PENDAFTARAN -->
        <div id="modalKonfirmasiPendaftaran"
             class="cb-backdrop fixed inset-0 z-[70] flex items-center justify-center hidden p-4"
             onclick="if (event.target === this) tutupModalKonfirmasiPendaftaran()">
            <div class="cb-modal-card max-w-md w-full p-6 space-y-5">
                <div class="space-y-1.5">
                    <span class="cb-pill cb-pill-peach text-[10px]">Konfirmasi Tindakan</span>
                    <h3 class="text-lg font-extrabold text-[#23150B]">Konfirmasi Pendaftaran Siswa?</h3>
                    <p class="text-xs font-medium text-[#5C4331] leading-relaxed">
                        Pastikan data dan instrumen konsentrasi final sudah sesuai sebelum diproses.
                    </p>
                </div>

                <div class="cb-info-box p-4 space-y-1.5 text-xs">
                    <div class="flex justify-between gap-2">
                        <span class="text-[#7A6B5E] font-semibold">Pendaftar:</span>
                        <span id="konfirmasi_nama_siswa" class="font-extrabold text-[#23150B]">-</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-[#7A6B5E] font-semibold">Instrumen Final:</span>
                        <span id="konfirmasi_instrumen_nama" class="font-extrabold text-[#EC6907]">-</span>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2">
                    <button type="button"
                            onclick="tutupModalKonfirmasiPendaftaran()"
                            class="px-4 py-2.5 rounded-full bg-[#EFECE6] hover:bg-[#E2DDD4] text-[#23150B] font-extrabold text-xs transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button"
                            onclick="submitKonfirmasiPendaftaran()"
                            class="cb-btn-orange px-5 py-2.5 font-extrabold text-xs cursor-pointer">
                        Ya, Konfirmasi
                    </button>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        const masterInstrumen = @json($instrumens ?? []);
        let formKonfirmasiPending = null;

        function bukaModalKonfirmasiPendaftaran(formEl) {
            const selectInstrumen = document.getElementById('select_instrumen_final');
            if (selectInstrumen && !selectInstrumen.value) {
                selectInstrumen.reportValidity();
                return;
            }

            formKonfirmasiPending = formEl;
            const namaSiswa = document.getElementById('detail_nama_lengkap')?.innerText || '-';
            const namaInstrumen = selectInstrumen?.selectedOptions?.[0]?.textContent?.trim() || '-';

            document.getElementById('konfirmasi_nama_siswa').innerText = namaSiswa;
            document.getElementById('konfirmasi_instrumen_nama').innerText = namaInstrumen;
            document.getElementById('modalKonfirmasiPendaftaran')?.classList.remove('hidden');
        }

        function tutupModalKonfirmasiPendaftaran() {
            document.getElementById('modalKonfirmasiPendaftaran')?.classList.add('hidden');
            formKonfirmasiPending = null;
        }

        function submitKonfirmasiPendaftaran() {
            if (!formKonfirmasiPending) return;
            const form = formKonfirmasiPending;
            formKonfirmasiPending = null;
            document.getElementById('modalKonfirmasiPendaftaran')?.classList.add('hidden');
            form.submit();
        }

        function bukaDetailPendaftaran(data) {
            document.getElementById('detail_id_badge').innerText = 'ID: ' + (data.id_pendaftaran || '-');
            document.getElementById('detail_status_badge').innerText = data.status_pendaftaran || 'Menunggu Konfirmasi';
            document.getElementById('detail_nama_lengkap').innerText = data.nama_lengkap || '-';
            document.getElementById('detail_nama_panggilan').innerText = data.nama_panggilan || '-';
            document.getElementById('detail_no_hp').innerText = data.no_hp_siswa || '-';
            document.getElementById('detail_ttl').innerText = (data.tempat_lahir ? data.tempat_lahir + ', ' : '') + (data.tgl_lahir || '-');
            document.getElementById('detail_umur').innerText = (data.umur ? data.umur + ' Tahun' : '-');
            document.getElementById('detail_sekolah').innerText = data.nama_sekolah || '-';
            document.getElementById('detail_orang_tua').innerText = data.nama_orang_tua || '-';
            document.getElementById('detail_pekerjaan').innerText = data.pekerjaan_orang_tua || '-';
            document.getElementById('detail_alamat').innerText = data.alamat || '-';

            const isDiterima = data.status_pendaftaran === 'Diterima' || data.status_pendaftaran === 'Dikonfirmasi';

            const selectDropdown = document.getElementById('select_instrumen_final');
            const hintInstrumen = document.getElementById('hint_instrumen_final');
            const tombolSubmit = document.getElementById('btn_submit_konfirmasi');

            selectDropdown.innerHTML = '<option value="">-- Pilih Instrumen Utama --</option>';

            let opsiInstrumen = [];

            if (data.instrumen_satu) {
                opsiInstrumen.push(data.instrumen_satu);
            } else if (data.id_instrumen_1) {
                let found = masterInstrumen.find(i => i.id_instrumen == data.id_instrumen_1);
                if (found) opsiInstrumen.push(found);
            }

            if (data.instrumen_dua) {
                opsiInstrumen.push(data.instrumen_dua);
            } else if (data.id_instrumen_2) {
                let found = masterInstrumen.find(i => i.id_instrumen == data.id_instrumen_2);
                if (found) opsiInstrumen.push(found);
            }

            let daftarNamaInstrumen = [];

            opsiInstrumen.forEach((ins) => {
                let option = document.createElement('option');
                option.value = ins.id_instrumen;
                option.textContent = ins.nama_instrumen;

                if (opsiInstrumen.length === 1) {
                    option.selected = true;
                }

                selectDropdown.appendChild(option);
                daftarNamaInstrumen.push(ins.nama_instrumen);
            });

            document.getElementById('detail_instrumen').innerText = daftarNamaInstrumen.join(', ') || 'Belum ada pilihan instrumen';

            if (opsiInstrumen.length === 0) {
                hintInstrumen.innerText = 'Belum ada pilihan instrumen trial tercatat untuk pendaftar ini.';
            } else {
                hintInstrumen.innerText = 'Tentukan 1 instrumen utama dari pilihan trial yang akan ditekuni oleh siswa.';
            }

            if (isDiterima) {
                selectDropdown.disabled = true;
                tombolSubmit.disabled = true;
                tombolSubmit.style.display = 'none';
            } else {
                selectDropdown.disabled = false;
                tombolSubmit.disabled = false;
                tombolSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                tombolSubmit.classList.add('cursor-pointer');
                tombolSubmit.style.display = 'flex';
            }

            document.getElementById('formKonfirmasiDetail').action = '/cso/pendaftaran/' + data.id_pendaftaran + '/konfirmasi';
            document.getElementById('modalDetailPendaftaran').classList.remove('hidden');
        }

        function tutupDetailPendaftaran() {
            document.getElementById('modalDetailPendaftaran').classList.add('hidden');
        }

        // perbarui tanpa reload
        function muatUlangTabelPendaftaran() {
            const modalDetail = document.getElementById('modalDetailPendaftaran');
            const modalKonfirmasi = document.getElementById('modalKonfirmasiPendaftaran');
            if ((modalDetail && !modalDetail.classList.contains('hidden')) || (modalKonfirmasi && !modalKonfirmasi.classList.contains('hidden'))) {
                return;
            }

            fetch(window.location.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const tbodyBaru = doc.getElementById('tbody-pendaftaran');
                const tbodyLama = document.getElementById('tbody-pendaftaran');

                if (tbodyBaru && tbodyLama) {
                    tbodyLama.innerHTML = tbodyBaru.innerHTML;
                    if (window.Alpine) {
                        window.Alpine.initTree(tbodyLama);
                    }
                }
            })
            .catch(err => console.error("Gagal memperbarui tabel pendaftaran:", err));
        }

        document.addEventListener("DOMContentLoaded", function () {
            if ("Notification" in window && Notification.permission !== "granted" && Notification.permission !== "denied") {
                Notification.requestPermission();
            }

            setInterval(muatUlangTabelPendaftaran, 10000);
        });
    </script>
@endpush
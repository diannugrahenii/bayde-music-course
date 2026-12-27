@extends('layouts.app')

@section('title', 'Kelola Data Kelas')
@section('body_class', 'bg-[#F9F7F4]')

@push('styles')
<style>
    .cb-task-table.cb-table-master { min-width: 520px; }
</style>
@endpush

@section('navbar')
    @include('cso.navbar')
@endsection

@section('content')
    <div class="space-y-6 text-[#23150B]">

        <!-- HERO HEADER -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 animate-fade-up">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight">
                        Daftar Ruang Kelas / Studio
                    </h1>
                    <span class="cb-pill cb-pill-lime text-[11px] !px-3.5 !py-1.5 tabular-nums">
                        {{ count($kelas ?? []) }} Ruang
                    </span>
                </div>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Manajemen data kelas dan ruangan kursus musik.
                </p>
            </div>

            <button type="button"
                    onclick="openModal()"
                    class="cb-btn-orange font-extrabold text-xs px-5 py-2.5 inline-flex items-center gap-2 shrink-0 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Kelas Baru</span>
            </button>
        </div>

        <!-- PANEL UTAMA -->
        <div class="cb-orange-panel p-5 sm:p-7 animate-fade-up delay-1">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                        Data Master Ruang Kelas
                    </h2>
                    <p class="text-xs font-medium text-white/85 mt-0.5">
                        Digunakan untuk penjadwalan trial dan kelas reguler siswa.
                    </p>
                </div>
                <span class="cb-pill cb-pill-lime text-xs !px-4 !py-2 tabular-nums">
                    Total: {{ count($kelas ?? []) }}
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table cb-table-master text-left">
                    <thead>
                        <tr>
                            <th class="w-16">No</th>
                            <th>Nama Kelas / Studio</th>
                            <th class="text-center w-44">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelas as $index => $item)
                            <tr>
                                <td class="whitespace-nowrap">
                                    <span class="cb-pill cb-pill-white tabular-nums">{{ $index + 1 }}</span>
                                </td>
                                <td class="font-extrabold text-white text-[13px] break-words">
                                    {{ $item->nama_kelas }}
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <button type="button"
                                                onclick="openModalEdit(@js($item->id_kelas), @js($item->nama_kelas))"
                                                aria-label="Edit {{ $item->nama_kelas }}"
                                                class="cb-btn-lime font-extrabold text-[11px] px-3.5 py-1.5 cursor-pointer">
                                            Edit
                                        </button>

                                        <form action="{{ route('cso.kelas.destroy', $item->id_kelas) }}"
                                              method="POST"
                                              class="m-0"
                                              onsubmit="return confirm('Yakin ingin menghapus data kelas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    aria-label="Hapus {{ $item->nama_kelas }}"
                                                    class="cb-btn-danger font-extrabold text-[11px] px-3.5 py-1.5 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <p class="text-xs font-bold text-[#5C4331]">
                                        Belum ada data kelas di database.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TOAST SUKSES -->
    @if(session('success'))
        <div id="toastSuccess" class="fixed bottom-6 right-6 z-[10000] flex items-center gap-3 bg-[#23150B] text-[#EDF277] border-2 border-[#EDF277]/40 px-5 py-3.5 rounded-2xl shadow-2xl transition-all duration-300 max-w-sm">
            <span class="w-7 h-7 rounded-full bg-[#EDF277] text-[#23150B] flex items-center justify-center font-extrabold shrink-0">✓</span>
            <div class="min-w-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider">Berhasil!</p>
                <p class="text-xs font-semibold text-white mt-0.5">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="closeToast()" class="ml-2 text-white/70 hover:text-white font-extrabold text-base leading-none cursor-pointer">×</button>
        </div>
    @endif

    <!-- TOAST ERROR -->
    @if($errors->any())
        <div id="toastError" class="fixed bottom-6 right-6 z-[10000] flex items-start gap-3 bg-rose-600 text-white px-5 py-3.5 rounded-2xl shadow-2xl transition-all duration-300 max-w-sm">
            <span class="text-base shrink-0 font-extrabold">!</span>
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider">Gagal Menyimpan</p>
                <ul class="text-xs font-medium list-disc pl-4 mt-1 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" onclick="document.getElementById('toastError').remove()" class="ml-2 text-rose-100 hover:text-white font-extrabold text-base leading-none cursor-pointer">×</button>
        </div>
    @endif

    <!-- MODAL TAMBAH KELAS -->
    <div id="modalTambah" onclick="if (event.target === this) closeModal()" class="cb-backdrop hidden items-center justify-center p-4 overflow-y-auto">
        <div class="cb-modal-card p-6 sm:p-7 max-w-md w-full space-y-5 my-auto">
            <div class="flex items-start justify-between gap-4 border-b-2 border-[#E6E0D6] pb-4">
                <div>
                    <span class="cb-pill cb-pill-lime">Data Ruangan</span>
                    <h3 class="text-lg font-extrabold text-[#23150B] mt-1.5">Tambah Kelas / Studio Baru</h3>
                </div>
                <button type="button" onclick="closeModal()" aria-label="Tutup modal" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('cso.kelas.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                        Nama Kelas / Studio <span class="text-[#EC6907]">*</span>
                    </label>
                    <input type="text" name="nama_kelas" required placeholder="Contoh: Studio Piano 1, Kelas Vokal A"
                           class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                </div>
                <div class="flex items-center justify-end gap-2.5 pt-3 border-t-2 border-[#E6E0D6]">
                    <button type="button" onclick="closeModal()" class="cb-btn-stone px-5 py-2.5 font-extrabold cursor-pointer">Batal</button>
                    <button type="submit" class="cb-btn-orange px-6 py-2.5 font-extrabold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT KELAS -->
    <div id="modalEdit" onclick="if (event.target === this) closeModalEdit()" class="cb-backdrop hidden items-center justify-center p-4 overflow-y-auto">
        <div class="cb-modal-card p-6 sm:p-7 max-w-md w-full space-y-5 my-auto">
            <div class="flex items-start justify-between gap-4 border-b-2 border-[#E6E0D6] pb-4">
                <div>
                    <span class="cb-pill cb-pill-peach">Perbarui Data</span>
                    <h3 class="text-lg font-extrabold text-[#23150B] mt-1.5">Edit Nama Kelas</h3>
                </div>
                <button type="button" onclick="closeModalEdit()" aria-label="Tutup modal" class="w-9 h-9 rounded-full bg-[#EFECE6] hover:bg-[#EC6907] hover:text-white text-[#23150B] flex items-center justify-center transition shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="formEditKelas" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                        Nama Kelas <span class="text-[#EC6907]">*</span>
                    </label>
                    <input type="text" name="nama_kelas" id="editNamaKelas" required placeholder="Contoh: Studio Piano 1"
                           class="cb-input w-full px-4 py-2.5 text-sm font-semibold">
                </div>
                <div class="flex items-center justify-end gap-2.5 pt-3 border-t-2 border-[#E6E0D6]">
                    <button type="button" onclick="closeModalEdit()" class="cb-btn-stone px-5 py-2.5 font-extrabold cursor-pointer">Batal</button>
                    <button type="submit" class="cb-btn-orange px-6 py-2.5 font-extrabold cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openModal() {
            const el = document.getElementById('modalTambah');
            el.classList.remove('hidden');
            el.classList.add('flex');
        }
        function closeModal() {
            const el = document.getElementById('modalTambah');
            el.classList.remove('flex');
            el.classList.add('hidden');
        }

        function openModalEdit(id, nama) {
            const form = document.getElementById('formEditKelas');
            form.action = "{{ url('cso/kelas') }}/" + id;
            document.getElementById('editNamaKelas').value = nama;

            const el = document.getElementById('modalEdit');
            el.classList.remove('hidden');
            el.classList.add('flex');
        }
        function closeModalEdit() {
            const el = document.getElementById('modalEdit');
            el.classList.remove('flex');
            el.classList.add('hidden');
        }
    </script>

    @if(session('success'))
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toastSuccess');
                if (toast) {
                    toast.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => toast.remove(), 300);
                }
            }, 4000);

            function closeToast() {
                const toast = document.getElementById('toastSuccess');
                if (toast) toast.remove();
            }
        </script>
    @endif
@endpush
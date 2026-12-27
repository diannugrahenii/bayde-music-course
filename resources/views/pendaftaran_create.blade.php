<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran & Trial Siswa Baru - Bayde Music Course</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/coolvetica" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://npmcdn.com/flatpickr/dist/themes/airbnb.css">
    <style>
        .font-montserrat {
            font-family: 'Montserrat', sans-serif;
        }
        .font-coolvetica {
            font-family: 'Coolvetica', 'Montserrat', sans-serif;
        }
        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange,
        .flatpickr-day.selected:focus,
        .flatpickr-day.selected:hover {
            background: #EC6907 !important;
            border-color: #EC6907 !important;
        }
    </style>
</head>
<body class="bg-[#F9F7F4] min-h-screen py-6 sm:py-12 px-3 sm:px-6 lg:px-8 font-montserrat text-[#23150B] antialiased">
    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-3xl shadow-xl border border-[#E6E0D6] overflow-hidden">
            <div class="relative bg-gradient-to-r from-orange-500 to-amber-500 text-white p-6 sm:p-8 overflow-hidden flex flex-col items-center text-center shadow-md flex-shrink-0"
                style="background: linear-gradient(to right, #f97316, #f59e0b);">

                <div class="absolute -right-6 -bottom-6 text-orange-500/10 font-bold select-none text-9xl pointer-events-none">
                    🎶
                </div>

                <div class="relative z-10 flex flex-col sm:flex-row items-center sm:items-center justify-between gap-4 text-center sm:text-left w-full">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-[10px] font-extrabold uppercase tracking-wider mb-2 border border-white/25">
                            Trial Class & Siswa Reguler
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-wider font-coolvetica drop-shadow-xs">
                            Formulir Pendaftaran Siswa
                        </h1>
                        <p class="text-xs sm:text-sm mt-1 max-w-lg leading-relaxed">
                            Lengkapi data diri anda di bawah ini untuk memulai belajar musik<br>privat bersama kami.
                        </p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-3 flex-shrink-0">
                        <img src="{{ asset('images/logo-hitam.png') }}"
                            alt="Logo Bayde Music Course"
                            class="h-9 sm:h-11 w-auto object-contain"
                            onerror="this.style.display='none'">
                    </div>
                </div>
            </div>

            <div class="p-5 sm:p-8 md:p-10 space-y-7">
                @if(session('success'))
                    <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs sm:text-sm shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-base flex-shrink-0">
                                ✓
                            </div>
                            <div class="space-y-0.5">
                                <h4 class="font-extrabold text-emerald-900 text-sm">Pendaftaran Berhasil Dikirim!</h4>
                                <p class="text-emerald-700 leading-relaxed font-medium">
                                    {{ session('success') }}
                                </p>
                            </div>
                        </div>

                        @if(session('pendaftaran_akun'))
                            <button type="button"
                                    onclick="openModalAkunPendaftaran()"
                                    class="shrink-0 bg-[#23150B] hover:bg-[#EC6907] text-[#EDF277] hover:text-white font-extrabold text-xs px-4 py-2.5 rounded-xl transition cursor-pointer">
                                Lihat Info Akun
                            </button>
                        @endif
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 sm:p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm shadow-xs flex items-start gap-3.5">
                        <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center font-bold text-base flex-shrink-0 shadow-xs">
                            ✕
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-extrabold text-rose-900 text-sm">Mohon Lengkapi Kolom Wajib Berikut:</h4>
                            <ul class="list-disc list-inside space-y-0.5 text-rose-700 font-medium">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('pendaftaran.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <!-- data diri siswa -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-slate-50/70 border border-orange-200/90 space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-xl bg-[#EC6907] text-white text-xs font-black flex items-center justify-center shadow-xs">
                                    1
                                </span>
                                <div>
                                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">
                                        Data Diri Siswa
                                    </h2>
                                    <p class="text-[11px] text-slate-500">Lengkapi biodata dasar calon siswa untuk kebutuhan administrasi.</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider hidden sm:inline-block">Langkah 1 dari 3</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Nama Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </span>
                                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Contoh: Budi Santoso"
                                           class="w-full bg-white border border-slate-300 rounded-xl pl-10 pr-3.5 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition shadow-2xs">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Nama Panggilan <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </span>
                                    <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan') }}" required placeholder="Contoh: Budi"
                                           class="w-full bg-white border border-slate-300 rounded-xl pl-10 pr-3.5 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition shadow-2xs">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 sm:gap-5">
                            <div class="sm:col-span-5">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Tempat Lahir <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </span>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required placeholder="Contoh: Magelang"
                                           class="w-full bg-white border border-slate-300 rounded-xl pl-10 pr-3.5 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition shadow-2xs">
                                </div>
                            </div>
                            <div class="sm:col-span-4">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Tanggal Lahir <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </span>
                                    <input type="text" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}" placeholder="Pilih tanggal..." required
                                           class="w-full bg-white border border-slate-300 rounded-xl pl-10 pr-3.5 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition shadow-2xs">
                                </div>
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Umur (Tahun) <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" inputmode="numeric" pattern="[0-9]*" name="umur" value="{{ old('umur') }}" required placeholder="12"
                                           class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition shadow-2xs">
                                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-xs text-slate-400 font-semibold">
                                        Thn
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama Sekolah <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah') }}" required placeholder="Contoh: SMP N 1 Magelang"
                                class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-2 focus:ring-[#EC6907]/15 transition">
                        </div>
                    </div>

                    <!-- data orang tua -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-slate-50/70 border border-orange-200/90 space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-xl bg-[#EC6907] text-white text-xs font-black flex items-center justify-center shadow-xs">
                                    2
                                </span>
                                <div>
                                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">
                                        Kontak & Data Orang Tua / Wali
                                    </h2>
                                    <p class="text-[11px] text-slate-500">Nomor HP ini juga akan digunakan sebagai akun login Portal Siswa.</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider hidden sm:inline-block">Langkah 2 dari 3</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Nama Orang Tua / Wali <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </span>
                                    <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua') }}" required placeholder="Contoh: Bapak Joko Susilo / Ibu Ratna"
                                           class="w-full bg-white border border-slate-300 rounded-xl pl-10 pr-3.5 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition shadow-2xs">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    No. HP / WhatsApp Aktif <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">
                                        WA
                                    </span>
                                    <input type="tel" name="no_hp_siswa" value="{{ old('no_hp_siswa') }}" required placeholder="Contoh: 081234567890"
                                           class="w-full bg-white border border-slate-300 rounded-xl pl-11 pr-3.5 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition shadow-2xs">
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">Digunakan untuk login Portal Siswa & koordinasi jadwal via WhatsApp.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pekerjaan Orang Tua</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </span>
                                    <input type="text" name="pekerjaan_orang_tua" value="{{ old('pekerjaan_orang_tua') }}" placeholder="Contoh: Wiraswasta / Pegawai Swasta"
                                           class="w-full bg-white border border-slate-300 rounded-xl pl-10 pr-3.5 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition shadow-2xs">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Alamat Tempat Tinggal <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute top-3 left-0 pl-3.5 flex items-start pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    </span>
                                    <textarea name="alamat" rows="1" required placeholder="Jl. Contoh No. 12, Magelang / Sleman"
                                              class="w-full bg-white border border-slate-300 rounded-xl pl-10 pr-3.5 py-2.5 sm:py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition shadow-2xs resize-none">{{ old('alamat') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- instrumen -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-slate-50/70 border border-orange-200/90 space-y-5">
                        <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-xl bg-[#EC6907] text-white text-xs font-black flex items-center justify-center shadow-xs">
                                    3
                                </span>
                                <div>
                                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">
                                        Pilihan Instrumen
                                    </h2>
                                    <p class="text-[11px] text-slate-500">Tentukan minat instrumen musik yang ingin anda coba.</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider hidden sm:inline-block">Langkah 3 dari 3</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-2xs space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-bold text-slate-800">
                                        Pilihan Instrumen 1 <span class="text-rose-500">*</span>
                                    </label>
                                    <span class="text-[10px] font-bold text-[#EC6907] bg-orange-50 px-2 py-0.5 rounded-md border border-orange-100">Utama</span>
                                </div>
                                <select name="id_instrumen_1" required
                                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition">
                                    <option value="">-- Pilih Instrumen Pertama --</option>
                                    @foreach($instrumens ?? [] as $instrumenItem)
                                        <option value="{{ $instrumenItem->id_instrumen }}" {{ (old('id_instrumen_1') ?? request('instrumen')) == $instrumenItem->id_instrumen ? 'selected' : '' }}>
                                            {{ $instrumenItem->nama_instrumen }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-[11px] text-slate-400">Instrumen utama yang menjadi minat utama Anda.</p>
                            </div>

                            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-2xs space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-bold text-slate-800">
                                        Pilihan Instrumen 2
                                    </label>
                                    <span class="text-[10px] text-slate-400 font-medium bg-slate-100 px-2 py-0.5 rounded-md">Opsional</span>
                                </div>
                                <select name="id_instrumen_2"
                                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:border-[#EC6907] focus:ring-4 focus:ring-[#EC6907]/10 transition">
                                    <option value="">-- Tidak Memilih (Hanya 1 Instrumen) --</option>
                                    @foreach($instrumens ?? [] as $instrumenItem)
                                        <option value="{{ $instrumenItem->id_instrumen }}" {{ old('id_instrumen_2') == $instrumenItem->id_instrumen ? 'selected' : '' }}>
                                            {{ $instrumenItem->nama_instrumen }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-[11px] text-slate-400">Pilih jika ingin mencoba instrumen lain saat sesi trial.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 p-3 rounded-xl bg-white/70 border border-orange-200/60 text-slate-600 text-[11px]">
                            <span class="text-base flex-shrink-0">💡</span>
                            <p class="leading-relaxed">
                                Kelas Trial akan dilaksanakan selama <strong>30 menit</strong>, untuk 1 instrumen. Jika memilih <strong>2 instrumen</strong>, sesi trial akan dialokasikan selama <strong>total 60 menit</strong> (masing-masing 30 menit) dengan pengajar spesialis dari Bayde Music Course.
                            </p>
                        </div>
                    </div>

                    <div class="relative overflow-hidden p-4 sm:p-5 rounded-2xl bg-gradient-to-br from-orange-50/90 via-amber-50/70 to-white border border-orange-200/80 shadow-xs flex items-start gap-3.5 transition-all duration-300 hover:border-[#EC6907]/40 hover:shadow-sm">
                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">
                                    Konfirmasi Jadwal oleh Admin CSO
                                </h3>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-100/90 text-[#EC6907] border border-orange-200/70">
                                    WhatsApp & Portal
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Setelah Anda menekan tombol pendaftaran, informasi nomor dan password akun Portal Siswa akan muncul di pop-up dan Tim CSO kami akan menghubungi nomor WhatsApp Anda untuk mencocokkan jadwal sesi trial.
                            </p>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 border-t border-slate-100">
                        <button type="submit"
                                class="w-full sm:w-auto px-8 py-3.5 bg-[#EC6907] hover:bg-orange-600 text-white font-extrabold rounded-xl transition-all transform hover:-translate-y-0.5 active:translate-y-0 shadow-lg shadow-[#EC6907]/25 text-xs sm:text-sm flex items-center justify-center gap-2 cursor-pointer">
                            <span>Kirim Formulir Pendaftaran</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-6 text-center text-xs text-slate-400 space-y-1">
            <p>© {{ date('Y') }} Bayde Music Course • All rights reserved</p>
            <p class="text-[11px] text-slate-400">Butuh bantuan pendaftaran? Hubungi CSO via WhatsApp di 0851-5163-0080</p>
        </div>

    </div>

    @if(session('success') && session('pendaftaran_akun'))
        <div id="modalAkunPendaftaran"
             onclick="if (event.target === this) closeModalAkunPendaftaran()"
             class="fixed inset-0 z-50 flex items-center justify-center bg-[#23150B]/65 backdrop-blur-xs p-4 overflow-y-auto">
            <div class="bg-[#F9F7F4] border-2 border-[#23150B] rounded-3xl shadow-2xl max-w-md w-full p-6 sm:p-7 space-y-5 my-auto">
                <div class="flex items-start justify-between gap-3 border-b border-[#E6E0D6] pb-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#EC6907] text-white flex items-center justify-center font-black text-base shrink-0">
                            ✓
                        </div>
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#EDF277] text-[#23150B] text-[10px] font-extrabold uppercase tracking-wider">
                                Akun Portal Siswa Siap
                            </span>
                            <h3 class="text-base sm:text-lg font-black text-[#23150B] mt-1">
                                Pendaftaran Berhasil!
                            </h3>
                        </div>
                    </div>
                    <button type="button"
                            onclick="closeModalAkunPendaftaran()"
                            aria-label="Tutup pop-up akun"
                            class="w-8 h-8 rounded-xl bg-white border border-[#E6E0D6] text-[#5C4331] hover:text-[#23150B] font-black text-sm cursor-pointer shrink-0">
                        ×
                    </button>
                </div>

                <p class="text-xs text-[#5C4331] leading-relaxed">
                    {{ session('success') }}
                </p>

                <div class="bg-white rounded-2xl border border-[#E6E0D6] p-4 space-y-3 text-xs sm:text-sm">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#7A6B5E]">
                        Informasi Akun ({{ session('nama_siswa') ?? 'Siswa Baru' }})
                    </p>

                    <div class="flex items-center justify-between gap-2 py-2 border-b border-[#F1ECE4]">
                        <span class="text-[#5C4331] font-semibold">Nomor Telepon</span>
                        <div class="flex items-center gap-2">
                            <span id="akunNoHp" class="font-black text-[#23150B] select-all tabular-nums">{{ session('no_hp_login') }}</span>
                            <button type="button"
                                    onclick="salinTeksAkun('akunNoHp', this)"
                                    class="px-2.5 py-1 rounded-lg bg-[#F9F7F4] hover:bg-[#FDE8D7] border border-[#E6E0D6] text-[10px] font-extrabold text-[#23150B] cursor-pointer">
                                Salin
                            </button>
                        </div>
                    </div>

                    @if(session('generated_password'))
                        <div class="flex items-center justify-between gap-2 pt-1">
                            <span class="text-[#5C4331] font-semibold">Password</span>
                            <div class="flex items-center gap-2">
                                <span id="akunPassword" class="font-mono font-black text-sm sm:text-base tracking-widest bg-[#FDE8D7] text-[#9A3412] px-3 py-1 rounded-xl border border-[#EC6907]/30 select-all">
                                    {{ session('generated_password') }}
                                </span>
                                <button type="button"
                                        onclick="salinTeksAkun('akunPassword', this)"
                                        class="px-2.5 py-1 rounded-lg bg-[#F9F7F4] hover:bg-[#FDE8D7] border border-[#E6E0D6] text-[10px] font-extrabold text-[#23150B] cursor-pointer">
                                    Salin
                                </button>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-[#7A6B5E] italic pt-1">
                            Nomor telepon ini sudah memiliki akun sebelumnya. Silakan gunakan password akun Anda yang sudah ada.
                        </p>
                    @endif
                </div>

                <p class="text-[11px] text-[#9A3412] font-semibold leading-relaxed">
                    * Catat atau screenshot nomor dan password di atas sebelum menutup pop-up ini.
                </p>

                <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-2">
                    <button type="button"
                            onclick="closeModalAkunPendaftaran()"
                            class="px-4 py-2.5 rounded-xl bg-white border border-[#E6E0D6] text-[#23150B] font-extrabold text-xs hover:bg-[#EFECE6] transition cursor-pointer">
                        Tutup
                    </button>
                    <a href="{{ route('siswa.login') }}"
                       class="px-5 py-2.5 rounded-xl bg-[#ec6907] hover:bg-brightness-20 text-[#EDF277] hover:text-white font-extrabold text-xs text-center transition">
                        Login Portal Siswa
                    </a>
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        flatpickr("#tgl_lahir", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "j F Y",
            allowInput: true,
            maxDate: "today",
            locale: "id",
            onChange: function(selectedDates) {
                if (selectedDates.length > 0) {
                    const birthDate = selectedDates[0];
                    const today = new Date();
                    let age = today.getFullYear() - birthDate.getFullYear();
                    const m = today.getMonth() - birthDate.getMonth();
                    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                        age--;
                    }
                    const umurInput = document.querySelector('input[name="umur"]');
                    if (umurInput && age >= 0) {
                        umurInput.value = age;
                    }
                }
            }
        });

        function openModalAkunPendaftaran() {
            document.getElementById('modalAkunPendaftaran')?.classList.remove('hidden');
        }

        function closeModalAkunPendaftaran() {
            document.getElementById('modalAkunPendaftaran')?.classList.add('hidden');
        }

        function salinTeksAkun(elementId, btn) {
            const text = document.getElementById(elementId)?.textContent?.trim();
            if (!text || !navigator.clipboard) return;
            navigator.clipboard.writeText(text).then(() => {
                const labelAwal = btn.textContent;
                btn.textContent = 'Tersalin';
                setTimeout(() => { btn.textContent = labelAwal; }, 1500);
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeModalAkunPendaftaran();
            }
        });
    </script>
</body>
</html>
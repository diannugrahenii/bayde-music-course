<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bayde Music Course - Les Musik Privat Magelang & Jogja</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/coolvetica" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        .font-montserrat { font-family: 'Montserrat', sans-serif; }
        .font-coolvetica {
            font-family: 'Coolvetica', 'Montserrat', sans-serif;
            letter-spacing: 0.045em;
        }
        [x-cloak] { display: none !important; }

        /* Transisi & Animasi Halus */
        .smooth-card {
            transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s ease;
        }
        .smooth-btn {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 0.25s ease,
                        box-shadow 0.28s ease;
        }
        .reveal-up {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-up.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Animasi Gerak Maskot di CSS */
        @keyframes mascot-wave {
            0%, 100% {
                transform: rotate(-3deg) translateY(0px);
            }
            50% {
                transform: rotate(4deg) translateY(-6px);
            }
        }
        .animate-mascot-wave {
            transform-origin: bottom center;
            animation: mascot-wave 2.4s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased font-montserrat selection:bg-[#EC6907] selection:text-white"
      x-data="{ mobileMenu: false, detailAbout: false }">

    @include('siswa.navbar')

    <!-- HERO SLIDER -->
    <div class="relative min-h-screen h-[100dvh] w-full overflow-hidden flex flex-col justify-center bg-slate-950"
        x-data="{
         activeSlide: 0,
         touchstartX: 0,
         slides: [
            {
                badge: 'Les Musik Privat • Magelang',
                image: '{{ asset('images/image1.jpeg') }}',
                title: 'Kembangkan Bakat Musikmu Bersama Bayde Music Course',
                description: 'Nikmati pengalaman belajar musik yang menyenangkan dengan kurikulum terstruktur, pengajar profesional, dan fasilitas studio rekaman modern.'
            },
            {
                badge: 'Studio Lengkap & Nyaman',
                image: '{{ asset('images/image2.jpg') }}',
                title: 'Studio Rekaman & Latihan Profesional',
                description: 'Dilengkapi dengan alat musik berkualitas tinggi dan suasana studio yang nyaman untuk mengasah kemampuan performa Anda.'
            },
            {
                badge: 'Panggung Ekspresi Siswa',
                image: '{{ asset('images/image3.png') }}',
                title: 'Konser & Pementasan Musik Rutin',
                description: 'Wujudkan rasa percaya diri tampil di atas panggung melalui program resital dan event musik eksklusif bagi para siswa.'
            }
        ],
        init() {
            setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
            }, 5500);
        }
    }"
    @touchstart.passive="touchstartX = $event.touches[0].clientX"
    @touchend="
        if ($event.changedTouches[0].clientX < touchstartX - 50) {
            activeSlide = (activeSlide + 1) % slides.length;
        } else if ($event.changedTouches[0].clientX > touchstartX + 50) {
            activeSlide = (activeSlide - 1 + slides.length) % slides.length;
        }
    ">

        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="activeSlide === index"
                 x-transition:enter="transition-all ease-out duration-1000"
                 x-transition:enter-start="opacity-0 scale-105"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition-all ease-in duration-1000"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-100"
                 class="absolute inset-0 bg-cover bg-center will-change-transform"
                 :style="'background-image: url(' + slide.image + ');'">

                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/55 to-slate-950/35"></div>
            </div>
        </template>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white pt-16 sm:pt-20 grid items-center">
            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="activeSlide === index"
                     x-transition:enter="transition-all ease-out duration-700 delay-200"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition-all ease-in duration-300"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="col-start-1 row-start-1">

                    <span class="inline-block px-4 py-1.5 mb-4 rounded-full text-[11px] font-bold uppercase tracking-widest bg-white/15 backdrop-blur-md border border-white/25 text-orange-200"
                          x-text="slide.badge">
                    </span>

                    <h1 class="text-2xl sm:text-4xl md:text-5xl lg:text-[58px] font-bold tracking-[0.05em] font-coolvetica max-w-4xl mx-auto leading-[1.16] drop-shadow-lg"
                        x-text="slide.title">
                    </h1>

                    <p class="mt-4 sm:mt-6 text-slate-200/95 text-xs sm:text-base md:text-lg max-w-2xl mx-auto drop-shadow font-montserrat leading-relaxed"
                       x-text="slide.description">
                    </p>
                </div>
            </template>
        </div>

        <div class="absolute bottom-6 sm:bottom-8 left-0 right-0 z-20 flex justify-center space-x-2.5">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="activeSlide = index"
                        :class="{ 'w-9 bg-[#EC6907]': activeSlide === index, 'w-2.5 bg-white/45 hover:bg-white/80': activeSlide !== index }"
                        class="h-2 rounded-full transition-all duration-500 ease-out cursor-pointer"
                        :aria-label="'Slide ' + (index + 1)">
                </button>
            </template>
        </div>
    </div>

    <!-- PILIHAN KELAS MUSIK -->
    <section id="kelas" class="py-16 sm:py-24 bg-white relative overflow-hidden"
             x-data="{
                 shown: false,
                 modalInstrumen: false,
                 selectedInstrumen: {
                     id: '',
                     nama: '',
                     gambar: '',
                     deskripsi: '',
                     daftarUrl: ''
                 }
             }"
             x-intersect.once="shown = true">
        <div class="pointer-events-none absolute -top-32 right-0 w-96 h-96 rounded-full bg-orange-100/50 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="reveal-up" :class="shown && 'is-visible'">
                <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#EC6907] bg-orange-50 border border-orange-200/80 px-4 py-1.5 rounded-full">
                    Instrumen & Program
                </span>
                <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold tracking-[0.05em] font-coolvetica mt-3.5 mb-3 text-[#EC6907]">
                    Pilihan Kelas Musik
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-500 max-w-2xl mx-auto mb-10 sm:mb-14 leading-relaxed">
                    Pilih instrumen favoritmu dan mulai sesi belajar privat bersama pengajar berpengalaman.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-6 text-slate-800 reveal-up"
                 style="transition-delay: 120ms;"
                 :class="shown && 'is-visible'">
                @forelse($instrumens as $item)
                    @php
                        $idIns = $item->id_instrumen ?? $item->id;
                        $namaIns = $item->nama_instrumen;
                        $gambarIns = asset('images/' . Str::slug($namaIns) . '.png');
                        $deskripsiIns = $item->deskripsi ?? 'Program belajar privat ' . $namaIns . ' untuk pemula hingga tingkat mahir dengan kurikulum terarah, latihan teknik dasar, pembacaan partitur/notasi, serta pendampingan lagu pilihan siswa.';
                        $urlDaftarIns = route('pendaftaran.create', ['instrumen' => $idIns]);
                    @endphp

                    <div @click="selectedInstrumen = {
                             id: '{{ $idIns }}',
                             nama: '{{ addslashes($namaIns) }}',
                             gambar: '{{ $gambarIns }}',
                             deskripsi: '{{ addslashes($deskripsiIns) }}',
                             daftarUrl: '{{ $urlDaftarIns }}'
                         }; modalInstrumen = true"
                         class="smooth-card group cursor-pointer bg-white p-4 sm:p-6 rounded-3xl shadow-xs hover:shadow-xl hover:shadow-orange-500/10 border border-slate-200/80 hover:border-[#EC6907]/60 flex flex-col items-center text-center hover:-translate-y-1.5">

                        <div class="h-24 sm:h-32 w-full rounded-2xl bg-gradient-to-b from-orange-50/60 to-slate-50/40 group-hover:from-orange-100/60 group-hover:to-amber-50/40 flex items-center justify-center mb-3 sm:mb-4 p-3 transition-colors duration-300">
                            <img src="{{ $gambarIns }}"
                                 alt="{{ $namaIns }}"
                                 class="max-h-20 sm:max-h-24 max-w-[110px] sm:max-w-[135px] w-auto object-contain group-hover:scale-110 transition-transform duration-500 ease-out"
                                 onerror="this.src='{{ asset('images/piano.png') }}'">
                        </div>

                        <h3 class="text-xs sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] transition-colors mb-1.5 sm:mb-2">
                            {{ $namaIns }}
                        </h3>

                        <p class="text-[10px] sm:text-xs text-slate-600 line-clamp-3 leading-relaxed flex-1">
                            {{ $deskripsiIns }}
                        </p>

                        <div class="mt-3.5 sm:mt-4 w-full flex flex-col sm:flex-row items-center justify-between gap-2 pt-3 border-t border-slate-100">
                            <span class="text-[10px] sm:text-[11px] font-bold text-[#EC6907] inline-flex items-center gap-1 hover:brightness-105 group-hover:gap-1.5 transition-all">
                                <span>Detail</span>
                            </span>
                            <a href="{{ $urlDaftarIns }}"
                               @click.stop
                               class="smooth-btn w-full sm:w-auto bg-[#EC6907] hover:brightness-105 text-white py-1.5 px-3.5 rounded-xl text-[10px] sm:text-[11px] font-bold shadow-xs hover:shadow-md">
                                Daftar
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-slate-400 text-sm">
                        Belum ada data instrumen musik yang tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Modal Detail Instrumen -->
        <div x-show="modalInstrumen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @keydown.escape.window="modalInstrumen = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4 overflow-y-auto"
             x-cloak>

            <div @click.away="modalInstrumen = false"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="bg-white rounded-3xl shadow-2xl border border-slate-100 max-w-xl w-full overflow-hidden relative my-8">

                <div class="relative bg-gradient-to-br from-orange-50 via-amber-50/80 to-white px-6 pt-8 pb-6 border-b border-orange-100 text-center">
                    <button type="button"
                            @click="modalInstrumen = false"
                            class="smooth-btn absolute top-4 right-4 w-9 h-9 rounded-full bg-white/90 hover:bg-slate-100 border border-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center font-bold shadow-2xs cursor-pointer"
                            aria-label="Tutup">
                        ✕
                    </button>

                    <span class="inline-block px-3.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-orange-100 text-[#EC6907] mb-3">
                        Detail Program
                    </span>

                    <div class="h-32 sm:h-36 flex items-center justify-center my-2">
                        <img :src="selectedInstrumen.gambar"
                             :alt="selectedInstrumen.nama"
                             onerror="this.src='{{ asset('images/piano.png') }}'"
                             class="max-h-full max-w-[180px] w-auto object-contain drop-shadow-md">
                    </div>

                    <h3 class="text-2xl sm:text-3xl font-bold font-coolvetica tracking-[0.045em] text-slate-900 mt-2"
                        x-text="'Kelas ' + selectedInstrumen.nama">
                    </h3>
                </div>

                <div class="p-6 sm:p-8 space-y-5 text-left">
                    <div>
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-1.5">
                            Deskripsi & Fokus Pembelajaran
                        </h4>
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed"
                           x-text="selectedInstrumen.deskripsi">
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200/80 text-xs">
                        <div>
                            <span class="text-slate-400 block text-[11px]">Sistem Belajar</span>
                            <span class="font-bold text-slate-800">Privat (1 Siswa 1 Pengajar)</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Jumlah Pertemuan</span>
                            <span class="font-bold text-slate-800">4x Pertemuan / Bulan</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Durasi Sesi</span>
                            <span class="font-bold text-slate-800">60 Menit / Pertemuan</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Tingkatan</span>
                            <span class="font-bold text-slate-800">Pemula – Mahir</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center gap-3 pt-2">
                        <a :href="selectedInstrumen.daftarUrl"
                           class="smooth-btn w-full flex-1 text-center bg-[#EC6907] hover:brightness-105 text-white font-bold text-xs sm:text-sm py-3.5 px-6 rounded-2xl shadow-md shadow-[#EC6907]/25">
                            Daftar Kelas <span x-text="selectedInstrumen.nama"></span> Sekarang 
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TENTANG KAMI -->
    <section id="tentang" class="bg-gradient-to-br from-[#EC6907] via-[#f07619] to-amber-500 text-white relative overflow-hidden"
             x-data="{ shown: false }"
             x-intersect.once="shown = true">
        <div class="w-full overflow-hidden leading-none -mt-px relative z-10">
            <svg class="relative block w-full h-10 sm:h-16 md:h-20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#FAFAFA"></path>
            </svg>
        </div>

        <div class="pointer-events-none absolute top-1/3 -right-24 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 reveal-up" :class="shown && 'is-visible'">
            <div class="flex flex-col sm:flex-row items-center justify-center gap-8 sm:gap-14">

                <div class="relative shrink-0 group">
                    <div class="absolute -top-3.5 -left-3.5 w-full h-full bg-white/25 rounded-3xl transition-transform duration-500 group-hover:translate-x-1 group-hover:translate-y-1"></div>
                    <img src="{{ asset('images/bayde.png') }}"
                         alt="Gedung Bayde Music Course"
                         onerror="this.src='{{ asset('images/image1.jpeg') }}'"
                         class="relative w-56 h-56 sm:w-64 sm:h-64 object-cover rounded-3xl shadow-2xl border-2 border-white/50 bg-slate-100">
                </div>

                <div class="text-center sm:text-left max-w-lg">
                    <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest bg-white/15 backdrop-blur-xs border border-white/25 text-white px-4 py-1.5 rounded-full">
                        Profil Lembaga
                    </span>

                    <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold tracking-[0.05em] font-coolvetica mt-3.5 mb-4 text-white leading-tight">
                        Tentang Bayde Music Course
                    </h2>

                    <p class="text-xs sm:text-sm md:text-base text-orange-50/95 leading-relaxed">
                        Lembaga kursus musik privat di Magelang yang berdedikasi mengembangkan potensi musik setiap siswa dengan metode personal, asyik, dan terstruktur.
                    </p>

                    <a href="{{ route('tentang') }}"
                       class="smooth-btn mt-6 inline-flex items-center gap-2 bg-white hover:brightness-105 text-[#EC6907] font-extrabold text-xs sm:text-sm px-7 py-3.5 rounded-2xl shadow-lg hover:-translate-y-0.5 active:scale-95">
                        <span>Baca Selengkapnya</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="w-full overflow-hidden leading-none -mb-px relative z-10">
            <svg class="relative block w-full h-10 sm:h-16 md:h-20 rotate-180" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#FAFAFA"></path>
            </svg>
        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section id="kenapa" class="py-16 sm:py-24 bg-white relative"
             x-data="{ shown: false }"
             x-intersect.once="shown = true">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="reveal-up" :class="shown && 'is-visible'">
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest text-[#EC6907] bg-orange-50 border border-orange-200/80 px-4 py-1.5 rounded-full">
                    Keunggulan Kami
                </span>
                <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold tracking-[0.05em] font-coolvetica mt-3.5 mb-3 text-[#EC6907]">
                    Mengapa Memilih Bayde?
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-500 max-w-xl mx-auto mb-10 sm:mb-14 leading-relaxed">
                    Pendekatan belajar musik yang terstruktur, nyaman, dan mendukung perkembangan setiap siswa
                </p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-5 text-slate-800 reveal-up"
                 style="transition-delay: 120ms;"
                 :class="shown && 'is-visible'">
                <div class="smooth-card group bg-white p-4 sm:p-6 rounded-3xl border border-slate-200/80 hover:border-[#EC6907]/50 shadow-xs hover:shadow-xl hover:shadow-orange-500/10 flex flex-col items-center text-center hover:-translate-y-1.5">
                    <div class="w-16 h-16 sm:w-22 sm:h-22 rounded-2xl bg-orange-50/70 group-hover:bg-orange-100/80 flex items-center justify-center mb-3 sm:mb-4 p-2.5 transition-colors duration-300">
                        <svg class="w-11 h-11 sm:w-13 sm:h-13 text-slate-900 group-hover:scale-110 transition-transform duration-500 ease-out" viewBox="0 0 64 64" fill="currentColor">
                            <circle cx="20" cy="18" r="6"/>
                            <path d="M10 46c0-6.5 4.5-11 10-11s10 4.5 10 11v4H10v-4z"/>
                            <circle cx="44" cy="20" r="5.5"/>
                            <path d="M34 46c0-6 4.2-10 10-10s10 4 10 10v4H34v-4z"/>
                            <path d="M35 10v11.2a3.5 3.5 0 1 1-2-3.16V12.5l6-1.5v7.2a3.5 3.5 0 1 1-2-3.16V10l-2 .5z" fill="#EC6907"/>
                        </svg>
                    </div>
                    <h3 class="text-xs sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] leading-snug mb-1.5 sm:mb-2 transition-colors">
                        Privat One-on-One
                    </h3>
                    <p class="text-[10px] sm:text-xs text-slate-600 leading-relaxed">
                        Sistem 1 siswa 1 pengajar agar materi dan tempo belajar fokus menyesuaikan kemampuanmu.
                    </p>
                </div>

                <div class="smooth-card group bg-white p-4 sm:p-6 rounded-3xl border border-slate-200/80 hover:border-[#EC6907]/50 shadow-xs hover:shadow-xl hover:shadow-orange-500/10 flex flex-col items-center text-center hover:-translate-y-1.5">
                    <div class="w-16 h-16 sm:w-22 sm:h-22 rounded-2xl bg-orange-50/70 group-hover:bg-orange-100/80 flex items-center justify-center mb-3 sm:mb-4 p-2.5 transition-colors duration-300">
                        <img src="{{ asset('images/pengajar.png') }}" alt="Pengajar Berpengalaman" class="max-h-full w-auto object-contain group-hover:scale-110 transition-transform duration-500 ease-out">
                    </div>
                    <h3 class="text-xs sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] leading-snug mb-1.5 sm:mb-2 transition-colors">
                        Pengajar Berpengalaman
                    </h3>
                    <p class="text-[10px] sm:text-xs text-slate-600 leading-relaxed">
                        Bimbingan langsung dari instruktur musik yang kompeten dan ramah anak.
                    </p>
                </div>

                <div class="smooth-card group bg-white p-4 sm:p-6 rounded-3xl border border-slate-200/80 hover:border-[#EC6907]/50 shadow-xs hover:shadow-xl hover:shadow-orange-500/10 flex flex-col items-center text-center hover:-translate-y-1.5">
                    <div class="w-16 h-16 sm:w-22 sm:h-22 rounded-2xl bg-orange-50/70 group-hover:bg-orange-100/80 flex items-center justify-center mb-3 sm:mb-4 p-2.5 transition-colors duration-300">
                        <img src="{{ asset('images/fasilitas.png') }}" alt="Fasilitas Studio" class="max-h-full w-auto object-contain group-hover:scale-110 transition-transform duration-500 ease-out">
                    </div>
                    <h3 class="text-xs sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] leading-snug mb-1.5 sm:mb-2 transition-colors">
                        Fasilitas Studio
                    </h3>
                    <p class="text-[10px] sm:text-xs text-slate-600 leading-relaxed">
                        Ruang latihan privat ber-AC dengan peralatan musik berkualitas.
                    </p>
                </div>

                <div class="smooth-card group bg-white p-4 sm:p-6 rounded-3xl border border-slate-200/80 hover:border-[#EC6907]/50 shadow-xs hover:shadow-xl hover:shadow-orange-500/10 flex flex-col items-center text-center hover:-translate-y-1.5">
                    <div class="w-16 h-16 sm:w-22 sm:h-22 rounded-2xl bg-orange-50/70 group-hover:bg-orange-100/80 flex items-center justify-center mb-3 sm:mb-4 p-2.5 transition-colors duration-300">
                        <img src="{{ asset('images/konser.png') }}" alt="Konser" class="max-h-full w-auto object-contain group-hover:scale-110 transition-transform duration-500 ease-out">
                    </div>
                    <h3 class="text-xs sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] leading-snug mb-1.5 sm:mb-2 transition-colors">
                        Konser
                    </h3>
                    <p class="text-[10px] sm:text-xs text-slate-600 leading-relaxed">
                        Panggung musik bagi siswa untuk melatih mental, mengasah bakat, dan tampil percaya diri.
                    </p>
                </div>

                <div class="smooth-card group bg-white p-4 sm:p-6 rounded-3xl border border-slate-200/80 hover:border-[#EC6907]/50 shadow-xs hover:shadow-xl hover:shadow-orange-500/10 flex flex-col items-center text-center hover:-translate-y-1.5 col-span-2 lg:col-span-1">
                    <div class="w-16 h-16 sm:w-22 sm:h-22 rounded-2xl bg-orange-50/70 group-hover:bg-orange-100/80 flex items-center justify-center mb-3 sm:mb-4 p-2.5 transition-colors duration-300">
                        <img src="{{ asset('images/project.png') }}" alt="Project Video" class="max-h-full w-auto object-contain group-hover:scale-110 transition-transform duration-500 ease-out">
                    </div>
                    <h3 class="text-xs sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] leading-snug mb-1.5 sm:mb-2 transition-colors">
                        Project Video
                    </h3>
                    <p class="text-[10px] sm:text-xs text-slate-600 leading-relaxed">
                        Fasilitas rekaman audio video untuk mengisi portofolio musik dan tayang di YouTube resmi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- GALERI KARYA -->
    <section id="galeri" class="bg-gradient-to-br from-[#EC6907] via-[#f07619] to-amber-500 text-white relative overflow-hidden"
             x-data="{
                 shown: false,
                 modalVideo: false,
                 activeVideoEmbed: '',
                 activeVideoTitle: '',
                 bukaVideo(embedUrl, judul) {
                     this.activeVideoEmbed = embedUrl + '?autoplay=1';
                     this.activeVideoTitle = judul;
                     this.modalVideo = true;
                 },
                 tutupVideo() {
                     this.modalVideo = false;
                     this.activeVideoEmbed = '';
                 }
             }"
             x-intersect.once="shown = true">

        <div class="pointer-events-none absolute top-1/4 -left-24 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 relative z-10">
            <div class="text-center reveal-up" :class="shown && 'is-visible'">
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest bg-white/15 backdrop-blur-xs border border-white/25 text-white px-4 py-1.5 rounded-full">
                    Portofolio Siswa
                </span>
                <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold tracking-[0.05em] font-coolvetica mt-3.5 mb-2 text-white">
                    Galeri Karya
                </h2>
                <p class="text-xs sm:text-sm text-orange-50/95 max-w-xl mx-auto leading-relaxed">
                    Hasil rekaman audio dan video siswa yang diolah langsung oleh Team Project Bayde Music Course.
                </p>
            </div>

            <div class="flex justify-end mt-5 mb-4 reveal-up" style="transition-delay: 80ms;" :class="shown && 'is-visible'">
                <a href="https://www.youtube.com/@baydemusiccourse" target="_blank" rel="noopener noreferrer"
                   class="text-xs sm:text-sm font-bold text-white hover:text-orange-100 transition-colors inline-flex items-center gap-1.5 group">
                    <span>Buka Channel YouTube</span>
                </a>
            </div>

            <div class="flex md:grid md:grid-cols-3 gap-4 sm:gap-6 overflow-x-auto pb-4 snap-x snap-mandatory reveal-up"
                 style="transition-delay: 140ms;"
                 :class="shown && 'is-visible'">
                @forelse($projectVideos ?? [] as $video)
                    @php
                        $judulVideo    = $video->judul_lagu ?? 'Project Video Siswa';
                        $namaSiswa     = $video->nama_siswa ?? '';
                        $rawLink       = $video->link_video ?? '';

                        $youtubeId = '';
                        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $rawLink, $matches)) {
                            $youtubeId = $matches[1];
                        }

                        $thumbnailUrl  = $youtubeId
                            ? "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg"
                            : asset('images/image1.jpeg');

                        $embedUrl      = $youtubeId ? "https://www.youtube.com/embed/{$youtubeId}" : '';
                        $tanggalUpload = !empty($video->updated_at ?? $video->created_at)
                            ? \Carbon\Carbon::parse($video->updated_at ?? $video->created_at)->format('d M Y')
                            : '';
                    @endphp

                    @if($embedUrl)
                        <div @click="bukaVideo('{{ $embedUrl }}', '{{ addslashes($judulVideo) }}')"
                             class="smooth-card cursor-pointer min-w-[260px] sm:min-w-[300px] md:min-w-0 snap-start bg-white text-slate-800 rounded-3xl border border-white/50 hover:border-white shadow-lg hover:shadow-2xl hover:-translate-y-1 overflow-hidden group flex flex-col">
                            <div class="relative aspect-video bg-slate-900 overflow-hidden">
                                <img src="{{ $thumbnailUrl }}"
                                     alt="{{ $judulVideo }}"
                                     onerror="this.src='{{ asset('images/image1.jpeg') }}'"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">

                                <div class="absolute inset-0 bg-black/25 group-hover:bg-black/40 flex items-center justify-center transition-colors duration-300">
                                    <div class="w-12 h-12 rounded-full bg-[#EC6907] text-white flex items-center justify-center shadow-lg shadow-black/30 group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 flex-1 flex flex-col justify-between gap-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#EC6907] line-clamp-2 transition-colors">
                                        {{ $judulVideo }}
                                    </p>
                                    <span class="text-slate-400 font-bold text-sm leading-none shrink-0">⋮</span>
                                </div>

                                @if($namaSiswa || $tanggalUpload)
                                    <div class="flex items-center justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-100">
                                        <span class="font-semibold truncate">by {{ $namaSiswa }}</span>
                                        <span class="shrink-0">{{ $tanggalUpload }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <a href="{{ $rawLink ?: 'https://www.youtube.com/@baydemusiccourse' }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="smooth-card min-w-[260px] sm:min-w-[300px] md:min-w-0 snap-start bg-white text-slate-800 rounded-3xl border border-white/50 hover:border-white shadow-lg hover:shadow-2xl hover:-translate-y-1 overflow-hidden group flex flex-col">
                            <div class="relative aspect-video bg-slate-900 overflow-hidden">
                                <img src="{{ $thumbnailUrl }}"
                                     alt="{{ $judulVideo }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            </div>
                            <div class="p-4 flex items-start justify-between gap-2">
                                <p class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#EC6907] line-clamp-2 transition-colors">
                                    {{ $judulVideo }}
                                </p>
                                <span class="text-slate-400 font-bold text-sm leading-none">⋮</span>
                            </div>
                        </a>
                    @endif
                @empty
                    <div class="col-span-full w-full py-12 px-4 text-center bg-white/15 backdrop-blur-xs rounded-3xl border border-dashed border-white/40">
                        <p class="text-xs sm:text-sm text-orange-50 italic">
                            Belum ada karya project video terbaru yang dipublikasikan.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

        <div x-show="modalVideo"
             @keydown.escape.window="tutupVideo()"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 backdrop-blur-sm p-4"
             x-cloak>
            <div @click.away="tutupVideo()"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-slate-900 rounded-3xl shadow-2xl border border-slate-700 max-w-3xl w-full overflow-hidden">
                <div class="flex items-center justify-between px-5 py-3.5 bg-slate-900 text-white border-b border-slate-800">
                    <h3 class="text-xs sm:text-sm font-bold truncate pr-4" x-text="activeVideoTitle"></h3>
                    <button type="button" @click="tutupVideo()" class="text-slate-400 hover:text-white font-bold text-lg px-2 cursor-pointer transition-colors">
                        ✕
                    </button>
                </div>
                <div class="aspect-video w-full bg-black">
                    <iframe :src="activeVideoEmbed"
                            class="w-full h-full border-0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- RATING GOOGLE MAPS -->
    <section id="rating" class="py-16 sm:py-24 bg-white relative overflow-hidden"
             x-data="{ shown: false }"
             x-intersect.once="shown = true">
        @php
            $ratingValue   = (float) config('bayde_reviews.rating', 4.8);
            $ratingCount   = (int) config('bayde_reviews.review_count', 26);
            $googleMapsUrl = config('bayde_reviews.maps_url', 'https://maps.google.com/?q=Bayde+Music+Course,+Jl.+DR.+Wahidin+No.3,+Potrobangsan,+Magelang+Utara,+Kota+Magelang');
            $highlightTags = config('bayde_reviews.highlights', [
                'Pengajar Sabar & Ramah',
                'Ramah Anak',
                'Studio Luas & Nyaman',
                'Area Tunggu & Jajanan',
            ]);
        @endphp

        <div class="pointer-events-none absolute -top-24 -left-24 w-80 h-80 rounded-full bg-orange-100/50 blur-3xl"></div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-10 sm:mb-12 reveal-up" :class="shown && 'is-visible'">
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest text-[#EC6907] bg-orange-50 border border-orange-200/80 px-4 py-1.5 rounded-full">
                    Reputasi & Kepercayaan
                </span>
                <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold tracking-[0.05em] font-coolvetica mt-3.5 mb-3 text-[#EC6907]">
                    Rating Google Maps
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-500 max-w-2xl mx-auto leading-relaxed">
                    Penilaian langsung dari siswa dan orang tua yang belajar di studio kami.
                </p>
            </div>

            <div class="smooth-card reveal-up bg-gradient-to-br from-[#EC6907] via-[#f07619] to-amber-500 rounded-3xl p-1 shadow-xl shadow-orange-500/15"
                 style="transition-delay: 120ms;"
                 :class="shown && 'is-visible'">
                <div class="bg-white rounded-[22px] p-6 sm:p-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <!-- Kolom Skor Utama -->
                    <div class="md:col-span-5 flex flex-col items-center text-center md:border-r md:border-slate-100 md:pr-8">
                        <div class="inline-flex items-center gap-2 bg-slate-50 border border-slate-200/80 px-3.5 py-1.5 rounded-full mb-4">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
                                <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
                                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                            </svg>
                            <span class="text-[11px] font-bold text-slate-700">Google Maps</span>
                        </div>

                        <div class="flex items-end justify-center gap-1 leading-none">
                            <span class="text-5xl sm:text-6xl font-extrabold text-slate-900 tracking-tight">
                                {{ number_format($ratingValue, 1, ',', '.') }}
                            </span>
                            <span class="text-lg sm:text-xl font-bold text-slate-400 pb-1.5">/ 5,0</span>
                        </div>

                        <div class="flex items-center justify-center gap-1 my-3.5" aria-label="Rating {{ number_format($ratingValue, 1) }} dari 5 bintang">
                            @for($i = 1; $i <= 5; $i++)
                                @php
                                    $fillPercent = max(0, min(100, ($ratingValue - ($i - 1)) * 100));
                                @endphp
                                <div class="relative w-6 h-6 shrink-0">
                                    <svg class="w-6 h-6 text-slate-200" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    <div class="absolute inset-y-0 left-0 overflow-hidden" style="width: {{ $fillPercent }}%;">
                                        <svg class="w-6 h-6 max-w-none shrink-0 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            @endfor
                        </div>

                        <p class="text-xs sm:text-sm text-slate-600 font-medium">
                            Berdasarkan <span class="font-extrabold text-slate-900">{{ $ratingCount }} ulasan</span> di Google Maps
                        </p>
                    </div>

                    <!-- Kolom Ringkasan & Aksi -->
                    <div class="md:col-span-7 space-y-5 text-center md:text-left">
                        <div>
                            <h3 class="text-lg sm:text-2xl font-bold font-coolvetica tracking-[0.04em] text-slate-900 mb-2">
                                Dipercaya Siswa & Orang Tua di Kota Magelang
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Para pengulas menyoroti kesabaran dan keramahan pengajar maupun staf, suasana studio yang luas dan teduh, serta area menunggu yang nyaman bagi orang tua saat anak mengikuti les.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                            @foreach($highlightTags as $tag)
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#EC6907] bg-orange-50 border border-orange-200/70 px-3 py-1.5 rounded-full">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>

                        <div class="flex flex-col sm:flex-row items-center justify-center md:justify-start gap-3 pt-1">
                            <a href="{{ $googleMapsUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="smooth-btn w-full sm:w-auto inline-flex items-center justify-center gap-2 hover:brightness-105 text-[#ec6907] font-bold text-xs sm:text-sm px-6 py-3">
                                <span>Lihat di Google Maps</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONI GOOGLE MAPS -->
    <section id="testimoni" class="bg-gradient-to-br from-[#EC6907] via-[#e66405] to-amber-600 text-white relative overflow-hidden"
             x-data="{ shown: false }"
             x-intersect.once="shown = true">
        @php
            $testimonis    = config('bayde_reviews.reviews', []);
            $googleMapsUrl = config('bayde_reviews.maps_url', 'https://maps.google.com/?q=Bayde+Music+Course,+Jl.+DR.+Wahidin+No.3,+Potrobangsan,+Magelang+Utara,+Kota+Magelang');
        @endphp


        <div class="pointer-events-none absolute bottom-12 right-0 w-96 h-96 rounded-full bg-white/15 blur-3xl"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 relative z-10">
            <div class="text-center mb-10 sm:mb-14 reveal-up" :class="shown && 'is-visible'">
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest bg-white/15 backdrop-blur-xs border border-white/25 text-white px-4 py-1.5 rounded-full">
                    Ulasan Google Maps
                </span>
                <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold tracking-[0.05em] font-coolvetica mt-3.5 mb-3 text-white">
                    Apa Kata Mereka?
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-orange-50/95 max-w-xl mx-auto leading-relaxed">
                    Cerita dan pengalaman nyata siswa serta orang tua yang dibagikan di Google Maps Bayde Music Course.
                </p>
            </div>

            <div class="flex md:flex-wrap md:justify-center gap-4 sm:gap-6 overflow-x-auto md:overflow-visible pb-4 md:pb-0 snap-x snap-mandatory reveal-up"
                 style="transition-delay: 120ms;"
                 :class="shown && 'is-visible'">
                @forelse($testimonis as $item)
                    @php
                        $namaPengulas = $item['nama'] ?? 'Pengulas Google Maps';
                        $skorUlasan   = (int) ($item['rating'] ?? 5);
                        $waktuUlasan  = $item['waktu'] ?? '';
                        $teksUlasan   = $item['ulasan'] ?? '';
                        $pakaiIkon    = $namaPengulas === 'Pengulas Google Maps';
                        $inisial      = mb_strtoupper(mb_substr($namaPengulas, 0, 1));
                    @endphp

                    <article class="smooth-card min-w-[270px] sm:min-w-[320px] md:min-w-0 md:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-1rem)] snap-start bg-white text-slate-800 rounded-3xl p-6 border border-white/50 hover:border-white shadow-lg hover:shadow-2xl hover:-translate-y-1 flex flex-col justify-between gap-5">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-0.5" aria-label="{{ $skorUlasan }} dari 5 bintang">
                                    @for($b = 1; $b <= 5; $b++)
                                        <svg class="w-4 h-4 {{ $b <= $skorUlasan ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    @endfor
                                </div>

                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-slate-500 bg-slate-50 border border-slate-200/80 px-2.5 py-1 rounded-full shrink-0">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
                                        <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
                                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                                    </svg>
                                    Google
                                </span>
                            </div>

                            <p class="text-xs sm:text-sm text-slate-900 leading-relaxed">
                                “{{ $teksUlasan }}”
                            </p>
                        </div>

                        <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-100 to-amber-100 text-[#EC6907] flex items-center justify-center font-extrabold text-sm shrink-0">
                                @if($pakaiIkon)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                @else
                                    {{ $inisial }}
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs sm:text-sm font-bold text-slate-900 truncate">
                                    {{ $namaPengulas }}
                                </p>
                                @if($waktuUlasan)
                                    <p class="text-[11px] text-slate-500">
                                        {{ $waktuUlasan }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="w-full py-12 px-4 text-center bg-white/15 backdrop-blur-xs rounded-3xl border border-dashed border-white/40">
                        <p class="text-xs sm:text-sm text-orange-50 italic">
                            Belum ada testimoni Google Maps yang ditampilkan saat ini.
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-10 reveal-up" style="transition-delay: 180ms;" :class="shown && 'is-visible'">
                <a href="{{ $googleMapsUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="smooth-btn inline-flex items-center text-white font-extrabold text-xs sm:text-sm px-6 py-3.5 active:scale-95">
                    <span>Lihat Semua Ulasan di Google Maps</span>
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="py-16 sm:py-24 bg-white relative overflow-hidden"
             x-data="{ shown: false, openFaq: 1 }"
             x-intersect.once="shown = true">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-14 reveal-up" :class="shown && 'is-visible'">
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest text-[#EC6907] bg-orange-50 border border-orange-200/80 px-4 py-1.5 rounded-full">
                    Bantuan & Informasi
                </span>
                <h2 class="text-2xl sm:text-4xl md:text-5xl font-bold tracking-[0.05em] font-coolvetica mt-3.5 mb-3 text-[#EC6907]">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-500 max-w-xl mx-auto leading-relaxed">
                    Temukan jawaban seputar sistem belajar privat, fasilitas studio, hingga pendaftaran kelas trial
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center reveal-up"
                 style="transition-delay: 120ms;"
                 :class="shown && 'is-visible'">

                <!-- Kolom Kiri: Daftar FAQ -->
                <div class="lg:col-span-7 space-y-3.5">
                    @php
                        $faqs = [
                            1 => [
                                'q' => 'Apakah ada batasan usia untuk mendaftar kursus di Bayde Music Course?',
                                'a' => 'Tidak ada batasan usia. Program kami terbuka mulai dari anak-anak (usia 5 tahun ke atas), remaja, hingga dewasa dan pemula yang baru ingin mengenal alat musik.'
                            ],
                            2 => [
                                'q' => 'Bagaimana sistem jadwal latihan/kursus di sini?',
                                'a' => 'Sistem kursus dilaksanakan secara privat (1 siswa 1 pengajar) dengan paket 4 kali pertemuan per bulan, berdurasi 60 menit setiap sesi. Jadwal rutin disesuaikan dengan ketersediaan siswa dan pengajar.'
                            ],
                            3 => [
                                'q' => 'Apakah disediakan alat musik saat latihan di studio?',
                                'a' => 'Ya, seluruh ruang studio sudah dilengkapi alat musik standar (piano/keyboard, drum set, gitar, amplifier, dan peralatan vokal) sehingga siswa bisa langsung berlatih dengan nyaman.'
                            ],
                            4 => [
                                'q' => 'Bagaimana cara mendaftar dan mencoba Kelas Trial Gratis?',
                                'a' => 'Klik tombol <strong>Daftar Trial</strong> di bagian atas halaman atau pilih instrumen pada menu <strong>Pilihan Kelas Musik</strong>, isi formulir pendaftaran singkat, dan tim CSO kami akan segera menghubungi Anda via WhatsApp untuk menjadwalkan sesi trial.'
                            ],
                            5 => [
                                'q' => 'Apa itu program Project Video YouTube Siswa?',
                                'a' => 'Project Video adalah program rekaman audio dan video profesional bagi siswa yang telah menguasai lagu pilihan bersama pengajarnya, sebagai portofolio musik dan dokumentasi karya di kanal resmi Bayde Music Course.'
                            ],
                        ];
                    @endphp

                    @foreach($faqs as $idx => $faq)
                        <div class="smooth-card bg-white rounded-2xl border overflow-hidden"
                             :class="openFaq === {{ $idx }} ? 'border-[#EC6907] shadow-md shadow-orange-500/5' : 'border-slate-200/80 hover:border-orange-200 shadow-2xs'">
                            <button type="button" @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                                    class="w-full px-5 sm:px-6 py-4 flex items-center justify-between text-left gap-4 cursor-pointer">
                                <span class="text-xs sm:text-sm font-bold transition-colors duration-200"
                                      :class="openFaq === {{ $idx }} ? 'text-[#EC6907]' : 'text-slate-800'">
                                    {{ $faq['q'] }}
                                </span>
                                <span class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-all duration-300"
                                      :class="openFaq === {{ $idx }} ? 'bg-[#EC6907] text-white rotate-180' : 'bg-slate-100 text-slate-600'">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </span>
                            </button>
                            <div class="grid transition-all duration-300 ease-out"
                                 :class="openFaq === {{ $idx }} ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'">
                                <div class="overflow-hidden">
                                    <div class="px-5 sm:px-6 pb-5 pt-2 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                                        {!! $faq['a'] !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Kolom Kanan: Maskot -->
                <div class="lg:col-span-5 flex flex-col items-center justify-center relative pt-4 lg:pt-0">
                    <div class="relative flex flex-col items-center">
                        <img src="{{ asset('images/maskot.png') }}"
                             alt="Maskot Bayde Music Course"
                             class="w-64 sm:w-72 lg:w-80 h-auto object-contain drop-shadow-md animate-mascot-wave hover:scale-105 transition-transform duration-500 ease-out relative z-10">

                        <div class="w-56 sm:w-64 h-6 bg-orange-100/80 rounded-[100%] -mt-4 blur-[1px]"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-gradient-to-br from-[#EC6907] via-[#e66405] to-amber-600 text-white relative overflow-hidden">
        <div class="w-full overflow-hidden leading-none -mt-px relative z-10">
            <svg class="relative block w-full h-10 sm:h-14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#FAFAFA"></path>
            </svg>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-8 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-6">

                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-2xl shadow-sm p-3 w-fit">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                            <img src="{{ asset('images/logo-hitam.png') }}"
                                 alt="Bayde Music Course"
                                 onerror="this.src='{{ asset('images/logo.png') }}'"
                                 class="h-10 w-auto">
                        </a>
                    </div>

                    <p class="text-orange-50/95 leading-relaxed text-xs">
                        Lembaga kursus musik privat terpercaya di Magelang untuk semua usia. Belajar musik lebih terarah bersama pengajar berpengalaman dan fasilitas studio lengkap.
                    </p>

                    <div class="flex items-center gap-2.5 pt-1">
                        <a href="https://instagram.com/bayde_music_course" target="_blank" rel="noopener noreferrer"
                           class="smooth-btn w-9 h-9 rounded-full bg-white/15 hover:bg-white hover:text-[#EC6907] hover:-translate-y-0.5 flex items-center justify-center"
                           aria-label="Instagram Bayde Music Course">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="https://www.youtube.com/@baydemusiccourse" target="_blank" rel="noopener noreferrer"
                           class="smooth-btn w-9 h-9 rounded-full bg-white/15 hover:bg-white hover:text-[#EC6907] hover:-translate-y-0.5 flex items-center justify-center"
                           aria-label="YouTube Bayde Music Course">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        <a href="https://wa.me/6285151630080" target="_blank" rel="noopener noreferrer"
                           class="smooth-btn w-9 h-9 rounded-full bg-white/15 hover:bg-white hover:text-[#EC6907] hover:-translate-y-0.5 flex items-center justify-center"
                           aria-label="WhatsApp Bayde Music Course">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-3">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-white">
                        Menu & Portal
                    </h3>
                    <ul class="space-y-2 text-orange-50 font-medium">
                        <li><a href="#tentang" class="hover:text-white hover:translate-x-0.5 inline-block transition">Tentang Kami</a></li>
                        <li><a href="#kenapa" class="hover:text-white hover:translate-x-0.5 inline-block transition">Keunggulan</a></li>
                        <li><a href="#kelas" class="hover:text-white hover:translate-x-0.5 inline-block transition">Pilihan Program</a></li>
                        <li><a href="#galeri" class="hover:text-white hover:translate-x-0.5 inline-block transition">Galeri Karya</a></li>
                        <li><a href="#rating" class="hover:text-white hover:translate-x-0.5 inline-block transition">Rating</a></li>
                        <li><a href="#testimoni" class="hover:text-white hover:translate-x-0.5 inline-block transition">Testimoni</a></li>
                        <li><a href="#faq" class="hover:text-white hover:translate-x-0.5 inline-block transition">FAQ</a></li>
                        <li class="pt-1 border-t border-white/20">
                            <a href="{{ route('pendaftaran.create') }}" class="font-bold text-white hover:underline">Daftar Trial Gratis</a>
                        </li>
                        <li>
                            <a href="{{ route('siswa.login') }}" class="hover:text-white hover:underline transition">Portal Siswa</a>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-3 space-y-3">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-white">
                        Kontak & Studio
                    </h3>

                    <div class="space-y-3 text-orange-50 leading-relaxed">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 shrink-0 mt-0.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p>
                                Jl. DR. Wahidin No.3, Potrobangsan, Kec. Magelang Utara, Kota Magelang, Jawa Tengah
                            </p>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <a href="https://wa.me/6285151630080" target="_blank" rel="noopener noreferrer" class="hover:text-white underline">
                                0851-5163-0080
                            </a>
                        </div>

                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 shrink-0 mt-0.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-bold text-white">Jam Operasional:</p>
                                <p>Senin – Sabtu: 11.00 – 21.00 WIB</p>
                                <p class="text-[11px] text-orange-100">Hari Minggu: Tutup</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3 space-y-2.5">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-white">
                        Lokasi Kami
                    </h3>
                    <div class="w-full h-44 bg-slate-100 rounded-2xl overflow-hidden shadow-lg border-2 border-white/30">
                        <iframe
                            src="https://www.google.com/maps?q=Jl.+DR.+Wahidin+No.3,+Potrobangsan,+Magelang+Utara,+Kota+Magelang&output=embed"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi Bayde Music Course">
                        </iframe>
                    </div>
                    <a href="https://maps.google.com/?q=Jl.+DR.+Wahidin+No.3,+Potrobangsan,+Magelang+Utara,+Kota+Magelang"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1 text-[11px] font-bold text-white hover:underline">
                        <span>Buka di Google Maps</span>
                    </a>
                </div>

            </div>

            <div class="mt-10 pt-5 border-t border-white/20 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-orange-100">
                <p>© {{ date('Y') }} Bayde Music Course. All rights reserved.</p>
                <p>Privat Music Course • Kota Magelang</p>
            </div>
        </div>
    </footer>
</body>
</html>
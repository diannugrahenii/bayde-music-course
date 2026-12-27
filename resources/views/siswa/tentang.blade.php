<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami & Dokumentasi Kegiatan - Bayde Music Course</title>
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
    </style>
</head>
<body class="bg-[#FAFAFA] text-slate-800 antialiased font-montserrat selection:bg-[#EC6907] selection:text-white"
      x-data="{
          mobileMenu: false,
          kategoriAktif: 'semua',
          modalFoto: false,
          fotoAktif: { gambar: '', judul: '', kategori: '', deskripsi: '' },
          bukaFoto(gambar, judul, kategori, deskripsi) {
              this.fotoAktif = { gambar, judul, kategori, deskripsi };
              this.modalFoto = true;
          },
          modalReel: false,
          reelAktif: { gambar: '', fallback: '', judul: '', kategori: '', deskripsi: '', url: '' },
          bukaReel(gambar, fallback, judul, kategori, deskripsi, url) {
              this.reelAktif = { gambar, fallback, judul, kategori, deskripsi, url };
              this.modalReel = true;
          }
      }">

    @include('siswa.navbar')

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#EC6907] via-[#f07619] to-amber-500 text-white pt-28 sm:pt-36">
        <!-- Dekorasi Cahaya Latar -->
        <div class="pointer-events-none absolute -top-24 -left-24 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-10 -right-20 w-96 h-96 rounded-full bg-amber-200/20 blur-3xl"></div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 pb-12 sm:pb-16">
            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-white/95 bg-white/15 backdrop-blur-sm border border-white/25 px-4 py-1.5 rounded-full mb-4">
                Magelang, Jawa Tengah
            </span>
            <h1 class="text-3xl sm:text-5xl lg:text-[54px] leading-tight font-bold font-coolvetica tracking-[0.05em] drop-shadow-sm">
                Tentang Bayde Music Course
            </h1>
            <p class="mt-4 text-xs sm:text-base text-orange-50/95 max-w-2xl mx-auto leading-relaxed">
                Mengenal lebih dekat perjalanan, metode belajar privat, serta berbagai dokumentasi kegiatan siswa di Bayde Music Course Magelang.
            </p>
        </div>
    </section>

    <!-- Profil Lembaga -->
    <section class="py-16 sm:py-24 bg-[#FAFAFA]"
             x-data="{ shown: false }"
             x-intersect.once="shown = true">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 reveal-up" :class="shown && 'is-visible'">
            <div class="flex flex-col md:flex-row items-center gap-10 md:gap-14">
                <div class="relative shrink-0 group">
                    <div class="absolute -top-3.5 -left-3.5 w-full h-full bg-gradient-to-br from-[#EC6907] to-amber-400 rounded-3xl transition-transform duration-300 group-hover:translate-x-1 group-hover:translate-y-1"></div>
                    <img src="{{ asset('images/bayde.png') }}"
                         alt="Bayde Music Course Magelang"
                         onerror="this.onerror=null; this.src='{{ asset('images/image1.jpeg') }}'"
                         class="relative w-64 h-64 sm:w-72 sm:h-72 object-cover rounded-3xl shadow-xl bg-slate-100 border-2 border-white">
                </div>

                <div class="space-y-4 text-center md:text-left">
                    <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest text-[#EC6907] bg-orange-50 border border-orange-200/80 px-4 py-1.5 rounded-full">
                        Profil & Deskripsi Lembaga
                    </span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl leading-snug font-bold font-coolvetica tracking-[0.045em] text-slate-900">
                        Tempat Tumbuhnya Bakat & Kreativitas Musik
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        <strong class="text-slate-800">Bayde Music Course</strong> merupakan lembaga kursus musik privat yang berlokasi di Kota Magelang, Jawa Tengah. Kami hadir sebagai ruang belajar yang hangat, terarah, dan menyenangkan bagi siapa saja yang ingin mendalami dunia musik, mulai dari tingkat pemula hingga mahir.
                    </p>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Dengan sistem pembelajaran <strong class="text-slate-800">Privat One-on-One (1 siswa 1 pengajar)</strong>, setiap materi disesuaikan dengan karakter, usia, dan target musikal masing-masing siswa. Tidak hanya berlatih teknik di dalam studio, siswa juga diajak mempraktikkan kemampuannya secara nyata melalui produksi rekaman video hingga tampil di atas panggung konser.
                    </p>

                    <div class="grid grid-cols-3 gap-3 sm:gap-4 pt-3">
                        <div class="smooth-card bg-white border border-orange-200/70 rounded-2xl p-3.5 text-center shadow-sm hover:shadow-md">
                            <p class="font-coolvetica tracking-[0.05em] text-lg sm:text-2xl text-[#EC6907]">1-on-1</p>
                            <p class="text-[11px] font-semibold text-slate-600 mt-0.5">Kelas Privat</p>
                        </div>
                        <div class="smooth-card bg-white border border-orange-200/70 rounded-2xl p-3.5 text-center shadow-sm hover:shadow-md">
                            <p class="font-coolvetica tracking-[0.05em] text-lg sm:text-2xl text-[#EC6907]">60 Menit</p>
                            <p class="text-[11px] font-semibold text-slate-600 mt-0.5">Durasi / Sesi</p>
                        </div>
                        <div class="smooth-card bg-white border border-orange-200/70 rounded-2xl p-3.5 text-center shadow-sm hover:shadow-md">
                            <p class="font-coolvetica tracking-[0.05em] text-lg sm:text-2xl text-[#EC6907]">Semua Usia</p>
                            <p class="text-[11px] font-semibold text-slate-600 mt-0.5">Anak – Dewasa</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Galeri Dokumentasi Foto -->
    <section class="py-12 sm:py-20 bg-[#FAFAFA]"
             x-data="{ shown: false }"
             x-intersect.once="shown = true">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-9 sm:mb-11 reveal-up" :class="shown && 'is-visible'">
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest text-[#EC6907] bg-orange-50 border border-orange-200/80 px-4 py-1.5 rounded-full">
                    Galeri Aktivitas
                </span>
                <h2 class="text-2xl sm:text-4xl leading-snug font-bold font-coolvetica tracking-[0.045em] text-[#EC6907] mt-3.5">
                    Dokumentasi Kegiatan Siswa
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2.5 leading-relaxed">
                    Berbagai momen keseharian siswa selama berlatih di studio, proses rekaman karya, hingga tampil di panggung pertunjukan.
                </p>
            </div>

            <!-- Filter Kategori -->
            <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-2.5 mb-9 sm:mb-11 reveal-up"
                 style="transition-delay: 80ms;"
                 :class="shown && 'is-visible'">
                <button type="button"
                        @click="kategoriAktif = 'semua'"
                        :class="kategoriAktif === 'semua' ? 'bg-[#EC6907] text-white shadow-md shadow-[#EC6907]/25 border-transparent' : 'bg-white text-slate-600 hover:text-[#EC6907] hover:bg-orange-50/70 border-slate-200/90'"
                        class="px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer">
                    Semua Kegiatan
                </button>
                <button type="button"
                        @click="kategoriAktif = 'belajar'"
                        :class="kategoriAktif === 'belajar' ? 'bg-[#EC6907] text-white shadow-md shadow-[#EC6907]/25 border-transparent' : 'bg-white text-slate-600 hover:text-[#EC6907] hover:bg-orange-50/70 border-slate-200/90'"
                        class="px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer">
                    Kegiatan Belajar
                </button>
                <button type="button"
                        @click="kategoriAktif = 'project'"
                        :class="kategoriAktif === 'project' ? 'bg-[#EC6907] text-white shadow-md shadow-[#EC6907]/25 border-transparent' : 'bg-white text-slate-600 hover:text-[#EC6907] hover:bg-orange-50/70 border-slate-200/90'"
                        class="px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer">
                    Pembuatan Project
                </button>
                <button type="button"
                        @click="kategoriAktif = 'konser'"
                        :class="kategoriAktif === 'konser' ? 'bg-[#EC6907] text-white shadow-md shadow-[#EC6907]/25 border-transparent' : 'bg-white text-slate-600 hover:text-[#EC6907] hover:bg-orange-50/70 border-slate-200/90'"
                        class="px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer">
                    Konser & Pementasan
                </button>
            </div>

            <!-- Grid Card Foto -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7 reveal-up"
                 style="transition-delay: 140ms;"
                 :class="shown && 'is-visible'">

                <div x-show="kategoriAktif === 'semua' || kategoriAktif === 'belajar'"
                     @click="bukaFoto('{{ asset('images/image1.jpeg') }}', 'Sesi Latihan Privat di Studio', 'Kegiatan Belajar', 'Pendampingan intensif 1-on-1 antara pengajar dan siswa dalam melatih teknik dasar instrumen serta pembacaan lagu.')"
                     class="smooth-card group cursor-pointer bg-white rounded-3xl overflow-hidden border border-slate-200/80 hover:border-[#EC6907]/50 shadow-sm hover:shadow-xl hover:-translate-y-1 flex flex-col">
                    <div class="relative aspect-[4/3] bg-slate-900 overflow-hidden">
                        <img src="{{ asset('images/image1.jpeg') }}"
                             alt="Kegiatan Belajar Privat"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition"></div>
                        <span class="absolute top-3.5 left-3.5 bg-[#EC6907] text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">
                            Kegiatan Belajar
                        </span>
                    </div>
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] transition">
                                Sesi Latihan Privat di Studio
                            </h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Bimbingan personal 1-on-1 menyesuaikan tempo belajar dan materi lagu pilihan siswa di ruang studio ber-AC.
                            </p>
                        </div>
                        <span class="text-[11px] font-bold text-[#EC6907] inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Lihat Foto</span><span>→</span>
                        </span>
                    </div>
                </div>

                <div x-show="kategoriAktif === 'semua' || kategoriAktif === 'project'"
                     @click="bukaFoto('{{ asset('images/image2.jpg') }}', 'Proses Rekaman Audio & Video Cover', 'Pembuatan Project', 'Siswa bersama Team Project Bayde melakukan proses take audio dan pengambilan gambar di studio untuk portofolio YouTube resmi.')"
                     class="smooth-card group cursor-pointer bg-white rounded-3xl overflow-hidden border border-slate-200/80 hover:border-[#EC6907]/50 shadow-sm hover:shadow-xl hover:-translate-y-1 flex flex-col">
                    <div class="relative aspect-[4/3] bg-slate-900 overflow-hidden">
                        <img src="{{ asset('images/image2.jpg') }}"
                             alt="Proses Pembuatan Project Video"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition"></div>
                        <span class="absolute top-3.5 left-3.5 bg-slate-900/90 backdrop-blur-sm text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">
                            Pembuatan Project
                        </span>
                    </div>
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] transition">
                                Proses Rekaman Audio & Video
                            </h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Pendampingan rekaman langsung oleh Team Project Bayde mulai dari latihan aransemen, take audio, hingga proses syuting video.
                            </p>
                        </div>
                        <span class="text-[11px] font-bold text-[#EC6907] inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Lihat Foto</span><span>→</span>
                        </span>
                    </div>
                </div>

                <div x-show="kategoriAktif === 'semua' || kategoriAktif === 'konser'"
                     @click="bukaFoto('{{ asset('images/image3.png') }}', 'Konser & Resital Musik Siswa', 'Konser & Pementasan', 'Ajang pementasan rutin bagi para siswa untuk melatih kepercayaan diri, kolaborasi band, dan tampil di hadapan penonton.')"
                     class="smooth-card group cursor-pointer bg-white rounded-3xl overflow-hidden border border-slate-200/80 hover:border-[#EC6907]/50 shadow-sm hover:shadow-xl hover:-translate-y-1 flex flex-col">
                    <div class="relative aspect-[4/3] bg-slate-900 overflow-hidden">
                        <img src="{{ asset('images/image3.png') }}"
                             alt="Konser Siswa Bayde Music Course"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition"></div>
                        <span class="absolute top-3.5 left-3.5 bg-amber-500 text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">
                            Konser
                        </span>
                    </div>
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] transition">
                                Konser & Resital Musik Siswa
                            </h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Panggung pertunjukan rutin sebagai sarana evaluasi karya sekaligus melatih mental tampil berani di depan umum.
                            </p>
                        </div>
                        <span class="text-[11px] font-bold text-[#EC6907] inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Lihat Foto</span><span>→</span>
                        </span>
                    </div>
                </div>

                <div x-show="kategoriAktif === 'semua' || kategoriAktif === 'belajar'"
                     @click="bukaFoto('{{ asset('images/kegiatan-belajar-2.jpg') }}', 'Praktik Teknik & Evaluasi Mingguan', 'Kegiatan Belajar', 'Setiap pertemuan dilengkapi catatan progres materi agar perkembangan teknik dan musikalitas siswa terpantau dengan jelas.')"
                     class="smooth-card group cursor-pointer bg-white rounded-3xl overflow-hidden border border-slate-200/80 hover:border-[#EC6907]/50 shadow-sm hover:shadow-xl hover:-translate-y-1 flex flex-col">
                    <div class="relative aspect-[4/3] bg-slate-900 overflow-hidden">
                        <img src="{{ asset('images/kegiatan-belajar-2.jpg') }}"
                             alt="Praktik Teknik Musik"
                             onerror="this.onerror=null; this.src='{{ asset('images/image1.jpeg') }}'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition"></div>
                        <span class="absolute top-3.5 left-3.5 bg-[#EC6907] text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">
                            Kegiatan Belajar
                        </span>
                    </div>
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] transition">
                                Praktik Teknik & Evaluasi Materi
                            </h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Siswa berlatih langsung menggunakan fasilitas alat musik studio dengan evaluasi rutin setiap pertemuan.
                            </p>
                        </div>
                        <span class="text-[11px] font-bold text-[#EC6907] inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Lihat Foto</span><span>→</span>
                        </span>
                    </div>
                </div>

                <div x-show="kategoriAktif === 'semua' || kategoriAktif === 'project'"
                     @click="bukaFoto('{{ asset('images/kegiatan-project-2.jpg') }}', 'Produksi & Mixing Karya Siswa', 'Pembuatan Project', 'Tahap penyelarasan audio dan penyuntingan visual oleh tim produksi agar hasil karya siswa siap dipublikasikan.')"
                     class="smooth-card group cursor-pointer bg-white rounded-3xl overflow-hidden border border-slate-200/80 hover:border-[#EC6907]/50 shadow-sm hover:shadow-xl hover:-translate-y-1 flex flex-col">
                    <div class="relative aspect-[4/3] bg-slate-900 overflow-hidden">
                        <img src="{{ asset('images/kegiatan-project-2.jpg') }}"
                             alt="Produksi Project Video"
                             onerror="this.onerror=null; this.src='{{ asset('images/image2.jpg') }}'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition"></div>
                        <span class="absolute top-3.5 left-3.5 bg-slate-900/90 backdrop-blur-sm text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">
                            Pembuatan Project
                        </span>
                    </div>
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] transition">
                                Produksi & Publikasi Portofolio
                            </h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Hasil rekaman diolah secara profesional dan ditayangkan di kanal YouTube resmi Bayde Music Course sebagai kenang-kenangan karya.
                            </p>
                        </div>
                        <span class="text-[11px] font-bold text-[#EC6907] inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Lihat Foto</span><span>→</span>
                        </span>
                    </div>
                </div>

                <div x-show="kategoriAktif === 'semua' || kategoriAktif === 'konser'"
                     @click="bukaFoto('{{ asset('images/kegiatan-konser-2.jpg') }}', 'Kolaborasi Ensemble & Performance', 'Konser & Pementasan', 'Siswa lintas instrumen berlatih kekompakan tempo dan harmoni untuk tampil bersama dalam format grup musik.')"
                     class="smooth-card group cursor-pointer bg-white rounded-3xl overflow-hidden border border-slate-200/80 hover:border-[#EC6907]/50 shadow-sm hover:shadow-xl hover:-translate-y-1 flex flex-col">
                    <div class="relative aspect-[4/3] bg-slate-900 overflow-hidden">
                        <img src="{{ asset('images/kegiatan-konser-2.jpg') }}"
                             alt="Kolaborasi Konser Siswa"
                             onerror="this.onerror=null; this.src='{{ asset('images/image3.png') }}'"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition"></div>
                        <span class="absolute top-3.5 left-3.5 bg-amber-500 text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-sm">
                            Konser
                        </span>
                    </div>
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between space-y-3">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-[#EC6907] transition">
                                Kolaborasi Ensemble & Performance
                            </h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Melatih kekompakan antar-instrumen vokal, gitar, piano, bass, dan drum dalam satu panggung pertunjukan.
                            </p>
                        </div>
                        <span class="text-[11px] font-bold text-[#EC6907] inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            <span>Lihat Foto</span><span>→</span>
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Video Recap & Dokumentasi Reels -->
    @php
        $videoReels = [
            [
                'judul'     => 'Parents Talk: Student Concert',
                'kategori'  => 'Parents Talk',
                'gambar'    => 'images/reels-parents-talk.jpg',
                'fallback'  => 'images/image3.png',
                'deskripsi' => 'Cerita dan kesan langsung orang tua siswa mengenai pengalaman belajar musik serta penampilan buah hati mereka di Bayde Student Concert.',
                'url'       => 'https://www.instagram.com/p/DSrdpWZEqWA/',
            ],
            [
                'judul'     => 'Momen Panggung Student Concert',
                'kategori'  => 'Konser',
                'gambar'    => 'images/reels-student-concert.jpg',
                'fallback'  => 'images/image3.png',
                'deskripsi' => 'Cuplikan suasana panggung dan penampilan para siswa saat beraksi di acara Bayde Student Concert.',
                'url'       => 'https://www.instagram.com/bayde_music_course/reels/',
            ],
            [
                'judul'     => 'Mecca — Video Recap Vokal',
                'kategori'  => 'Video Recap',
                'gambar'    => 'images/reels-mecca.jpg',
                'fallback'  => 'images/image1.jpeg',
                'deskripsi' => 'Rangkuman perkembangan latihan vokal Mecca bersama pengajar di studio Bayde Music Course.',
                'url'       => 'https://www.instagram.com/bayde_music_course/reels/',
            ],
            [
                'judul'     => 'Iffa Astilla — Video Recap Vokal',
                'kategori'  => 'Video Recap',
                'gambar'    => 'images/reels-iffa.jpg',
                'fallback'  => 'images/image2.jpg',
                'deskripsi' => 'Dokumentasi progres dan sesi vokal Iffa Astilla yang diproduksi oleh tim Bayde.media.',
                'url'       => 'https://www.instagram.com/bayde_music_course/reels/',
            ],
        ];
    @endphp

    <section id="reels" class="relative overflow-hidden"
             x-data="{ shown: false }"
             x-intersect.once="shown = true">

        <div class="pointer-events-none absolute top-1/4 -right-24 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 relative z-10">
            <div class="text-center max-w-2xl mx-auto reveal-up" :class="shown && 'is-visible'">
                <span class="inline-block text-[11px] font-extrabold uppercase tracking-widest text-[#EC6907] bg-orange-50 border border-orange-200/80 px-4 py-1.5 rounded-full">
                    Instagram Reels
                </span>
                <h2 class="text-2xl sm:text-4xl leading-snug font-bold font-coolvetica tracking-[0.045em] text-[#EC6907] mt-3.5">
                    Video Recap & Dokumentasi Reels
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2.5 leading-relaxed">
                    Dengarkan cerita orang tua, rasakan suasana konser, dan ikuti perkembangan siswa lewat cuplikan video singkat kami.
                </p>
            </div>

            <div class="flex justify-end mt-6 mb-4 reveal-up" style="transition-delay: 80ms;" :class="shown && 'is-visible'">
                <a href="https://www.instagram.com/bayde_music_course/reels/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="text-xs sm:text-sm font-bold text-white hover:text-orange-100 transition-colors inline-flex items-center gap-1.5 group">
                    <span>Lihat Semua Reels di Instagram</span>
                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- Mobile: scroll samping | Desktop: grid 4 kolom vertikal -->
            <div class="flex lg:grid lg:grid-cols-4 gap-4 sm:gap-5 overflow-x-auto lg:overflow-visible pb-4 lg:pb-0 snap-x snap-mandatory reveal-up"
                 style="transition-delay: 140ms;"
                 :class="shown && 'is-visible'">
                @foreach($videoReels as $reel)
                    <article @click="bukaReel('{{ asset($reel['gambar']) }}', '{{ asset($reel['fallback']) }}', '{{ addslashes($reel['judul']) }}', '{{ addslashes($reel['kategori']) }}', '{{ addslashes($reel['deskripsi']) }}', '{{ $reel['url'] }}')"
                             class="smooth-card group cursor-pointer min-w-[220px] sm:min-w-[240px] lg:min-w-0 snap-start bg-white text-slate-800 rounded-3xl overflow-hidden border border-white/50 shadow-lg hover:shadow-2xl hover:-translate-y-1 flex flex-col">
                        <div class="relative aspect-[3/4] bg-slate-900 overflow-hidden">
                            <img src="{{ asset($reel['gambar']) }}"
                                 alt="{{ $reel['judul'] }}"
                                 onerror="this.onerror=null; this.src='{{ asset($reel['fallback']) }}'"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/15 to-transparent flex items-center justify-center">
                                <div class="w-12 h-12 rounded-full bg-[#EC6907]/95 text-white flex items-center justify-center shadow-lg shadow-black/30 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>

                            <span class="absolute top-3 left-3 bg-white/95 text-[#EC6907] text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full shadow-sm">
                                {{ $reel['kategori'] }}
                            </span>

                            <!-- Ikon Reels -->
                            <span class="absolute top-3 right-3 w-7 h-7 rounded-full bg-black/55 backdrop-blur-sm text-white flex items-center justify-center" aria-hidden="true">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm-2 15.5l6-3.5-6-3.5v7z"/>
                                </svg>
                            </span>
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                            <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 group-hover:text-[#EC6907] leading-snug line-clamp-2 transition-colors">
                                {{ $reel['judul'] }}
                            </h3>
                            <span class="text-[11px] font-bold text-[#EC6907] inline-flex items-center gap-1 pt-2 border-t border-slate-100">
                                <span>Tonton Cuplikan</span><span>→</span>
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="py-16 sm:py-20 bg-[#FAFAFA]"
             x-data="{ shown: false }"
             x-intersect.once="shown = true">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 reveal-up" :class="shown && 'is-visible'">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#EC6907] via-[#f2781d] to-amber-500 p-8 sm:p-11 text-white shadow-xl shadow-[#EC6907]/20 flex flex-col sm:flex-row items-center justify-between gap-6 text-center sm:text-left">
                <div class="pointer-events-none absolute -right-12 -top-12 w-56 h-56 rounded-full bg-white/15 blur-2xl"></div>
                <div class="relative z-10">
                    <h3 class="text-2xl sm:text-3xl font-bold font-coolvetica tracking-[0.045em]">
                        Tertarik Bergabung Bersama Kami?
                    </h3>
                    <p class="text-xs sm:text-sm text-orange-50 mt-1.5 max-w-xl leading-relaxed">
                        Mulai langkah pertamamu dengan mendaftar Kelas Trial dan rasakan langsung pengalaman belajar di Bayde Music Course.
                    </p>
                </div>
                <a href="{{ route('pendaftaran.create') }}"
                   class="smooth-btn relative z-10 shrink-0 bg-white text-[#EC6907] hover:bg-orange-50 font-extrabold text-xs sm:text-sm px-7 py-3.5 rounded-2xl shadow-md hover:-translate-y-0.5 active:scale-95">
                    Daftar Trial Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Modal Preview Foto -->
    <div x-show="modalFoto"
         @keydown.escape.window="modalFoto = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4"
         x-cloak>
        <div @click.away="modalFoto = false"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full overflow-hidden border border-slate-200">
            <div class="relative bg-slate-900 aspect-video">
                <img :src="fotoAktif.gambar" :alt="fotoAktif.judul" class="w-full h-full object-cover">
                <button type="button"
                        @click="modalFoto = false"
                        aria-label="Tutup"
                        class="absolute top-3.5 right-3.5 w-9 h-9 rounded-full bg-black/60 hover:bg-black text-white flex items-center justify-center font-bold transition cursor-pointer">
                    ✕
                </button>
                <span class="absolute bottom-3.5 left-3.5 bg-[#EC6907] text-white text-[10px] font-extrabold uppercase tracking-wider px-3.5 py-1 rounded-full shadow"
                      x-text="fotoAktif.kategori">
                </span>
            </div>
            <div class="p-6 sm:p-7 space-y-2">
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900" x-text="fotoAktif.judul"></h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed" x-text="fotoAktif.deskripsi"></p>
            </div>
        </div>
    </div>

    <!-- Modal Preview Reels Instagram -->
    <div x-show="modalReel"
         @keydown.escape.window="modalReel = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 backdrop-blur-sm p-4"
         x-cloak>
        <div @click.away="modalReel = false"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full overflow-hidden border border-slate-200 flex flex-col sm:flex-row relative">
            <button type="button"
                    @click="modalReel = false"
                    aria-label="Tutup"
                    class="absolute top-3.5 right-3.5 z-10 w-9 h-9 rounded-full bg-slate-900/75 sm:bg-slate-100 hover:bg-slate-900 sm:hover:bg-slate-200 text-white sm:text-slate-700 flex items-center justify-center font-bold transition cursor-pointer">
                ✕
            </button>

            <div class="relative w-full sm:w-[46%] shrink-0 aspect-[3/4] max-h-[52vh] sm:max-h-none bg-slate-900 overflow-hidden">
                <img :src="reelAktif.gambar"
                     :alt="reelAktif.judul"
                     x-on:error="$event.target.src = reelAktif.fallback"
                     class="w-full h-full object-cover">
                <span class="absolute top-3.5 left-3.5 bg-[#EC6907] text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow"
                      x-text="reelAktif.kategori">
                </span>
            </div>

            <div class="flex-1 p-6 sm:p-8 flex flex-col justify-center space-y-4">
                <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#EC6907]">
                    @bayde_music_course
                </span>
                <h3 class="text-xl sm:text-2xl font-bold font-coolvetica tracking-[0.04em] text-slate-900 pr-6"
                    x-text="reelAktif.judul">
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"
                   x-text="reelAktif.deskripsi">
                </p>
                <div class="pt-2">
                    <a :href="reelAktif.url"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="smooth-btn w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[#EC6907] to-amber-500 hover:brightness-105 text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-2xl shadow-md shadow-[#EC6907]/25">
                        <span>Tonton Video di Instagram</span>
                        <span>↗</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
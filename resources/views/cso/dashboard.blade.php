@extends('layouts.app')

@section('title', 'Dashboard CSO')
@section('body_class', 'bg-[#F9F7F4]')

@push('styles')
<style>
    .cb-task-table.cb-table-izin { min-width: 680px; }
</style>
@endpush

@section('navbar')
    @include('cso.navbar')
@endsection

@section('content')
    @php
        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $sekarang = \Carbon\Carbon::now();
        $labelTanggal = $namaHari[$sekarang->dayOfWeek] . ', ' . $sekarang->format('d') . ' ' . $namaBulan[(int) $sekarang->format('n')];

        $jumlahCourseBaruCard = $notifPendaftaranCourseBaruCount
            ?? (isset($notifPendaftaranCourseBaru)
                ? $notifPendaftaranCourseBaru->count()
                : \App\Models\GantiInstrumen::where(function ($q) {
                    $q->where('status_cso', 'Menunggu')
                      ->orWhereNull('status_cso');
                })->count());
    @endphp

    <div class="space-y-6 text-[#23150B]">

        <!-- HERO HEADER RINGKAS -->
        <div class="flex flex-wrap items-end justify-between gap-3 animate-fade-up">
            <div>
                <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight">
                    Dashboard Operasional
                </h1>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Pantau siswa aktif, pendaftaran masuk, dan rekap izin dengan cepat.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="cb-pill cb-pill-lime text-xs !px-4 !py-2 tabular-nums">
                    {{ $labelTanggal }}
                </span>
                <a href="{{ route('cso.penjadwalan.index') }}"
                   title="Lihat Jadwal"
                   class="cb-circle-btn cb-circle-outline hover:bg-[#EC6907] hover:border-[#EC6907] hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- NOTIFIKASI SUKSES -->
        @if(session('success'))
            <div class="cb-alert-success px-5 py-3.5 text-xs font-extrabold flex items-center justify-between gap-3 animate-fade-up"
                 x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-full bg-[#23150B] text-[#EDF277] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.6" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false"
                        class="text-[#23150B] hover:opacity-60 font-extrabold text-lg leading-none px-1.5 cursor-pointer shrink-0"
                        aria-label="Tutup notifikasi">×</button>
            </div>
        @endif

        <!-- PERINGATAN PASSWORD BAWAAN -->
        @if(session('warning_password'))
            <div class="cb-alert-warning px-5 py-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4 animate-fade-up">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-[#EC6907] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-[#23150B] text-xs sm:text-sm">Peringatan Keamanan</h4>
                        <p class="text-xs mt-0.5 leading-relaxed text-[#5C4331]">
                            Anda masih menggunakan password bawaan (tanggal lahir). Segera perbarui password akun Anda.
                        </p>
                    </div>
                </div>
                <a href="{{ route('staf.profil') }}"
                   class="px-4 py-2 rounded-full bg-[#23150B] text-[#EDF277] text-xs font-extrabold whitespace-nowrap hover:bg-[#EC6907] hover:text-white transition">
                    Ganti Password
                </a>
            </div>
        @endif

        <!-- STAT CARD RINGKASAN (COLOR-BLOCK GRID) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5 animate-fade-up">

            <!-- Card 1: Total Siswa Aktif (Stone Cream) -->
            <div class="cb-stat-card cb-card-stone">
                <div class="flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-lime">Aktif</span>
                    <span class="cb-circle-btn bg-[#F9F7F4] text-[#23150B]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E]">Total Siswa Aktif</p>
                    <p class="text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $totalSiswaAktif ?? 0 }}
                        <span class="text-xs font-bold text-[#7A6B5E]">Siswa</span>
                    </p>
                </div>
            </div>

            <!-- Card 2: Pendaftaran Baru (Hero Brand #EC6907) -->
            <a href="{{ route('cso.pendaftaran.index') }}" class="cb-stat-card cb-card-orange">
                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-white">Verifikasi</span>
                    <span class="cb-circle-btn bg-[#23150B] text-[#EDF277]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M7 17L17 7M17 7H8M17 7v9"/>
                        </svg>
                    </span>
                </div>
                <div class="relative z-10 mt-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-white/85">Pendaftaran Baru</p>
                    <p class="text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $totalPendaftaranBaru ?? 0 }}
                        <span class="text-xs font-bold text-white/85">Murid</span>
                    </p>
                </div>
            </a>

            <!-- Card 3: Pengajuan Course Baru (Espresso Dark #23150B) -->
            <a href="{{ route('cso.siswa.index') }}{{ $jumlahCourseBaruCard > 0 ? '#pengajuan-course-baru' : '' }}" class="cb-stat-card cb-card-dark">
                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-peach">Ajuan Baru</span>
                    <span class="cb-circle-btn bg-[#EDF277] text-[#23150B]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M7 17L17 7M17 7H8M17 7v9"/>
                        </svg>
                    </span>
                </div>
                <div class="relative z-10 mt-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#C7B9AC]">Course Baru</p>
                    <p class="text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $jumlahCourseBaruCard }}
                        <span class="text-xs font-bold text-[#C7B9AC]">Ajuan</span>
                    </p>
                </div>
            </a>

            <!-- Card 4: Total Guru & Staf (Stone Cream) -->
            <div class="cb-stat-card cb-card-stone">
                <div class="flex items-center justify-between gap-2">
                    <span class="cb-pill cb-pill-dark">Tim Pengajar</span>
                    <span class="cb-circle-btn bg-[#F9F7F4] text-[#23150B]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                </div>
                <div class="mt-5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#7A6B5E]">Total Guru & Staf</p>
                    <p class="text-3xl font-extrabold mt-1 tabular-nums leading-none">
                        {{ $totalGuru ?? 0 }}
                        <span class="text-xs font-bold text-[#7A6B5E]">Orang</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- REKAP IZIN SISWA (PANEL UTAMA #EC6907, KARTU TERANG #F9F7F4) -->
        <section id="rekap-izin-siswa" class="cb-orange-panel p-5 sm:p-7 animate-fade-up delay-1 scroll-mt-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                        Rekap Izin Siswa
                    </h2>
                    <p class="text-xs font-medium text-white/85 mt-0.5">
                        Izin yang tercatat tidak mengurangi kuota pertemuan siswa.
                    </p>
                </div>

                <span class="cb-pill cb-pill-lime text-xs !px-4 !py-2 tabular-nums">
                    Bulan ini: {{ $jumlahIzinBulanIni ?? 0 }}
                </span>
            </div>

            <div class="overflow-x-auto modern-scroll text-xs">
                <table class="cb-task-table cb-table-izin text-left">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Pengajar</th>
                            <th>Alasan Izin</th>
                            <th class="text-center">Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($daftarIzinCso ?? collect()) as $izin)
                            @php
                                $alasan = $izin->alasan_izin ?? $izin->catatan_progres_belajar ?? '-';
                                $buktiUrl = !empty($izin->foto_presensi)
                                    ? (\Illuminate\Support\Str::startsWith($izin->foto_presensi, ['http://', 'https://'])
                                        ? $izin->foto_presensi
                                        : asset('images/presensi/' . ltrim($izin->foto_presensi, '/')))
                                    : null;
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap">
                                    <span class="cb-pill cb-pill-lime tabular-nums">
                                        {{ \Carbon\Carbon::parse($izin->tgl_pertemuan)->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="font-extrabold text-white text-[13px]">{{ $izin->siswa->nama_lengkap ?? $izin->id_siswa }}</div>
                                    <div class="text-[11px] font-medium text-[#FFE4CC] mt-0.5">{{ $izin->instrumen->nama_instrumen ?? ($izin->siswa->instrumen->nama_instrumen ?? '-') }}</div>
                                </td>
                                <td class="font-bold text-white/95">
                                    {{ $izin->staf->nama_lengkap ?? '-' }}
                                </td>
                                <td class="text-[#FFF3E8] max-w-xs leading-relaxed">
                                    {{ $alasan }}
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    @if($buktiUrl)
                                        <a href="{{ $buktiUrl }}" target="_blank" rel="noopener noreferrer" class="cb-proof-btn">
                                            <span>Lihat</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M7 17L17 7M17 7H8M17 7v9"/>
                                            </svg>
                                        </a>
                                    @else
                                        <span class="text-white/50 font-bold">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="!bg-[#F9F7F4] !rounded-[22px] py-10 text-center">
                                    <div class="w-12 h-12 mx-auto mb-2.5 rounded-full bg-[#EFECE6] text-[#EC6907] flex items-center justify-center">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs font-bold text-[#5C4331]">Belum ada data izin siswa tercatat.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('pendapatanChart');
            if (!canvas || typeof Chart === 'undefined') return;

            const ctx = canvas.getContext('2d');
            const dataPendapatan = @json($pendapatanBulanan ?? array_fill(0, 12, 0));

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: dataPendapatan,
                        backgroundColor: '#EDF277',
                        borderRadius: 12,
                        borderSkipped: false,
                        hoverBackgroundColor: '#23150B'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#23150B',
                            padding: 12,
                            cornerRadius: 12,
                            callbacks: {
                                label: function (context) {
                                    return ' Rp ' + Number(context.raw || 0).toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255,255,255,0.16)' },
                            border: { display: false },
                            ticks: {
                                font: { family: 'Montserrat', size: 11, weight: '600' },
                                color: '#FFE4CC',
                                callback: function (value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: {
                                font: { family: 'Montserrat', size: 11, weight: '700' },
                                color: '#FFFFFF'
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
@php
    $navPrefix = request()->is('/') ? '' : url('/');
    $navMenus = [
        ['label' => 'Pilihan Kelas', 'short' => 'Kelas',      'href' => $navPrefix . '#kelas'],
        ['label' => 'Tentang Kami',  'short' => 'Tentang',    'href' => $navPrefix . '#tentang'],
        ['label' => 'Keunggulan',    'short' => 'Keunggulan', 'href' => $navPrefix . '#kenapa'],
        ['label' => 'Galeri Karya',  'short' => 'Galeri',     'href' => $navPrefix . '#galeri'],
        ['label' => 'Rating',        'short' => 'Rating',     'href' => $navPrefix . '#rating'],
        ['label' => 'Testimoni',     'short' => 'Testimoni',  'href' => $navPrefix . '#testimoni'],
        ['label' => 'FAQ',           'short' => 'FAQ',        'href' => $navPrefix . '#faq'],
    ];
@endphp

<header class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-5" @click.away="mobileMenu = false">
        <div class="flex items-center justify-between gap-4 lg:gap-6 xl:gap-8">

            <a href="{{ url('/') }}" class="flex items-center shrink-0">
                <img src="{{ asset('images/logo-hitam.png') }}"
                     alt="Bayde Music Course"
                     class="h-10 sm:h-12 w-auto drop-shadow"
                     onerror="this.src='{{ asset('images/logo.png') }}'">
            </a>

            <div class="flex items-center justify-end lg:flex-1 lg:bg-white lg:px-5 xl:px-6 lg:py-2.5 lg:rounded-full lg:shadow-lg">

                <nav class="hidden lg:flex lg:w-full lg:items-center lg:justify-between gap-4 text-xs font-bold text-slate-700">
                    <div class="flex items-center gap-3 xl:gap-5">
                        @foreach($navMenus as $menu)
                            <a href="{{ $menu['href'] }}" class="hover:text-[#EC6907] transition whitespace-nowrap">
                                <span class="hidden xl:inline">{{ $menu['label'] }}</span>
                                <span class="xl:hidden">{{ $menu['short'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2 xl:gap-3 shrink-0">
                        <a href="{{ route('siswa.login') }}"
                           class="text-[#EC6907] hover:text-[#cc5a08] border border-[#EC6907] hover:border-[#cc5a08] rounded-full px-3.5 xl:px-4 py-2 transition whitespace-nowrap">
                            Login Portal Siswa
                        </a>
                        <a href="{{ route('pendaftaran.create') }}"
                           class="bg-[#EC6907] hover:bg-[#cc5a08] text-white px-3.5 xl:px-4 py-2 rounded-full transition shadow-sm whitespace-nowrap">
                            Daftar Trial Gratis
                        </a>
                    </div>
                </nav>

                <!-- Tombol Hamburger Mobile & Tablet -->
                <button type="button"
                        @click="mobileMenu = !mobileMenu"
                        class="lg:hidden bg-white text-slate-800 p-2.5 rounded-xl shadow-md hover:bg-slate-50 transition focus:outline-none cursor-pointer"
                        aria-label="Toggle Menu">
                    <svg x-show="!mobileMenu" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Dropdown Menu Mobile & Tablet -->
        <div x-show="mobileMenu"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             x-cloak
             class="lg:hidden mt-3 bg-white rounded-2xl shadow-xl border border-slate-100 p-4 space-y-1 text-xs font-bold text-slate-700">
            @foreach($navMenus as $menu)
                <a href="{{ $menu['href'] }}"
                   @click="mobileMenu = false"
                   class="block px-3.5 py-2.5 rounded-xl hover:bg-orange-50 hover:text-[#EC6907] transition">
                    {{ $menu['label'] }}
                </a>
            @endforeach

            <div class="pt-3 mt-2 border-t border-slate-100 space-y-2">
                <a href="{{ route('siswa.login') }}"
                   @click="mobileMenu = false"
                   class="block w-full text-center text-[#EC6907] hover:text-[#cc5a08] border border-[#EC6907] hover:border-[#cc5a08] py-2.5 px-4 rounded-xl transition">
                    Login Portal Siswa
                </a>
                <a href="{{ route('pendaftaran.create') }}"
                   @click="mobileMenu = false"
                   class="block w-full text-center bg-[#EC6907] hover:bg-[#cc5a08] text-white py-2.5 px-4 rounded-xl transition shadow-sm">
                    Daftar Trial Gratis
                </a>
            </div>
        </div>
    </div>
</header>
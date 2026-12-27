@extends('layouts.guest')

@section('title', 'Login Staf')

@push('styles')
<style>
    .bayde-concert-scene {
        position: relative;
        min-height: 100dvh;
        width: 100%;
        background: #F9F7F4;
        overflow-x: clip;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem 6.5rem;
    }

    .bayde-hill-bg {
        position: fixed;
        inset-x: 0;
        bottom: 0;
        height: 30vh;
        min-height: 150px;
        max-height: 260px;
        pointer-events: none;
        z-index: 1;
    }

    .bayde-prop-layer {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 2;
    }

    .bayde-sparkle {
        animation: baydeSparklePulse 3.2s ease-in-out infinite;
        transform-box: fill-box;
        transform-origin: center;
    }

    .bayde-sparkle-delay {
        animation-delay: 1.1s;
    }

    @keyframes baydeSparklePulse {
        0%, 100% { transform: scale(0.92) rotate(0deg); opacity: 0.85; }
        50% { transform: scale(1.08) rotate(8deg); opacity: 1; }
    }

    .bayde-float-slow {
        animation: baydeFloatSlow 4.5s ease-in-out infinite;
        transform-box: fill-box;
        transform-origin: center;
    }

    .bayde-float-delay {
        animation-delay: 1.4s;
    }

    @keyframes baydeFloatSlow {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-7px); }
    }

    .bayde-login-card {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 460px;
        background: #EC6907;
        border: 2px solid #23150B;
        border-radius: 30px;
        box-shadow: 0 22px 48px rgba(35, 21, 11, 0.16);
    }

    .bayde-pill-input {
        width: 100%;
        background: rgba(255, 255, 255, 0.18);
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        border-radius: 9999px;
        color: #FFFFFF;
        transition: background 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .bayde-pill-input::placeholder {
        color: rgba(255, 255, 255, 0.78);
    }

    .bayde-pill-input:focus {
        outline: none;
        background: #FFFFFF;
        color: #23150B;
        border-color: #EDF277;
        box-shadow: 0 0 0 4px rgba(237, 242, 119, 0.35);
    }

    .bayde-pill-input:focus::placeholder {
        color: #7A6B5E;
    }
</style>
@endpush

@section('content')
<div class="bayde-concert-scene text-[#23150B]">

    {{-- Top-left brand badge --}}
    <div class="fixed top-4 left-4 sm:top-6 sm:left-6 z-20 flex items-center gap-2.5">
        <a href="{{ url('/') }}"
           class="inline-flex items-center bg-[#F9F7F4] border-2 border-[#E6E0D6] px-3.5 py-2 rounded-2xl shadow-sm">
            <img src="{{ asset('images/logo-hitam.png') }}" alt="Logo Bayde" class="h-7 sm:h-8 object-contain">
        </a>
        <span class="hidden sm:inline-flex cb-pill cb-pill-lime text-[10px] uppercase tracking-wider">
            Portal Staf
        </span>
    </div>

    {{-- Sparkles kanan atas (nuansa referensi) --}}
    <svg class="bayde-prop-layer" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <g class="bayde-sparkle" fill="#EDF277" stroke="#EC6907" stroke-width="4">
            <path d="M1230 95 C1245 145, 1275 175, 1325 190 C1275 205, 1245 235, 1230 285 C1215 235, 1185 205, 1135 190 C1185 175, 1215 145, 1230 95 Z"/>
        </g>
        <g class="bayde-sparkle bayde-sparkle-delay" fill="#F59E0B" stroke="#EC6907" stroke-width="3">
            <path d="M1115 80 C1124 110, 1142 128, 1172 137 C1142 146, 1124 164, 1115 194 C1106 164, 1088 146, 1058 137 C1088 128, 1106 110, 1115 80 Z"/>
        </g>
        <g class="bayde-sparkle" fill="#EDF277" stroke="#EC6907" stroke-width="3">
            <path d="M1345 255 C1352 278, 1366 292, 1389 299 C1366 306, 1352 320, 1345 343 C1338 320, 1324 306, 1301 299 C1324 292, 1338 278, 1345 255 Z"/>
        </g>

        {{-- Instrumen kiri: Gitar, Vokal (Mic), Drum --}}
        <g class="bayde-float-slow" transform="translate(42, 465)">
            {{-- Gitar --}}
            <g transform="rotate(-18 65 110)">
                <rect x="59" y="10" width="12" height="72" rx="5" fill="#C85504" stroke="#23150B" stroke-width="3"/>
                <circle cx="65" cy="116" r="34" fill="#F59E0B" stroke="#23150B" stroke-width="3"/>
                <circle cx="65" cy="158" r="44" fill="#EC6907" stroke="#23150B" stroke-width="3"/>
                <circle cx="65" cy="145" r="13" fill="#23150B"/>
            </g>
            {{-- Vokal / Mic --}}
            <g transform="translate(115, 78)">
                <rect x="19" y="54" width="10" height="72" rx="4" fill="#5C4331" stroke="#23150B" stroke-width="3"/>
                <circle cx="24" cy="36" r="24" fill="#EFECE6" stroke="#23150B" stroke-width="3"/>
                <path d="M8 34 H40 M12 46 H36" stroke="#23150B" stroke-width="2.5"/>
            </g>
            {{-- Drum --}}
            <g transform="translate(175, 138)">
                <ellipse cx="52" cy="26" rx="46" ry="15" fill="#EDF277" stroke="#23150B" stroke-width="3"/>
                <rect x="6" y="26" width="92" height="58" rx="10" fill="#EC6907" stroke="#23150B" stroke-width="3"/>
                <line x1="18" y1="6" x2="48" y2="32" stroke="#23150B" stroke-width="4" stroke-linecap="round"/>
                <line x1="88" y1="6" x2="58" y2="32" stroke="#23150B" stroke-width="4" stroke-linecap="round"/>
            </g>
        </g>

        {{-- Instrumen kanan: Piano, Biola, Panggung Konser --}}
        <g class="bayde-float-delay" transform="translate(1035, 455)">
            {{-- Piano --}}
            <g transform="translate(0, 72)">
                <path d="M10 66 Q18 12 76 14 Q112 16 116 58 L116 96 L10 96 Z" fill="#23150B" stroke="#23150B" stroke-width="3"/>
                <rect x="18" y="68" width="92" height="24" rx="4" fill="#F9F7F4"/>
                <g fill="#23150B">
                    <rect x="28" y="68" width="7" height="14"/>
                    <rect x="42" y="68" width="7" height="14"/>
                    <rect x="66" y="68" width="7" height="14"/>
                    <rect x="80" y="68" width="7" height="14"/>
                    <rect x="94" y="68" width="7" height="14"/>
                </g>
            </g>
            {{-- Biola --}}
            <g transform="translate(132, 34) rotate(14)">
                <rect x="22" y="0" width="8" height="56" rx="4" fill="#8C4A19" stroke="#23150B" stroke-width="2.5"/>
                <circle cx="26" cy="74" r="20" fill="#D97706" stroke="#23150B" stroke-width="2.5"/>
                <circle cx="26" cy="108" r="26" fill="#B45309" stroke="#23150B" stroke-width="2.5"/>
                <line x1="26" y1="54" x2="26" y2="132" stroke="#23150B" stroke-width="2.5"/>
            </g>
            {{-- Panggung Konser --}}
            <g transform="translate(198, 62)">
                <rect x="0" y="16" width="166" height="92" rx="14" fill="#23150B" stroke="#EDF277" stroke-width="3"/>
                <path d="M12 16 L83 0 L154 16 Z" fill="#EC6907"/>
                <polygon points="34,26 12,102 58,102" fill="#EDF277" opacity="0.22"/>
                <polygon points="132,26 108,102 154,102" fill="#EDF277" opacity="0.22"/>
                <circle cx="52" cy="74" r="10" fill="#EDF277"/>
                <rect x="44" y="84" width="16" height="20" rx="6" fill="#EDF277"/>
                <circle cx="114" cy="74" r="10" fill="#F9F7F4"/>
                <rect x="106" y="84" width="16" height="20" rx="6" fill="#F9F7F4"/>
            </g>
        </g>
    </svg>

    {{-- Bukit bawah (nuansa referensi, warna #23150B) --}}
    <svg class="bayde-hill-bg" viewBox="0 0 1440 280" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 135 Q720 12 1440 135 L1440 280 L0 280 Z" fill="#23150B"/>
        <path d="M0 165 Q720 55 1440 165 L1440 280 L0 280 Z" fill="#EC6907" opacity="0.18"/>
    </svg>

    {{-- Kartu Login di Tengah --}}
    <div class="bayde-login-card p-6 sm:p-9 text-white animate-fade-up">
        <div class="text-center space-y-1.5 mb-6">
            <h1 class="text-3xl font-extrabold tracking-tight">Login</h1>
            <p class="text-xs font-medium text-white/85">
                Portal Staf Bayde Music Course • Vokal, Gitar, Drum, Piano & Biola
            </p>
        </div>

        @if(session('status'))
            <div class="bg-[#EDF277] text-[#23150B] p-3.5 rounded-2xl text-xs font-extrabold leading-relaxed mb-4">
                ✓ {{ session('status') }}
            </div>
        @endif

        @php
            $otherErrors = collect($errors->getMessages())->except(['login'])->flatten();
        @endphp

        @if ($otherErrors->isNotEmpty())
            <div class="bg-rose-50 text-rose-700 p-3.5 rounded-2xl text-xs font-bold space-y-1 mb-4">
                @foreach ($otherErrors as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4 text-xs">
            @csrf

            <div class="relative">
                <label for="email" class="sr-only">Email Staf</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Email Staf"
                       required
                       autocomplete="email"
                       class="bayde-pill-input px-5 py-3.5 pr-12 text-sm font-semibold">
                <svg class="w-4 h-4 text-white/85 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>

            <div class="relative">
                <label for="passwordInput" class="sr-only">Password</label>
                <input type="password"
                       id="passwordInput"
                       name="password"
                       placeholder="Password"
                       required
                       autocomplete="current-password"
                       class="bayde-pill-input px-5 py-3.5 pr-16 text-sm font-semibold">
                <button type="button"
                        onclick="togglePasswordVisibility()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-[11px] font-extrabold text-white/90 hover:text-[#EDF277] cursor-pointer">
                    <span id="toggleText">Lihat</span>
                </button>
            </div>

            @if($errors->has('login'))
                <div class="p-3 rounded-2xl bg-[#23150B]/45 text-[#EDF277] text-xs font-bold">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <div class="flex items-center justify-between text-[11px] text-white/90 px-1">
                <span>Gunakan akun staf terdaftar</span>
                <a href="https://wa.me/6285151630080?text={{ rawurlencode('Halo CSO Bayde Music Course, saya lupa password akun staf saya. Mohon bantuan untuk reset password. Terima kasih.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   onclick="siapkanPesanWa(this)"
                   class="font-bold text-[#EDF277] hover:underline">
                    Lupa Password?
                </a>
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-full bg-white hover:bg-[#EDF277] text-[#23150B] font-extrabold text-sm tracking-wide transition cursor-pointer">
                Login
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('passwordInput');
        const text = document.getElementById('toggleText');
        if (!input || !text) return;

        if (input.type === 'password') {
            input.type = 'text';
            text.textContent = 'Tutup';
        } else {
            input.type = 'password';
            text.textContent = 'Lihat';
        }
    }

    function siapkanPesanWa(el) {
        const emailInput = document.getElementById('email');
        const email = emailInput ? emailInput.value.trim() : '';
        const pesan = email
            ? `Halo CSO Bayde Music Course, saya lupa password akun staf dengan email ${email}. Mohon bantuan untuk reset password. Terima kasih.`
            : 'Halo CSO Bayde Music Course, saya lupa password akun staf saya. Mohon bantuan untuk reset password. Terima kasih.';

        el.href = `https://wa.me/6285151630080?text=${encodeURIComponent(pesan)}`;
    }
</script>
@endpush
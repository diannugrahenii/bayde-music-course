@extends('layouts.guest')

@section('title', 'Masuk Siswa')

@push('styles')
<style>
    .siswa-stage-wrap {
        position: relative;
        min-height: 100dvh;
        width: 100%;
        background-color: #F9F7F4;
        overflow-x: clip;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 4.5rem 1rem 2.5rem;
    }

    /* Gambar elemen musik dari public/images/background.png */
    .music-elements-img {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center bottom;
        transform: translateY(75px);
        z-index: 3;
        pointer-events: none;
        user-select: none;
        mix-blend-mode: normal;
        opacity: 1;
        -webkit-mask-image: none;
        mask-image: none;
    }

    @media (max-width: 900px) {
        .music-elements-img {
            display: none;
        }

        .siswa-stage-wrap {
            padding: 5.25rem 1rem 2rem;
            gap: 1.75rem;
        }

        .login-card {
            max-width: 420px;
            border-radius: 22px;
        }
    }

    @media (max-width: 480px) {
        .siswa-brand-link {
            top: 0.75rem;
            left: 0.75rem;
            padding: 0.4rem 0.7rem;
        }

        .login-card {
            padding: 1.5rem 1.15rem;
            border-radius: 20px;
        }
    }

    /* Kotak formulir masuk Bayde */
    .login-card {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 420px;
        padding: 40px 32px;
        border-radius: 24px;
        background-color: #EC6907;
        box-shadow: 0 18px 40px rgba(35, 21, 11, 0.22);
        border: 2px solid #000000ff;
        text-align: center;
        color: #FFFFFF;
    }

    .login-card h1 {
        font-size: 2.1rem;
        font-weight: 800;
        margin-bottom: 6px;
        letter-spacing: -0.02em;
    }

    .input-group {
        margin-bottom: 14px;
        position: relative;
    }

    .input-group input {
        width: 100%;
        padding: 13px 52px 13px 20px;
        border-radius: 9999px;
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        background: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
        font-size: 0.92rem;
        font-weight: 600;
        outline: none;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .input-group input::placeholder {
        color: rgba(255, 255, 255, 0.88);
    }

    .input-group input:focus {
        background: #FFFFFF;
        color: #23150B;
        border-color: #EDF277;
    }

    .input-group input:focus::placeholder {
        color: #7A6B5E;
    }

    .toggle-pw-btn {
        position: absolute;
        right: 16px;
        bottom: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 2px;
        color: #EC6907;
        background: transparent;
        border: none;
        cursor: pointer;
        transition: color 0.15s ease;
    }

    .toggle-pw-btn:hover {
        color: #EDF277;
    }

    .forgot-row {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.92);
        margin: 8px 4px 20px;
    }

    .forgot-row a {
        color: #EDF277;
        font-weight: 700;
        text-decoration: none;
    }

    .forgot-row a:hover {
        text-decoration: underline;
    }

    .btn-login {
        width: 100%;
        padding: 13px;
        border-radius: 9999px;
        border: none;
        background: #FFFFFF;
        color: #23150B;
        font-size: 0.95rem;
        font-weight: 800;
        cursor: pointer;
        transition: background 0.18s ease, transform 0.12s ease;
    }

    .btn-login:hover {
        background: #EDF277;
    }

    .btn-login:active {
        transform: scale(0.99);
    }

    .register-row {
        margin-top: 16px;
        font-size: 0.82rem;
        color: rgba(255, 255, 255, 0.92);
        font-weight: 500;
    }

    .register-row a {
        color: #EDF277;
        font-weight: 800;
        text-decoration: none;
    }

    .register-row a:hover {
        text-decoration: underline;
    }

    .siswa-footer {
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 680px;
        margin: 2rem auto 0;
        padding-top: 1.15rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: rgba(249, 247, 244, 0.85);
        text-align: center;
    }

    @media (min-width: 640px) {
        .siswa-footer {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.5rem 1.25rem;
            text-align: center;
        }
    }
</style>
@endpush

@section('body_class', 'bg-[#F9F7F4] min-h-[100dvh] m-0 p-0 text-[#23150B]')

@section('content')
<div class="siswa-stage-wrap">

    {{-- Gambar elemen musik dari public/images/background.png --}}
    <img src="{{ asset('images/background.png') }}"
         alt=""
         aria-hidden="true"
         class="music-elements-img"
         onerror="this.style.display='none'">

    {{-- Kotak formulir masuk siswa --}}
    <div class="login-card animate-fade-up">
        <h1>Masuk</h1>
        <p class="text-xs font-medium text-white/85 mb-6">
            Portal Siswa Bayde Music Course
        </p>

        @if(session('status'))
            <div class="bg-[#EDF277] text-[#23150B] p-3 rounded-2xl text-xs font-extrabold mb-4 text-left">
                ✓ {{ session('status') }}
            </div>
        @endif

        @php
            $otherErrors = collect($errors->getMessages())->except(['login'])->flatten();
        @endphp

        @if ($otherErrors->isNotEmpty())
            <div class="bg-rose-50 text-rose-700 p-3 rounded-2xl text-xs font-bold space-y-1 mb-4 text-left">
                @foreach ($otherErrors as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('siswa.login.process') }}" method="POST">
            @csrf

            <div class="input-group">
                <label for="noWa" class="block text-left text-xs font-extrabold uppercase tracking-wider text-white/95 mb-1.5 pl-2">
                    Nomor WhatsApp
                </label>
                <input id="noWa"
                       type="tel"
                       name="login"
                       value="{{ old('login') }}"
                       placeholder="Contoh: 081234567890"
                       required
                       inputmode="tel"
                       autocomplete="tel">
            </div>

            <div class="input-group">
                <label for="passwordInput" class="block text-left text-xs font-extrabold uppercase tracking-wider text-white/95 mb-1.5 pl-2">
                    Kata Sandi
                </label>
                <input id="passwordInput"
                       type="password"
                       name="password"
                       placeholder="Masukkan kata sandi dari sistem"
                       required
                       autocomplete="current-password">
                <button type="button"
                        id="togglePwBtn"
                        onclick="togglePasswordVisibility()"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                        class="toggle-pw-btn">
                    <svg id="eyeOpenIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg id="eyeOffIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>

            @if($errors->has('login'))
                <div class="p-3 rounded-2xl bg-[#23150B]/45 text-[#EDF277] text-xs font-bold mb-3 text-left">
                    {{ $errors->first('login') }}
                </div>
            @endif

            <div class="forgot-row">
                <a href="https://wa.me/6285151630080?text={{ rawurlencode('Halo CSO Bayde Music Course, saya lupa kata sandi akun siswa saya. Mohon bantuan untuk setel ulang kata sandi.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   onclick="siapkanPesanWaSiswa(this)">
                    Lupa kata sandi?
                </a>
            </div>

            <button type="submit" class="btn-login">Masuk</button>

            <p class="register-row">
                Belum punya akun?
                @if(\Illuminate\Support\Facades\Route::has('pendaftaran.create'))
                    <a href="{{ route('pendaftaran.create') }}">Daftar Sekarang</a>
                @else
                    <a href="{{ url('/pendaftaran/create') }}">Daftar Sekarang</a>
                @endif
            </p>
        </form>
    </div>

    <footer class="siswa-footer">
        <p>© {{ date('Y') }} Bayde Music Course. Hak cipta dilindungi.</p>
    </footer>
</div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('passwordInput');
        const btn = document.getElementById('togglePwBtn');
        const eyeOpen = document.getElementById('eyeOpenIcon');
        const eyeOff = document.getElementById('eyeOffIcon');
        if (!input || !btn || !eyeOpen || !eyeOff) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';

        eyeOpen.classList.toggle('hidden', isHidden);
        eyeOff.classList.toggle('hidden', !isHidden);

        btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    }

    function siapkanPesanWaSiswa(el) {
        const waInput = document.getElementById('noWa');
        const val = waInput ? waInput.value.trim() : '';
        const pesan = val
            ? `Halo CSO Bayde Music Course, saya lupa kata sandi akun siswa dengan nomor WhatsApp ${val}. Mohon bantuan untuk setel ulang kata sandi.`
            : 'Halo CSO Bayde Music Course, saya lupa kata sandi akun siswa saya. Mohon bantuan untuk setel ulang kata sandi.';
        el.href = `https://wa.me/6285151630080?text=${encodeURIComponent(pesan)}`;
    }
</script>
@endpush
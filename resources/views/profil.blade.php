@extends('layouts.app')

@section('title', 'Profil Saya - Bayde Music Course')
@section('body_class', 'bg-[#F9F7F4]')

@php
    $user = auth()->user();

    $roles = session('staf_roles', []);
    if (empty($roles) && $user) {
        if ($user->roles) {
            $roles = $user->roles->pluck('nama_role')->map(fn($r) => strtolower(trim($r)))->toArray();
        }
        if (!empty($user->spesialisasi)) {
            $roles[] = strtolower(trim($user->spesialisasi));
        }
    }

    $isOwner = false;
    $isPengajar = false;
    $isCSO = false;

    foreach ($roles as $r) {
        if (str_contains($r, 'owner') || str_contains($r, 'admin')) {
            $isOwner = true;
            break;
        } elseif (str_contains($r, 'guru') || str_contains($r, 'pengajar') || str_contains($r, 'tentor')) {
            $isPengajar = true;
            break;
        } elseif (str_contains($r, 'cso') || str_contains($r, 'cos') || str_contains($r, 'customer service')) {
            $isCSO = true;
            break;
        }
    }

    $namaUser = optional($user)->nama_lengkap ?? 'Pengguna';
    $emailAwal = (string) old('email', optional($user)->email ?? '');
    $inisial = collect(explode(' ', trim($namaUser)))
        ->filter()
        ->take(2)
        ->map(fn($bagian) => strtoupper(mb_substr($bagian, 0, 1)))
        ->implode('');

    $roleLabels = optional($user)->roles
        ? $user->roles->pluck('nama_role')->filter()->implode(', ')
        : '';

    $tglLahirFormatted = !empty(optional($user)->tanggal_lahir)
        ? \Carbon\Carbon::parse($user->tanggal_lahir)->translatedFormat('d M Y')
        : '-';

    $bukaGantiPassword = old('ganti_password')
        || $errors->has('password_lama')
        || $errors->has('password')
        || session('warning_password')
        ? 'true'
        : 'false';
@endphp

@section('navbar')
    @if($isOwner)
        @include('owner.navbar')
    @elseif($isPengajar)
        @include('pengajar.navbar')
    @else
        @include('cso.navbar')
    @endif
@endsection

@section('content')
    <div class="relative z-0 space-y-6 text-[#23150B]"
         x-data='{
             gantiPassword: {{ $bukaGantiPassword }},
             emailAwal: @json($emailAwal),
             emailSekarang: @json($emailAwal),
             get emailDiubah() {
                 return (this.emailSekarang || "").trim() !== (this.emailAwal || "").trim();
             }
         }'>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="cb-heading text-2xl sm:text-3xl font-extrabold leading-tight">
                        Profil Saya
                    </h1>
                    @if(optional($user)->must_change_password || session('warning_password'))
                        <span class="cb-pill cb-pill-peach text-[11px] !px-3.5 !py-1.5">
                            Perlu Ganti Password
                        </span>
                    @else
                        <span class="cb-pill cb-pill-lime text-[11px] !px-3.5 !py-1.5">
                            {{ optional($user)->status ?? 'Aktif' }}
                        </span>
                    @endif
                </div>
                <p class="text-xs sm:text-sm font-medium text-[#7A6B5E] mt-1">
                    Kelola informasi akun dan pengaturan keamanan kata sandi Anda.
                </p>
            </div>
        </div>

        <div class="cb-orange-panel p-5 sm:p-7 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-[#EDF277] text-[#23150B] flex items-center justify-center font-extrabold text-base shrink-0">
                        {{ $inisial ?: 'ST' }}
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                            {{ $namaUser }}
                        </h2>
                        <p class="text-xs font-medium text-white/85">
                            {{ $roleLabels ?: (optional($user)->spesialisasi ?? 'Staf Bayde Music Course') }}
                        </p>
                    </div>
                </div>

                @if(!empty(optional($user)->id_staf))
                    <span class="cb-pill cb-pill-lime text-xs !px-4 !py-1.5 self-start sm:self-center tabular-nums">
                        ID: {{ $user->id_staf }}
                    </span>
                @endif
            </div>

            @if(session('success'))
                <div class="bg-[#EDF277] text-[#23150B] px-4 py-3 rounded-[20px] flex items-center gap-2.5 text-xs font-extrabold">
                    <span>✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('profil.update') }}" method="POST" class="space-y-5 text-xs">
                @csrf
                @method('PUT')

                <input type="hidden" name="ganti_password" :value="gantiPassword ? '1' : '0'">

                <div class="bg-[#F9F7F4] rounded-[22px] p-5 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                Nama Lengkap
                            </label>
                            <input type="text"
                                   value="{{ $namaUser }}"
                                   class="cb-input !bg-[#E6E0D6] w-full px-4 py-2.5 text-sm font-bold text-[#5C4331] cursor-not-allowed select-none"
                                   disabled>
                        </div>

                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                Email Akun <span class="text-[#EC6907]">*</span>
                            </label>
                            <input type="email"
                                   name="email"
                                   x-model="emailSekarang"
                                   required
                                   class="cb-input !bg-white w-full px-4 py-2.5 text-sm font-semibold @error('email') !border-rose-500 @enderror">
                            @error('email')
                                <span class="text-rose-600 text-xs font-bold mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                No. HP
                            </label>
                            <input type="text"
                                   value="{{ optional($user)->no_hp_staf ?: '-' }}"
                                   class="cb-input !bg-[#E6E0D6] w-full px-4 py-2.5 text-sm font-bold text-[#5C4331] cursor-not-allowed select-none"
                                   disabled>
                        </div>

                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                Spesialisasi
                            </label>
                            <input type="text"
                                   value="{{ optional($user)->spesialisasi ?: '-' }}"
                                   class="cb-input !bg-[#E6E0D6] w-full px-4 py-2.5 text-sm font-bold text-[#5C4331] cursor-not-allowed select-none"
                                   disabled>
                        </div>

                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                Role Akses
                            </label>
                            <input type="text"
                                   value="{{ $roleLabels ?: '-' }}"
                                   class="cb-input !bg-[#E6E0D6] w-full px-4 py-2.5 text-sm font-bold text-[#5C4331] cursor-not-allowed select-none"
                                   disabled>
                        </div>

                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                Tanggal Lahir
                            </label>
                            <input type="text"
                                   value="{{ $tglLahirFormatted }}"
                                   class="cb-input !bg-[#E6E0D6] w-full px-4 py-2.5 text-sm font-bold text-[#5C4331] cursor-not-allowed select-none"
                                   disabled>
                        </div>
                    </div>

                    <div>
                        <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                            Alamat
                        </label>
                        <input type="text"
                               value="{{ optional($user)->alamat ?: '-' }}"
                               class="cb-input !bg-[#E6E0D6] w-full px-4 py-2.5 text-sm font-bold text-[#5C4331] cursor-not-allowed select-none"
                               disabled>
                    </div>
                </div>

                <div class="bg-[#F9F7F4] rounded-[22px] p-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-extrabold text-[#23150B]">Keamanan Password</h3>
                            <p class="text-[11px] font-medium text-[#7A6B5E]">
                                Aktifkan jika ingin mengubah password akun Anda.
                            </p>
                        </div>

                        <button type="button"
                                @click="gantiPassword = !gantiPassword"
                                :class="gantiPassword ? 'cb-btn-dark' : 'cb-btn-stone'"
                                class="px-4 py-2 text-xs font-extrabold cursor-pointer inline-flex items-center gap-1.5">
                            <span x-text="gantiPassword ? 'Batal Ganti Password' : 'Ganti Password'"></span>
                        </button>
                    </div>

                    @if(session('warning_password'))
                        <div class="p-3 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 font-extrabold">
                            Anda masih menggunakan password bawaan (tanggal lahir). Segera ganti demi keamanan akun.
                        </div>
                    @endif

                    <div x-show="gantiPassword" x-transition class="space-y-4 pt-2 border-t border-[#E6E0D6]" x-cloak>
                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                Password Lama <span class="text-[#EC6907]">*</span>
                            </label>
                            <div class="relative">
                                <input type="password"
                                       id="password_lama"
                                       name="password_lama"
                                       :disabled="!gantiPassword"
                                       :required="gantiPassword"
                                       placeholder="Masukkan password lama..."
                                       class="cb-input !bg-white w-full px-4 py-2.5 pr-12 text-sm font-semibold @error('password_lama') !border-rose-500 @enderror">
                                <button type="button"
                                        onclick="togglePw('password_lama', this)"
                                        aria-label="Tampilkan atau sembunyikan password"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#7A6B5E] hover:text-[#EC6907] transition cursor-pointer">
                                    <svg class="w-5 h-5 icon-eye" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg class="w-5 h-5 icon-eye-off hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                            @error('password_lama')
                                <span class="text-rose-600 text-xs font-bold mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                    Password Baru <span class="text-[#EC6907]">*</span>
                                </label>
                                <div class="relative">
                                    <input type="password"
                                           id="password_baru"
                                           name="password"
                                           :disabled="!gantiPassword"
                                           :required="gantiPassword"
                                           minlength="6"
                                           placeholder="Minimal 6 karakter..."
                                           class="cb-input !bg-white w-full px-4 py-2.5 pr-12 text-sm font-semibold @error('password') !border-rose-500 @enderror">
                                    <button type="button"
                                            onclick="togglePw('password_baru', this)"
                                            aria-label="Tampilkan atau sembunyikan password"
                                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#7A6B5E] hover:text-[#EC6907] transition cursor-pointer">
                                        <svg class="w-5 h-5 icon-eye" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg class="w-5 h-5 icon-eye-off hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <span class="text-rose-600 text-xs font-bold mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-extrabold uppercase tracking-wider text-[#5C4331] mb-1.5">
                                Konfirmasi Password Baru <span class="text-[#EC6907]">*</span>
                            </label>
                            <div class="relative">
                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       :disabled="!gantiPassword"
                                       :required="gantiPassword"
                                       minlength="6"
                                       placeholder="Ulangi password baru..."
                                       class="cb-input !bg-white w-full px-4 py-2.5 pr-12 text-sm font-semibold">
                                <button type="button"
                                        onclick="togglePw('password_confirmation', this)"
                                        aria-label="Tampilkan atau sembunyikan password"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#7A6B5E] hover:text-[#EC6907] transition cursor-pointer">
                                    <svg class="w-5 h-5 icon-eye" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg class="w-5 h-5 icon-eye-off hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-1" x-show="gantiPassword || emailDiubah" x-transition x-cloak>
                    <button type="submit"
                            class="cb-btn-orange w-full sm:w-auto font-extrabold py-3 px-6 text-xs sm:text-sm cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function togglePw(inputId, btn) {
            const input = document.getElementById(inputId);
            const eyeIcon = btn.querySelector('.icon-eye');
            const eyeOffIcon = btn.querySelector('.icon-eye-off');

            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon?.classList.add('hidden');
                eyeOffIcon?.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeIcon?.classList.remove('hidden');
                eyeOffIcon?.classList.add('hidden');
            }
        }
    </script>
@endpush
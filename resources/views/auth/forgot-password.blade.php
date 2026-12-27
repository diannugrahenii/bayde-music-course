<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password Staf - Bayde Music Course</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Montserrat', sans-serif; } </style>
</head>
<body class="bg-[#FAFAFA] min-h-screen flex items-center justify-center font-montserrat p-4 sm:p-6">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl p-6 sm:p-10 border border-slate-200/60 flex flex-col items-center">

        <div class="flex flex-col items-center justify-center mb-6 text-center">
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/logo-hitam.png') }}" alt="Logo Bayde" class="h-10 sm:h-12 object-contain mb-2">
            </a>
            <h1 class="text-base font-extrabold text-slate-900">Lupa Password Staf</h1>
            <p class="text-xs text-slate-600 mt-1">Masukkan email staf yang terdaftar untuk menerima tautan reset password.</p>
        </div>

        @if(session('status'))
            <div class="mb-4 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold w-full">
                ✓ {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs w-full space-y-1">
                @foreach ($errors->all() as $error)
                    <p>⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('staf.password.email') }}" method="POST" class="w-full space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Email Staf</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan Email Terdaftar..."
                       required
                       autofocus
                       class="w-full bg-slate-50 border border-slate-300 rounded-2xl px-4 py-3 sm:px-5 sm:py-3.5 text-sm sm:text-base text-slate-800 focus:outline-none focus:border-[#EC6907] focus:ring-2 focus:ring-[#EC6907]/20 transition shadow-xs">
            </div>

            <button type="submit" class="w-full bg-[#EC6907] hover:bg-[#d55d06] text-white font-bold py-3.5 px-6 rounded-2xl transition shadow-lg shadow-[#EC6907]/25 text-sm sm:text-base mt-2 cursor-pointer">
                Kirim Link Reset Password
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:text-[#EC6907] transition">
                ← Kembali ke Halaman Login
            </a>
        </div>
    </div>
</body>
</html>
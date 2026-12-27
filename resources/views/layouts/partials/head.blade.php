<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#EC6907">

<title>@hasSection('title')@yield('title') - @endif Bayde Music Course</title>

{{-- Favicon standar (MIME image/jpeg, tanpa rel="shortcut icon" usang) --}}
<link rel="icon" type="image/jpeg" href="{{ asset('images/bayde-logo.jpg') }}">
<link rel="apple-touch-icon" href="{{ asset('images/bayde-logo.jpg') }}">

{{-- Google Fonts: Montserrat variable (bobot 300–900 + italic) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

{{-- Aset utama via Vite (Tailwind CDN dihapus agar tidak bentrok) --}}
@vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
    html, body {
        margin: 0;
        padding: 0;
        scroll-behavior: smooth;
    }
    body, input, button, select, textarea {
        font-family: 'Montserrat', sans-serif;
    }
    [x-cloak] {
        display: none !important;
    }
    .modern-scroll::-webkit-scrollbar { height: 6px; width: 6px; }
    .modern-scroll::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 9999px; }
    .modern-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    .modern-scroll::-webkit-scrollbar-thumb:hover { background: #EC6907; }
    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up { animation: fadeSlideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) both; }
    .delay-1 { animation-delay: 0.05s; }
    .delay-2 { animation-delay: 0.1s; }
    .delay-3 { animation-delay: 0.15s; }
</style>

@stack('styles')
@stack('head-scripts')
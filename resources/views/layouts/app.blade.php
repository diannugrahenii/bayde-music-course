<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
    <meta name="robots" content="noindex, nofollow">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="@yield('body_class', 'bg-[#FAFAFA]') min-h-screen text-slate-900 block lg:flex font-montserrat antialiased">

    @yield('navbar')

    <div class="flex-1 flex flex-col min-w-0 w-full overflow-x-clip min-h-screen pb-16 lg:pb-10">
        @include('header')

        <main class="relative z-0 flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
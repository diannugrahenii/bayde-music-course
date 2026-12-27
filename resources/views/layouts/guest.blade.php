<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body class="@yield('body_class', 'bg-[#F9F7F4] min-h-[100dvh] flex items-center justify-center p-4 sm:p-8 lg:p-12 text-[#23150B]')">

    @yield('content')

    @stack('scripts')
</body>
</html>
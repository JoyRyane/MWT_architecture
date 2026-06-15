<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>@yield('title', 'My Laravel Site')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>

    {{-- Include header --}}
    @include('layout.header')

    {{-- Main content --}}
    <main>
        @yield('content')
    </main>

    {{-- Include footer --}}
    @include('layout.footer')

</body>
</html>

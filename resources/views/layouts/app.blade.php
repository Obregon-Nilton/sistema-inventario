<!-- views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/sidebar.js'])
</head>
<body>
    @include('partials.header')

    <div class="layout">
        @include('partials.sidebar')
        <main>
            @yield('content')
        </main>
    </div>

    @include('partials.footer')
    <div id="toast" class="toast"></div>

    @yield('scripts')
</body>
</html>

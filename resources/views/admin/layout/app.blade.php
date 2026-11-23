<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') | HMI Cabang Purwokerto</title>

    <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
    @if (request()->routeIs('admin.kepengurusan.departemen.*'))
    <link rel="stylesheet" href="{{ asset('css/admin/departemen.css') }}">
    @endif
    @if (request()->routeIs('admin.kepengurusan.pengurus.*'))
    <link rel="stylesheet" href="{{ asset('css/admin/pengurus.css') }}">
    @endif
    @stack('styles')
</head>

<body>
    <div class="admin-layout">
        @include('admin.layout.sidebar')

        <div class="admin-main">
            @include('admin.layout.header')

            <main class="admin-content">
                @yield('content')
            </main>

            <footer class="admin-footer">
                <span>HMI Cabang Purwokerto Digital Hub</span>
                <span>Sistem Administrasi Digital</span>
            </footer>
        </div>
    </div>

    <script src="{{ asset('js/admin/admin.js') }}"></script>
    @stack('scripts')
</body>

</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'HMI Cabang Purwokerto')</title>

    <meta name="description"
        content="@yield('meta_description', 'Website HMI Cabang Purwokerto Digital Hub')">

    {{-- CSS Utama --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/organization.css') }}">
    <link rel="stylesheet" href="{{ asset('css/commissariats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/event.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kahmi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
    <link rel="stylesheet" href="{{ asset('css/join-hmi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">

    {{-- CSS Halaman Tentang --}}
    <link rel="stylesheet" href="{{ asset('css/tentang/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/sejarah.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/timeline.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/visimisi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/statistik.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/identitas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/arahgerak.css') }}">

    {{-- CSS Halaman Komisariat --}}
    <link rel="stylesheet" href="{{ asset('css/komisariat/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/komisariat/direktori.css') }}">
    <link rel="stylesheet" href="{{ asset('css/komisariat/sinergi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/komisariat/peta.css') }}">


    {{-- CSS Halaman Kahmi --}}
    <link rel="stylesheet" href="{{ asset('css/kahmi/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kahmi/tentang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kahmi/jejaring.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kahmi/direktori.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kahmi/bergabung.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/kahmi/detail-profil.css') }}"> --}}

    {{-- CSS Halaman Berita --}}
    <link rel="stylesheet" href="{{ asset('css/berita/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/berita/terbaru.css') }}">

    {{-- CSS Halaman Galeri --}}
    <link rel="stylesheet" href="{{ asset('css/galeri/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/galeri/dokumentasi.css') }}">

    {{-- CSS Halaman Event --}}
    <link rel="stylesheet" href="{{ asset('css/agenda/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/agenda/mendatang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/agenda/kalender.css') }}">
    <link rel="stylesheet" href="{{ asset('css/agenda/arsip.css') }}">

    {{-- CSS Halaman Kontak --}}
    <link rel="stylesheet" href="{{ asset('css/kontak/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kontak/informasi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kontak/formulir.css') }}">

    {{-- CSS Halaman Pendaftaran --}}
    <link rel="stylesheet" href="{{ asset('css/pendaftaran/formulir.css') }}">

    {{-- CSS Halaman Struktur Organisasi --}}
    <link rel="stylesheet" href="{{ asset('css/struktur-organisasi.css') }}">


    @stack('styles')
</head>

<body>

    {{-- Header global untuk seluruh halaman --}}
    @include('components.Home.Header')

    <main class="page-fade-in">
        @yield('content')
    </main>

    {{-- Footer global untuk seluruh halaman --}}
    @include('components.home.footer')

    {{-- JavaScript --}}
    <script src="{{ asset('js/header.js') }}" defer></script>
    <script src="{{ asset('js/animations.js') }}" defer></script>
    <script src="{{ asset('js/galeri.js') }}" defer></script>
    <script src="{{ asset('js/agenda.js') }}" defer></script>
    <script src="{{ asset('js/agenda-calendar.js') }}" defer></script>
    <script src="{{ asset('js/agenda-archive.js') }}" defer></script>
    <script src="{{ asset('js/scroll-reveal.js') }}" defer></script>

    @stack('scripts')

</body>

</html>

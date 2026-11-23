@extends('layouts.app')

@section('title', 'Beranda | HMI Cabang Purwokerto Digital Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/values.css') }}">
    <link rel="stylesheet" href="{{ asset('css/statistics.css') }}">
    <link rel="stylesheet" href="{{ asset('css/leadership.css') }}">
    <link rel="stylesheet" href="{{ asset('css/commissariats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/events.css') }}">
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partners.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/organization.css') }}">
@endpush

@section('content')

    {{-- 1. Header dan navigasi --}}
    {{-- @include('components.home.header') --}}

    <main id="beranda">

        {{-- 2. Hero --}}
        @include('components.home.hero')

        {{-- 3. Tentang Kami --}}
        @include('components.home.about')

        {{-- 4. Organisasi --}}
        @include('components.home.organization')

        {{-- 5. Visi, Misi, dan Nilai Dasar --}}
        {{-- @include('components.home.values') }}

        {{-- 6. Statistik organisasi --}}
        @include('components.home.statistics')

        {{-- 7. Struktur organisasi --}}
        {{-- @include('components.home.leadership') }}

        {{-- 8. Komisariat --}}
        @include('components.home.commissariats')

        {{-- 9. Agenda kegiatan --}}
        @include('components.home.event')

        {{-- 10. Berita terbaru --}}
        @include('components.home.news')

        {{-- 11. Galeri --}}
        @include('components.home.gallery')

        {{-- 12. Mitra --}}
        {{-- @include('components.home.partners') --}}

        {{-- 13. Kahmi --}}
        @include('components.home.kahmi')

        {{-- 14. Bergabung --}}
        @include('components.home.join-hmi')

    </main>

    {{-- 13. Footer --}}
    {{-- @include('components.home.footer') --}}

@endsection

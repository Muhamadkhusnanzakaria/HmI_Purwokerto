@extends('layouts.app')

@section('title', 'Tentang Kami | HMI Cabang Purwokerto')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tentang/hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/sejarah.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/timeline.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/visimisi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/statistik.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/identitas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang/arahgerak.css') }}">
@endpush

@section('content')

    @include('components.tentang.Hero')

    @include('components.tentang.sejarah')

    @include('components.tentang.timeline')

    @include('components.tentang.visimisi')

    @include('components.tentang.statistik')

    @include('components.tentang.identitas')

    @include('components.tentang.arahgerak')

    {{-- Footer yang sama dengan halaman Beranda
    @include('components.home.footer')--}}

@endsection

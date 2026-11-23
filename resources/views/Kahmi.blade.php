@extends('layouts.app')

@section('title', 'KAHMI | HMI Cabang Purwokerto')

@section('meta_description', 'Profil dan jejaring alumni KAHMI Cabang Purwokerto.')

@section('content')

    {{-- Hero KAHMI --}}
    @include('components.kahmi.hero')

    {{-- Tentang KAHMI --}}
    @include('components.kahmi.tentang')

    {{-- Jejaring KAHMI --}}
    @include('components.kahmi.jejaring')

    {{-- Direktori KAHMI --}}
    @include('components.kahmi.direktori')

    {{-- Detail Profil KAHMI --}}
    {{-- @include('components.kahmi.detail-profil') --}}

    {{-- Bergabung dengan KAHMI --}}
    @include('components.kahmi.bergabung')

@endsection

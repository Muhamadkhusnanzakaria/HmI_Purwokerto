@extends('layouts.app')

@section('title', 'Berita & Informasi | HMI Cabang Purwokerto')

@section('content')

    @include('components.berita.hero')

    {{-- Daftar berita akan ditambahkan pada tahap berikutnya --}}
    @include('components.berita.terbaru')


@endsection

@extends('layouts.app')

@section('title', 'Komisariat | HMI Cabang Purwokerto')

@section('meta_description', 'Direktori komisariat HMI Cabang Purwokerto.')

@section('content')

    {{-- Hero --}}
    @include('components.komisariat.hero')

    {{-- Direktori --}}
    @include('components.komisariat.direktori')

    {{-- Sinergi Antar Komisariat --}}
    @include('components.komisariat.sinergi')

    {{-- 4. Peta Sebaran --}}
    @include('components.komisariat.peta')


@endsection

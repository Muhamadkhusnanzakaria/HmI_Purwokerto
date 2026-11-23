@extends('layouts.app')

@section('title', 'Kontak | HMI Cabang Purwokerto')

@section('content')
    @include('components.kontak.hero')

    @include('components.kontak.informasi')

    @include('components.kontak.formulir')
@endsection

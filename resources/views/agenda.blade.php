@extends('layouts.app')

@section('title', 'Agenda Kegiatan | HMI Cabang Purwokerto')

@section('content')

    @include('components.agenda.hero')

    @include('components.agenda.mendatang')

    @include('components.agenda.kalender')

    @include('components.agenda.arsip')

@endsection

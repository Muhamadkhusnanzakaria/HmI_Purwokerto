@extends('admin.layout.app')

@section('title', 'Tambah Agenda')

@section('content')
    @php
        $commissariatAdmin = request()->routeIs('admin.commissariate.*');
        $routePrefix = $commissariatAdmin
            ? 'admin.commissariate.agenda.'
            : 'admin.agenda.';

        $formAction = route($routePrefix . 'store');
    @endphp

    @include('admin.agenda._form')
@endsection

@extends('admin.layout.app')

@section('title', 'Edit Agenda')

@section('content')
    @php
        $commissariatAdmin = request()->routeIs('admin.commissariate.*');
        $routePrefix = $commissariatAdmin
            ? 'admin.commissariate.agenda.'
            : 'admin.agenda.';

        $formAction = route($routePrefix . 'update', $event);
    @endphp

    @include('admin.agenda._form')
@endsection

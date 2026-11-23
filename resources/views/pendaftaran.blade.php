@extends('layouts.app')

@section('title', 'Pendaftaran Kader | HMI Cabang Purwokerto')

@section('content')
    <section class="registration-page-hero">
        <div class="registration-container">
            <span class="registration-eyebrow">JOIN OUR MOVEMENT</span>
            <h1>Pendaftaran Calon Kader HMI</h1>
            <p>
                Lengkapi data diri dan informasi pendidikan untuk memulai
                proses pendaftaran sebagai calon kader Himpunan Mahasiswa Islam.
            </p>
        </div>
    </section>

    @include('components.pendaftaran.formulir')
@endsection

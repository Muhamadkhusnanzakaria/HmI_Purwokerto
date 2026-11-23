
@extends('admin.layout.app')

@section('content')
<div class="news-page">
    <div class="news-page-header">
        <div>
            <h1>Dashboard Admin Komisariat</h1>
            <p>
                Selamat datang di panel pengelolaan
                {{ $commissariate->name }}.
            </p>
        </div>
    </div>

    <div class="news-card" style="padding: 24px; margin-bottom: 24px;">
        <h2>{{ $commissariate->name }}</h2>

        <p>
            <strong>Perguruan Tinggi:</strong>
            {{ $commissariate->university ?: 'Belum diisi' }}
        </p>

        <p>
            <strong>Fakultas:</strong>
            {{ $commissariate->faculty ?: 'Belum diisi' }}
        </p>

        <p>
            {{ $commissariate->description ?: 'Belum ada deskripsi komisariat.' }}
        </p>
    </div>

    <div class="news-page-header">
        <div>
            <h2>Ringkasan Konten</h2>
            <p>Statistik konten komisariat yang dapat diidentifikasi berdasarkan organisasinya.</p>
        </div>
    </div>

    <div class="news-form-grid">
        <div class="news-card" style="padding: 20px;">
            <p>Berita</p>
            <h2>{{ $stats['berita'] }}</h2>
        </div>

        <div class="news-card" style="padding: 20px;">
            <p>Agenda</p>
            <h2>{{ $stats['agenda'] }}</h2>
        </div>

        <div class="news-card" style="padding: 20px;">
            <p>Galeri</p>
            <h2>{{ $stats['galeri'] }}</h2>
        </div>
    </div>
</div>
@endsection

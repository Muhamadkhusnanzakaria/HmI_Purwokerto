@extends('admin.layout.app')

@section('title', 'Detail Pesan Kontak')

@section('content')
<div class="admin-page-header">
    <div>
        <h1>Detail Pesan Kontak</h1>
        <p>Baca pesan dan perbarui status tindak lanjut.</p>
    </div>

    <a
        href="{{ route('admin.pesan-kontak.index') }}"
        class="admin-button admin-button-secondary"
    >
        Kembali ke Daftar
    </a>
</div>

@if (session('success'))
    <div class="admin-alert">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="admin-alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="admin-card">
    <div class="detail-grid">
        <div class="detail-item">
            <span>Nama Pengirim</span>
            <strong>{{ $pesanKontak->nama }}</strong>
        </div>

        <div class="detail-item">
            <span>Email</span>
            <strong>
                <a href="mailto:{{ $pesanKontak->email }}">
                    {{ $pesanKontak->email }}
                </a>
            </strong>
        </div>

        <div class="detail-item">
            <span>WhatsApp</span>
            <strong>{{ $pesanKontak->whatsapp ?: '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Waktu Pengiriman</span>
            <strong>
                {{ $pesanKontak->created_at?->format('d M Y, H:i') ?? '-' }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Status Saat Ini</span>
            <strong>
                {{ [
                    'baru' => 'Belum Dibaca',
                    'dibaca' => 'Sudah Dibaca',
                    'ditindaklanjuti' => 'Ditindaklanjuti',
                ][$pesanKontak->status] ?? $pesanKontak->status }}
            </strong>
        </div>
    </div>

    <hr>

    <div class="message-content">
        <h3>Isi Pesan</h3>

        <div class="message-body">{{ $pesanKontak->pesan }}</div>
    </div>

    <hr>

    <form
        method="POST"
        action="{{ route('admin.pesan-kontak.update-status', $pesanKontak) }}"
        class="verification-form"
    >
        @csrf
        @method('PUT')

        <label for="status">Ubah Status Pesan</label>

        <select name="status" id="status" required>
            <option value="baru" @selected($pesanKontak->status === 'baru')>
                Belum Dibaca
            </option>

            <option value="dibaca" @selected($pesanKontak->status === 'dibaca')>
                Sudah Dibaca
            </option>

            <option
                value="ditindaklanjuti"
                @selected($pesanKontak->status === 'ditindaklanjuti')
            >
                Ditindaklanjuti
            </option>
        </select>

        <button type="submit" class="admin-button">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection

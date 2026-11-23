@extends('layouts.app')

@section('title', 'Struktur Organisasi | HMI Cabang Purwokerto')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/struktur-organisasi.css') }}">
@endpush

@section('content')

<main class="org-page">

    {{-- HERO --}}
    <section class="org-hero">
        <div class="org-container">
            <div class="org-breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <span>Struktur Organisasi</span>
            </div>

            <span class="org-eyebrow">HMI CABANG PURWOKERTO</span>

            <h1>Struktur Organisasi</h1>

            <p class="org-hero-description">
                Mengenal susunan kepengurusan, pengurus inti, serta departemen
                yang menjalankan roda organisasi Himpunan Mahasiswa Islam
                Cabang Purwokerto.
            </p>

            @if ($period)
                <div class="org-period-label">
                    <span class="org-status-dot"></span>
                    Periode {{ $period->name }}
                </div>
            @endif
        </div>
    </section>

    {{-- KONTEN UTAMA --}}
    <section class="org-content">
        <div class="org-container">

            @if (!$period)
                <div class="org-empty-state">
                    <div class="org-empty-icon">◎</div>
                    <h2>Struktur Organisasi Belum Tersedia</h2>
                    <p>
                        Data struktur organisasi belum tersedia untuk ditampilkan.
                        Silakan kunjungi kembali halaman ini nanti.
                    </p>
                </div>
            @else

                {{-- PENGURUS INTI --}}
                <div class="org-section-heading">
                    <span class="org-section-number">01</span>
                    <div>
                        <span class="org-section-kicker">KEPEMIMPINAN</span>
                        <h2>Pengurus Inti</h2>
                        <p>Penggerak utama organisasi dalam satu periode kepengurusan.</p>
                    </div>
                </div>

                <div class="org-leadership">

                    {{-- KETUA UMUM --}}
                    @if ($chairperson)
                        <article class="org-person-card org-chairperson">
                            <div class="org-person-photo">
                                @if ($chairperson->photo)
                                    <img
                                        src="{{ asset('storage/' . $chairperson->photo->path) }}"
                                        alt="{{ $chairperson->photo->alt_text ?: $chairperson->name }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="org-photo-placeholder">
                                        {{ mb_strtoupper(mb_substr($chairperson->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="org-person-info">
                                <span class="org-position-label">Ketua Umum</span>
                                <h3>{{ $chairperson->name }}</h3>

                                @if ($chairperson->biography)
                                    <p>{{ $chairperson->biography }}</p>
                                @endif
                            </div>
                        </article>
                    @endif

                    <div class="org-supporting-leaders">

                        {{-- SEKRETARIS UMUM --}}
                        @if ($secretary)
                            <article class="org-person-card org-secondary-leader">
                                <div class="org-person-photo">
                                    @if ($secretary->photo)
                                        <img
                                            src="{{ asset('storage/' . $secretary->photo->path) }}"
                                            alt="{{ $secretary->photo->alt_text ?: $secretary->name }}"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="org-photo-placeholder">
                                            {{ mb_strtoupper(mb_substr($secretary->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>

                                <div class="org-person-info">
                                    <span class="org-position-label">Sekretaris Umum</span>
                                    <h3>{{ $secretary->name }}</h3>

                                    @if ($secretary->biography)
                                        <p>{{ $secretary->biography }}</p>
                                    @endif
                                </div>
                            </article>
                        @endif

                        {{-- BENDAHARA UMUM --}}
                        @if ($treasurer)
                            <article class="org-person-card org-secondary-leader">
                                <div class="org-person-photo">
                                    @if ($treasurer->photo)
                                        <img
                                            src="{{ asset('storage/' . $treasurer->photo->path) }}"
                                            alt="{{ $treasurer->photo->alt_text ?: $treasurer->name }}"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="org-photo-placeholder">
                                            {{ mb_strtoupper(mb_substr($treasurer->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>

                                <div class="org-person-info">
                                    <span class="org-position-label">Bendahara Umum</span>
                                    <h3>{{ $treasurer->name }}</h3>

                                    @if ($treasurer->biography)
                                        <p>{{ $treasurer->biography }}</p>
                                    @endif
                                </div>
                            </article>
                        @endif

                    </div>
                </div>

                {{-- DEPARTEMEN --}}
                <div class="org-departments-section">

                    <div class="org-section-heading">
                        <span class="org-section-number">02</span>
                        <div>
                            <span class="org-section-kicker">BIDANG KERJA</span>
                            <h2>Departemen Organisasi</h2>
                            <p>
                                Pilih departemen untuk melihat anggota yang
                                tergabung di dalamnya.
                            </p>
                        </div>
                    </div>

                    @if ($departments->isEmpty())
                        <div class="org-empty-state org-empty-compact">
                            <h3>Belum Ada Departemen</h3>
                            <p>
                                Departemen untuk periode ini belum memiliki
                                anggota yang terdaftar.
                            </p>
                        </div>
                    @else
                        <div class="org-department-grid">

                            @foreach ($departments as $department)
                                <article class="org-department-card">

                                    <button
                                        type="button"
                                        class="org-department-toggle"
                                        id="department-button-{{ $department->id }}"
                                        aria-expanded="false"
                                        aria-controls="department-panel-{{ $department->id }}"
                                    >
                                        <span class="org-department-index">
                                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>

                                        <span class="org-department-main">
                                            <span class="org-department-caption">
                                                DEPARTEMEN
                                            </span>

                                            <span class="org-department-name">
                                                {{ $department->name }}
                                            </span>

                                            <span class="org-department-count">
                                                {{ $department->members->count() }}
                                                anggota
                                            </span>
                                        </span>

                                        <span class="org-department-arrow" aria-hidden="true">
                                            +
                                        </span>
                                    </button>

                                    <div
                                        class="org-department-panel"
                                        id="department-panel-{{ $department->id }}"
                                        role="region"
                                        aria-labelledby="department-button-{{ $department->id }}"
                                        hidden
                                    >
                                        @if ($department->description)
                                            <p class="org-department-description">
                                                {{ $department->description }}
                                            </p>
                                        @endif

                                        <div class="org-member-list">
                                            @forelse ($department->members as $member)
                                                <div class="org-member-item">

                                                    <div class="org-member-photo">
                                                        @if ($member->photo)
                                                            <img
                                                                src="{{ asset('storage/' . $member->photo->path) }}"
                                                                alt="{{ $member->photo->alt_text ?: $member->name }}"
                                                                loading="lazy"
                                                            >
                                                        @else
                                                            <span>
                                                                {{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <div class="org-member-info">
                                                        <h4>{{ $member->name }}</h4>
                                                        <span>Anggota</span>

                                                        @if ($member->biography)
                                                            <p>{{ $member->biography }}</p>
                                                        @endif
                                                    </div>

                                                </div>
                                            @empty
                                                <p class="org-no-members">
                                                    Belum ada anggota di departemen ini.
                                                </p>
                                            @endforelse
                                        </div>
                                    </div>

                                </article>
                            @endforeach

                        </div>
                    @endif
                </div>

            @endif

        </div>
    </section>

</main>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.org-department-toggle');

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            const panelId = this.getAttribute('aria-controls');
            const panel = document.getElementById(panelId);
            const isExpanded = this.getAttribute('aria-expanded') === 'true';

            this.setAttribute('aria-expanded', String(!isExpanded));
            panel.hidden = isExpanded;

            const arrow = this.querySelector('.org-department-arrow');

            if (arrow) {
                arrow.textContent = isExpanded ? '+' : '−';
            }
        });
    });
});
</script>
@endpush

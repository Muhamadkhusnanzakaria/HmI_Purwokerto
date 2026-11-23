@extends('admin.layout.app')

@section('title', 'Edit Anggota Pengurus')

@section('content')
<div class="news-page">

    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Edit Anggota Pengurus</h2>
            <p>Perbarui informasi anggota pengurus di bawah ini.</p>
        </div>

        <a href="{{ route('admin.kepengurusan.pengurus.index') }}"
           class="admin-button admin-button-secondary">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="news-alert news-alert-error">
            <span>!</span>
            <div>
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <section class="news-card">
        <div class="news-card-header">
            <h3>Informasi Anggota</h3>
        </div>

        <form
            action="{{ route('admin.kepengurusan.pengurus.update', $pengurus) }}"
            method="POST"
            enctype="multipart/form-data"
            class="period-form"
        >
            @csrf
            @method('PUT')

            <div class="period-form-grid">

                {{-- PERIODE KEPENGURUSAN --}}
                <div class="news-form-group period-form-full">
                    <label for="leadership_period_id">
                        Periode Kepengurusan <span>*</span>
                    </label>

                    <select
                        name="leadership_period_id"
                        id="leadership_period_id"
                        required
                    >
                        <option value="">-- Pilih Periode --</option>

                        @foreach ($periods as $periode)
                            <option
                                value="{{ $periode->id }}"
                                {{ old('leadership_period_id', $pengurus->leadership_period_id) == $periode->id ? 'selected' : '' }}
                            >
                                {{ $periode->name }}
                                — {{ $periode->organization->name ?? 'Organisasi tidak diketahui' }}
                                ({{ ucfirst($periode->status) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- DEPARTEMEN --}}
                <div class="news-form-group period-form-full">
                    <label for="leadership_department_id">Departemen</label>

                    <select
                        name="leadership_department_id"
                        id="leadership_department_id"
                    >
                        <option value="">-- Tanpa Departemen --</option>

                        @foreach ($departments as $department)
                            <option
                                value="{{ $department->id }}"
                                data-period="{{ $department->leadership_period_id }}"
                                {{ old('leadership_department_id', $pengurus->leadership_department_id) == $department->id ? 'selected' : '' }}
                            >
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>

                    <small>
                        Pilih departemen jika anggota merupakan bagian dari departemen.
                        Jabatan Ketua Umum, Sekretaris Umum, dan Bendahara Umum dapat dibiarkan tanpa departemen.
                    </small>
                </div>

                {{-- NAMA --}}
                <div class="news-form-group">
                    <label for="name">Nama Lengkap <span>*</span></label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $pengurus->name) }}"
                        maxlength="150"
                        required
                    >
                </div>

                {{-- JABATAN --}}
                <div class="news-form-group">
                    <label for="position">Jabatan <span>*</span></label>

                    <input
                        type="text"
                        name="position"
                        id="position"
                        value="{{ old('position', $pengurus->position) }}"
                        maxlength="150"
                        required
                    >

                    <small>
                        Untuk anggota departemen, gunakan jabatan "Anggota".
                        Nama departemen dipilih melalui kolom Departemen.
                    </small>
                </div>

                {{-- NIM --}}
                <div class="news-form-group">
                    <label for="student_id">NIM</label>

                    <input
                        type="text"
                        name="student_id"
                        id="student_id"
                        value="{{ old('student_id', $pengurus->student_id) }}"
                        maxlength="50"
                    >
                </div>

                {{-- URUTAN --}}
                <div class="news-form-group">
                    <label for="sort_order">Urutan Tampil</label>

                    <input
                        type="number"
                        name="sort_order"
                        id="sort_order"
                        value="{{ old('sort_order', $pengurus->sort_order ?? 0) }}"
                        min="0"
                        max="9999"
                    >
                </div>

                {{-- BIOGRAFI --}}
                <div class="news-form-group period-form-full">
                    <label for="biography">Biografi Singkat</label>

                    <textarea
                        name="biography"
                        id="biography"
                        rows="5"
                        maxlength="5000"
                    >{{ old('biography', $pengurus->biography) }}</textarea>
                </div>

                {{-- FOTO SAAT INI --}}
                <div class="news-form-group period-form-full">
                    <label>Foto Saat Ini</label>

                    @if ($pengurus->photo)
                        <div class="member-photo-preview-wrapper">
                            <img
                                src="{{ asset('storage/' . $pengurus->photo->path) }}"
                                alt="{{ $pengurus->photo->alt_text ?: $pengurus->name }}"
                                class="member-photo-preview"
                            >
                        </div>
                    @else
                        <p>Belum ada foto yang diunggah.</p>
                    @endif
                </div>

                {{-- FOTO BARU --}}
                <div class="news-form-group period-form-full">
                    <label for="photo">Ganti Foto</label>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small>
                        Kosongkan jika tidak ingin mengganti foto.
                        Format JPG, JPEG, PNG, atau WEBP, maksimal 5 MB.
                    </small>

                    <div class="member-photo-preview-wrapper" id="previewWrapper" hidden>
                        <p>Pratinjau foto baru:</p>

                        <img
                            src=""
                            id="photoPreview"
                            alt="Pratinjau foto baru"
                            class="member-photo-preview"
                        >
                    </div>
                </div>

            </div>

            <div class="period-form-actions">
                <a
                    href="{{ route('admin.kepengurusan.pengurus.index') }}"
                    class="admin-button admin-button-secondary"
                >
                    Batal
                </a>

                <button type="submit" class="admin-button admin-button-primary">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const periodSelect = document.getElementById('leadership_period_id');
    const departmentSelect = document.getElementById('leadership_department_id');

    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    const previewWrapper = document.getElementById('previewWrapper');

    // Tampilkan departemen yang sesuai dengan periode terpilih.
    function filterDepartments() {
        const selectedPeriod = periodSelect.value;

        Array.from(departmentSelect.options).forEach(function (option) {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            option.hidden = option.dataset.period !== selectedPeriod;
        });

        const selectedOption =
            departmentSelect.options[departmentSelect.selectedIndex];

        if (
            selectedOption &&
            selectedOption.value &&
            selectedOption.dataset.period !== selectedPeriod
        ) {
            departmentSelect.value = '';
        }
    }

    periodSelect.addEventListener('change', filterDepartments);

    // Jalankan saat halaman pertama kali dibuka.
    filterDepartments();

    // Pratinjau foto baru.
    photoInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            photoPreview.src = '';
            previewWrapper.hidden = true;
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Pilih foto berformat JPG, JPEG, PNG, atau WEBP.');
            this.value = '';
            photoPreview.src = '';
            previewWrapper.hidden = true;
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran foto maksimal 5 MB.');
            this.value = '';
            photoPreview.src = '';
            previewWrapper.hidden = true;
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            photoPreview.src = event.target.result;
            previewWrapper.hidden = false;
        };

        reader.readAsDataURL(file);
    });
});
</script>
@endpush

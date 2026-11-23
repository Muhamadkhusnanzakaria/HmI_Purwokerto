@extends('admin.layout.app')

@section('title', 'Tambah Anggota Pengurus')

@section('content')
<div class="news-page">

    <div class="news-page-header">
        <div class="news-page-heading">
            <h2>Tambah Anggota Pengurus</h2>
            <p>Masukkan informasi anggota ke dalam periode kepengurusan yang sesuai.</p>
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
            action="{{ route('admin.kepengurusan.pengurus.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="period-form"
        >
            @csrf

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
                                {{ old('leadership_period_id') == $periode->id ? 'selected' : '' }}
                            >
                                {{ $periode->name }}
                                — {{ $periode->organization->name ?? 'Organisasi tidak diketahui' }}
                                ({{ ucfirst($periode->status) }})
                            </option>
                        @endforeach
                    </select>

                    @if ($periods->isEmpty())
                        <small>
                            Belum ada periode kepengurusan.
                            Tambahkan periode terlebih dahulu.
                        </small>
                    @endif
                </div>

                {{-- DEPARTEMEN --}}
                <div class="news-form-group period-form-full">
                    <label for="leadership_department_id">
                        Departemen
                    </label>

                    <select
                        name="leadership_department_id"
                        id="leadership_department_id"
                    >
                        <option value="">-- Tanpa Departemen --</option>

                        @foreach ($departments as $department)
                            <option
                                value="{{ $department->id }}"
                                data-period="{{ $department->leadership_period_id }}"
                                {{ old('leadership_department_id') == $department->id ? 'selected' : '' }}
                            >
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>

                    <small>
                        Pilih departemen jika anggota merupakan bagian dari departemen.
                        Ketua Umum, Sekretaris Umum, dan Bendahara Umum dapat dibiarkan tanpa departemen.
                    </small>
                </div>

                {{-- NAMA --}}
                <div class="news-form-group">
                    <label for="name">Nama Lengkap <span>*</span></label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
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
                        value="{{ old('position') }}"
                        placeholder="Contoh: Ketua Umum atau Anggota"
                        maxlength="150"
                        required
                    >

                    <small>
                        Untuk anggota departemen, gunakan jabatan "Anggota".
                        Nama departemennya dipilih pada kolom Departemen.
                    </small>
                </div>

                {{-- NIM --}}
                <div class="news-form-group">
                    <label for="student_id">NIM</label>

                    <input
                        type="text"
                        name="student_id"
                        id="student_id"
                        value="{{ old('student_id') }}"
                        placeholder="Masukkan NIM jika relevan"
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
                        value="{{ old('sort_order', 0) }}"
                        min="0"
                        max="9999"
                    >

                    <small>
                        Angka lebih kecil ditampilkan lebih dahulu.
                    </small>
                </div>

                {{-- BIOGRAFI --}}
                <div class="news-form-group period-form-full">
                    <label for="biography">Biografi Singkat</label>

                    <textarea
                        name="biography"
                        id="biography"
                        rows="5"
                        maxlength="5000"
                        placeholder="Tuliskan profil atau deskripsi singkat anggota..."
                    >{{ old('biography') }}</textarea>
                </div>

                {{-- FOTO --}}
                <div class="news-form-group period-form-full">
                    <label for="photo">Foto Pengurus</label>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small>
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                    </small>

                    <div class="member-photo-preview-wrapper" id="previewWrapper" hidden>
                        <img
                            src=""
                            id="photoPreview"
                            alt="Pratinjau foto pengurus"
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
                    Simpan Pengurus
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

    // Tampilkan departemen sesuai periode yang dipilih.
    function filterDepartments() {
        const selectedPeriod = periodSelect.value;
        const selectedDepartment = departmentSelect.value;

        Array.from(departmentSelect.options).forEach(function (option) {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const belongsToPeriod = option.dataset.period === selectedPeriod;

            option.hidden = !belongsToPeriod;
        });

        const selectedOption = departmentSelect.options[departmentSelect.selectedIndex];

        if (
            selectedOption &&
            selectedOption.value &&
            selectedOption.dataset.period !== selectedPeriod
        ) {
            departmentSelect.value = '';
        }
    }

    periodSelect.addEventListener('change', filterDepartments);

    filterDepartments();

    // Pratinjau foto sebelum disimpan.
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

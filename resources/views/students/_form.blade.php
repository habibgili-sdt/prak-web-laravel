<div class="mb-3">
    <label for="nim" class="form-label">NIM</label>
    <input type="text" id="nim" name="nim"
           value="{{ old('nim', $student->nim ?? '') }}"
           class="form-control @error('nim') is-invalid @enderror">
    @error('nim')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $student->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email (boleh kosong)</label>
    <input type="email" id="email" name="email"
           value="{{ old('email', $student->email ?? '') }}"
           class="form-control @error('email') is-invalid @enderror">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="program_study_id" class="form-label">Program Studi</label>
    <select id="program_study_id" name="program_study_id"
            class="form-select
                   @error('program_study_id') is-invalid @enderror">
        <option value="">-- Pilih Program Studi --</option>
        @foreach ($programStudies as $prodi)
            <option value="{{ $prodi->id }}"
                    @selected(old('program_study_id',
                             $student->program_study_id ?? '') == $prodi->id)>
                {{ $prodi->name }}
            </option>
        @endforeach
    </select>
    @error('program_study_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="angkatan" class="form-label">Angkatan</label>
    <input type="number" id="angkatan" name="angkatan"
           value="{{ old('angkatan', $student->angkatan ?? '') }}"
           class="form-control @error('angkatan') is-invalid @enderror">
    @error('angkatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

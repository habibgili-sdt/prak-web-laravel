<x-layout title="Tambah Mahasiswa">
    <h1 class="h3 mb-3">Tambah Mahasiswa</h1>

    <form action="{{ route('students.store') }}" method="POST" novalidate>
        @csrf
        @include('students._form')

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('students.index') }}"
           class="btn btn-secondary">Batal</a>
    </form>
</x-layout>

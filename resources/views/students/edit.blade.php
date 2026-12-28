<x-layout title="Edit Mahasiswa">
    <h1 class="h3 mb-3">Edit Mahasiswa: {{ $student->name }}</h1>

    <form action="{{ route('students.update', $student) }}"
          method="POST" novalidate>
        @csrf
        @method('PUT')
        @include('students._form')

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>
        <a href="{{ route('students.index') }}"
           class="btn btn-secondary">Batal</a>
    </form>
</x-layout>

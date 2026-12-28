<x-layout title="Kelola Mahasiswa">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Kelola Data Mahasiswa</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            + Tambah Mahasiswa
        </a>
    </div>

<table class="table table-striped table-bordered align-middle">
    <thead class="table-primary">
        <tr>
            <th>No</th><th>NIM</th><th>Nama</th>
            <th>Program Studi</th><th>Angkatan</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($students as $student)
            <tr>
                <td>{{ $students->firstItem() + $loop->index }}</td>
                <td>{{ $student->nim }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->programStudy->name }}</td>
                <td>{{ $student->angkatan }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('students.edit', $student) }}"
                       class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('students.destroy', $student) }}" method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">
                    Belum ada data mahasiswa.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

    {{ $students->links() }}
</x-layout>


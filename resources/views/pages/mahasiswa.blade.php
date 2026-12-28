<x-layout title="Mahasiswa">
    <h1 class="mb-3">Daftar Mahasiswa</h1>

    <div class="mb-3">
        @foreach ($prodi as $p)
            <span class="badge text-bg-primary me-1">
                {{ $p->name }}: {{ $p->students_count }} mahasiswa
            </span>
        @endforeach
    </div>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>No</th><th>NIM</th><th>Nama</th>
                <th>Program Studi</th><th>Angkatan</th><th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->name }}</td>
                    <td>{{ $mhs->programStudy->name }}</td>
                    <td>{{ $mhs->angkatan }}</td>
                    <td>{{ $mhs->email ?? '-' }}</td>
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
</x-layout>

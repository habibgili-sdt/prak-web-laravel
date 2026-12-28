<x-layout title="Kegiatan">
    <h1 class="mb-3">Daftar Kegiatan</h1>

    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kegiatan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['tanggal'] }}</td>
                    <td>
                        @if ($item['status'] === 'Selesai')
                            <span class="badge text-bg-success">Selesai</span>
                        @else
                            <span class="badge text-bg-warning">Akan datang</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data kegiatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layout>

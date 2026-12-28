<x-buku.layout title="Tentang Kami - PustakaNusa">
    <div class="card shadow-sm border-0 p-4">
        <h3 class="fw-bold mb-3">Tentang {{ $info['nama'] }}</h3>
        <p class="text-muted">{{ $info['deskripsi'] }}</p>
        <hr>
        <ul class="list-unstyled mb-3">
            <li class="mb-2"><strong>Alamat:</strong> {{ $info['alamat'] }}</li>
            <li class="mb-2"><strong>Email:</strong> {{ $info['email'] }}</li>
            <li class="mb-2"><strong>Jam Operasional:</strong> {{ $info['jam_buka'] }}</li>
        </ul>

        <div>
            @if ($info['buka_sekarang'])
                <div class="alert alert-success d-inline-block mb-0 py-2 px-3">
                    Status Layanan: <strong>Sedang Buka</strong>
                </div>
            @else
                <div class="alert alert-danger d-inline-block mb-0 py-2 px-3">
                    Status Layanan: <strong>Tutup</strong>
                </div>
            @endif
        </div>
    </div>
</x-buku.layout>

<x-buku.layout title="Beranda - PustakaNusa">
    <div class="hero-banner p-5 mb-4 shadow-sm">
        <h1 class="display-6 fw-bold">Selamat Datang di PustakaNusa</h1>
        <p class="lead mb-3">Temukan koleksi buku pilihan dari berbagai genre untuk menambah wawasan Anda.</p>
        <a href="{{ route('buku.katalog') }}" class="btn btn-light fw-semibold text-primary">Lihat Semua Katalog</a>
    </div>

    <h4 class="fw-bold mb-3">Rekomendasi Buku Pilihan</h4>
    <div class="row g-4">
        @forelse ($rekomendasi as $buku)
            <div class="col-md-4">
                <x-buku.card 
                    :judul="$buku['judul']"
                    :penulis="$buku['penulis']"
                    :sinopsis="$buku['sinopsis']"
                    :status="$buku['status']"
                />
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">Belum ada rekomendasi buku saat ini.</div>
            </div>
        @endforelse
    </div>
</x-buku.layout>

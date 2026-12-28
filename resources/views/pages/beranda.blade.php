<x-layout title="Beranda">
    <section class="hero p-5 mb-4 rounded-3">
        <h1 class="display-5 fw-bold">Selamat Datang di DataKita</h1>
        <p class="lead">Contoh aplikasi informasi sederhana dengan Laravel.</p>
        <a href="{{ route('tentang') }}" class="btn btn-light btn-lg">
            Pelajari Aplikasi
        </a>
    </section>

    <div class="row g-4">
        @foreach ($menu as $item)
            <x-card :judul="$item['judul']"
                    :teks="$item['teks']"
                    :link="route($item['route'])" />
        @endforeach
    </div>
</x-layout>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('buku.beranda') }}">PustakaNusa</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="{{ route('buku.beranda') }}" 
                       @class(['nav-link', 'active fw-bold text-warning' => request()->routeIs('buku.beranda')])>
                       Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('buku.katalog') }}" 
                       @class(['nav-link', 'active fw-bold text-warning' => request()->routeIs('buku.katalog')])>
                       Katalog Buku
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('buku.tentang') }}" 
                       @class(['nav-link', 'active fw-bold text-warning' => request()->routeIs('buku.tentang')])>
                       Tentang Kami
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

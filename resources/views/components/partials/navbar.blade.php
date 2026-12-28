<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">DataKita PLAI</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
        data-bs-target="#menuUtama" aria-controls="menuUtama"
        aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuUtama">
      <div class="navbar-nav ms-auto">
        <a @class(['nav-link', 'active' => request()->routeIs('beranda')])
           href="{{ route('beranda') }}">Beranda</a>
        <a @class(['nav-link', 'active' => request()->routeIs('tentang')])
           href="{{ route('tentang') }}">Tentang</a>
        <a @class(['nav-link', 'active' => request()->routeIs('mahasiswa')])
           href="{{ route('mahasiswa') }}">Mahasiswa</a>
        <a @class(['nav-link', 'active' => request()->routeIs('kontak')])
           href="{{ route('kontak') }}">Kontak</a>
        <a @class(['nav-link', 'active' => request()->routeIs('students.*')])
           href="{{ route('students.index') }}">Kelola Data</a>
        <a @class(['nav-link', 'active' => request()->routeIs('kegiatan')])
           href="{{ route('kegiatan') }}">Kegiatan</a>
      </div>
    </div>
  </div>
</nav>

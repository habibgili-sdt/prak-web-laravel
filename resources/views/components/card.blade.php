@props(['judul', 'teks', 'link' => '#'])

<div class="col-md-4">
    <div class="card card-menu h-100">
        <div class="card-body">
            <h5 class="card-title">{{ $judul }}</h5>
            <p class="card-text">{{ $teks }}</p>
            <a href="{{ $link }}" class="btn btn-primary">Buka</a>
        </div>
    </div>
</div>

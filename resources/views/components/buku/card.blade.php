@props(['judul', 'penulis', 'sinopsis', 'status'])

<div class="card h-100 shadow-sm border-0">
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h5 class="card-title fw-bold mb-0">{{ $judul }}</h5>
            @if($status === 'Tersedia')
                <span class="badge bg-success">{{ $status }}</span>
            @else
                <span class="badge bg-secondary">{{ $status }}</span>
            @endif
        </div>
        <h6 class="card-subtitle mb-3 text-muted small">Penulis: {{ $penulis }}</h6>
        <p class="card-text text-secondary flex-grow-1">{{ $sinopsis }}</p>
    </div>
</div>

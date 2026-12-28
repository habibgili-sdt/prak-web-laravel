<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PustakaNusa - Katalog Buku' }}</title>
    
    {{-- Memanggil CSS lokal dari public/assets/css/ --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

    @include('partials.buku.navbar')

    <main class="container my-4 flex-grow-1">
        {{ $slot }}
    </main>

    @include('partials.buku.footer')

    {{-- Memanggil JS lokal dari public/assets/js/ --}}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

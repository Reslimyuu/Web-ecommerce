<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row g-4">
        <!-- Gambar Produk -->
        <div class="col-md-6">
            <div class="card shadow-sm rounded-4">
                <img src="{{ $product->image ?? 'https://via.placeholder.com/500x400' }}" 
                     class="card-img-top img-fluid rounded-top" alt="{{ $product->name }}">
            </div>
        </div>

        <!-- Detail Produk -->
        <div class="col-md-6">
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <p class="text-muted mb-2">{{ $product->category ?? 'Kategori' }} | {{ $product->genre ?? 'Genre' }}</p>
            <h4 class="text-success mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>
            
            @if($product->stock > 0)
                <span class="badge bg-success mb-3">{{ $product->stock }} Tersedia</span>
            @else
                <span class="badge bg-danger mb-3">Habis</span>
            @endif

            <p>{{ $product->description ?? 'Deskripsi panjang produk di sini...' }}</p>

            <div class="d-flex gap-2 mt-3">
                <a href="#" class="btn btn-primary btn-lg">Beli Sekarang</a>
                <a href="#" class="btn btn-outline-secondary btn-lg">Tambah ke Keranjang</a>
            </div>
        </div>
    </div>

    <!-- Ulasan Pembeli -->
    <div class="mt-5">
        <h4>Ulasan Pembeli</h4>
        <div class="list-group">
            <div class="list-group-item">
                <strong>Andi</strong> <span class="text-warning">★★★★★</span>
                <p>Produk sesuai gambar, kualitas oke!</p>
            </div>
            <div class="list-group-item">
                <strong>Sari</strong> <span class="text-warning">★★★★☆</span>
                <p>Pengiriman cepat, packing rapi.</p>
            </div>
            <div class="list-group-item text-muted">
                Belum ada ulasan lain.
            </div>
        </div>
    </div>

    <!-- Rekomendasi Produk -->
    <div class="mt-5">
        <h4>Rekomendasi Produk Lain</h4>
        <div class="row g-3">
            @foreach($relatedProducts ?? [] as $related)
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card h-100 shadow-sm rounded-4">
                    <img src="{{ $related->image ?? 'https://via.placeholder.com/300x200' }}" 
                         class="card-img-top" alt="{{ $related->name }}">
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title fw-bold">{{ $related->name }}</h6>
                        <p class="text-success mb-2">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                        <a href="{{ route('products.show', $related->id) }}" class="btn btn-primary mt-auto btn-sm">Lihat</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
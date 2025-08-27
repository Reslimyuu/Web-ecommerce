<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .product-card {
      transition: transform 0.2s;
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .price {
      color: #0c4786;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <h1 class="text-center mb-5" style="color: #0d4f96ff;">Daftar Produk</h1>
    <div class="text-end mb-4">
      <a href="{{ url('/') }}" class="btn" style="background-color: #0c4786ff; color: white; border: none;">Kembali Ke Home</a>
    </div>

    <div class="row g-4">
      @forelse($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="card product-card h-100">
            <!-- Jika ingin gambar produk, bisa tambahkan <img> di sini -->
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">{{ $product->name }}</h5>
              <p class="card-text flex-grow-1">{{ $product->description }}</p>
              <p class="price mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
              @if($product->stock > 0)
                <span class="badge bg-success mb-3">{{ $product->stock }} Tersedia</span>
              @else
                <span class="badge bg-danger mb-3">Habis</span>
              @endif
              <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary mt-auto">Beli Sekarang</a>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center text-muted">
          Belom Ada Produk Tersedia
        </div>
      @endforelse
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

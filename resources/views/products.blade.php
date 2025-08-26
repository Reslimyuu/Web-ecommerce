<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="mb-4 text-center" style="color: #0d4f96ff;">Daftar Produk</h1>
        <div class="text-end mb-3">
            <a href="{{ url('/') }}" class="btn" style="background-color: #0c4786ff; color: white; border: none">Kembali Ke Home</a>
        </div>

        <div class="card shadow-sm rounded-4">
            <div class="card-body">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>Id</th>
                            <th>Nama Produk</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td class="fw-bold">{{ $product->name}}</td>
                            <td>{{ $product->description}}</td>
                            <td class="text-success fw-semibold">Rp {{ number_format($product->price, 0, ',', '.')}}</td>
                            <td>
                                @if($product->stock >0)
                                     <span class="badge bg-success"> {{ $product->stock}} Tersedia</span>
                                @else
                                     <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belom Ada Product Tersedia</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
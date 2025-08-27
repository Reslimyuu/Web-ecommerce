<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ecommerce Landing Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=1">

</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">E-Shop</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#products">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1 class="display-4 fw-bold">Belanja Mudah, Cepat, & Aman</h1>
      <p class="lead">Temukan produk terbaik dengan harga terjangkau hanya di E-Shop</p>
      <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-3">Mulai Belanja</a>
    </div>
  </section>

  <!-- Fitur -->
  <section id="features" class="py-5">
    <div class="container text-center">
      <h2 class="mb-4">Kenapa Pilih Kami?</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-icon mb-3">🚚</div>
          <h5>Pengiriman Cepat</h5>
          <p>Pesanan dikirim dengan cepat dan aman sampai tujuan.</p>
        </div>
        <div class="col-md-4">
          <div class="feature-icon mb-3">💳</div>
          <h5>Pembayaran Aman</h5>
          <p>Didukung berbagai metode pembayaran terpercaya.</p>
        </div>
        <div class="col-md-4">
          <div class="feature-icon mb-3">⭐</div>
          <h5>Produk Berkualitas</h5>
          <p>Kami hanya menyediakan produk dengan kualitas terbaik.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Products -->
  <section id="products" class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4">Produk Unggulan</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card product-card">
            <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f" class="card-img-top" alt="Produk 1">
            <div class="card-body text-center">
              <h5 class="card-title">Produk A</h5>
              <p class="card-text">Rp150.000</p>
              <a href="#" class="btn btn-primary">Beli Sekarang</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card product-card">
            <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f" class="card-img-top" alt="Produk 2">
            <div class="card-body text-center">
              <h5 class="card-title">Produk B</h5>
              <p class="card-text">Rp250.000</p>
              <a href="#" class="btn btn-primary">Beli Sekarang</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card product-card">
            <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f" class="card-img-top" alt="Produk 3">
            <div class="card-body text-center">
              <h5 class="card-title">Produk C</h5>
              <p class="card-text">Rp350.000</p>
              <a href="#" class="btn btn-primary">Beli Sekarang</a>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        <a href="{{ route('products.index') }}" class="btn btn-outline-dark">Lihat Semua Produk</a>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="py-5">
    <div class="container text-center">
      <h2 class="mb-4">Hubungi Kami</h2>
      <p>Email: support@eshop.com | Telp: +62 812 3456 7890</p>
    </div>
  </section>

  <!-- Footer -->
  <footer class="text-center">
    <p>&copy; 2025 E-Shop. All Rights Reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Konversi Mata Uang - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/logo.svg" alt="Logo" width="48" height="48" class="me-2">
      <div>
        <strong>KonversiID</strong><br><small class="text-muted">Convert your Rupiah</small>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="konversi.php">Konversi</a></li>
        <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="hero py-5 text-white">
  <div class="container">
    <h1 class="display-6">Aplikasi Konversi Mata Uang</h1>
    <p class="lead">Hitung konversi dari Rupiah (Rp) ke mata uang asing. Masukkan jumlah Rupiah, pilih mata uang tujuan, dan masukkan nilai kurs manual.</p>
    <a class="btn btn-primary" href="konversi.php">Mulai Konversi</a>
  </div>
</header>

<main class="container my-5">
  <div class="row">
    <div class="col-md-8">
      <h3>Cara Penggunaan</h3>
      <ol>
        <li>Masukkan jumlah uang dalam Rupiah (contoh: 1500000)</li>
        <li>Pilih mata uang tujuan (USD, EUR, JPY, GBP, SGD, AUD)</li>
        <li>Masukkan nilai kurs (nilai 1 unit mata uang tujuan dalam Rupiah), misalnya USD = 15000</li>
        <li>Klik "Hitung" — hasil akan tampil dan semua input akan ditampilkan kembali.</li>
      </ol>
    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Fitur</h5>
          <ul>
            <li>Bootstrap responsive layout</li>
            <li>Form input validasi sederhana</li>
            <li>Tampilan hasil + ringkasan input</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</main>

<footer class="text-center py-4 bg-light">
  <small>© 2025 KonversiID - Dibuat untuk Soal Praktik</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

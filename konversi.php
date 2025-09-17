<?php
// konversi.php - menangani form konversi
$errors = [];
$result = null;
$input = [
  'rupiah' => '',
  'currency' => 'USD',
  'rate' => ''
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // ambil dan bersihkan input
  $input['rupiah'] = isset($_POST['rupiah']) ? trim($_POST['rupiah']) : '';
  $input['currency'] = isset($_POST['currency']) ? $_POST['currency'] : 'USD';
  $input['rate'] = isset($_POST['rate']) ? trim($_POST['rate']) : '';

  // validasi
  if ($input['rupiah'] === '' || !is_numeric(str_replace(',', '', $input['rupiah']))) {
    $errors[] = 'Jumlah Rupiah harus diisi dan berupa angka.';
  }
  if ($input['rate'] === '' || !is_numeric(str_replace(',', '', $input['rate']))) {
    $errors[] = 'Nilai kurs harus diisi dan berupa angka.';
  }

  if (empty($errors)) {
    // ubah format angka (izinkan pemisah koma atau titik)
    $rupiah = floatval(str_replace(',', '', $input['rupiah']));
    $rate = floatval(str_replace(',', '', $input['rate']));
    if ($rate == 0) {
      $errors[] = 'Nilai kurs tidak boleh 0.';
    } else {
      $converted = $rupiah / $rate;
      $result = [
        'converted' => $converted,
        'formatted' => number_format($converted, 4),
        'rupiah' => number_format($rupiah, 0, ',', '.'),
        'rate' => number_format($rate, 2, ',', '.')
      ];
    }
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Konversi Mata Uang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/logo.svg" alt="Logo" width="40" height="40" class="me-2">
      <strong>KonversiID</strong>
    </a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="konversi.php">Konversi</a></li>
        <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-5">
  <div class="row">
    <div class="col-md-7">
      <h3>Form Konversi</h3>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" class="card p-3 shadow-sm">
        <div class="mb-3">
          <label for="rupiah" class="form-label">Jumlah uang (Rp)</label>
          <input type="text" id="rupiah" name="rupiah" class="form-control" placeholder="Contoh: 1500000" value="<?= htmlspecialchars($input['rupiah']) ?>">
          <div class="form-text">Masukkan angka tanpa simbol, pemisah ribuan diperbolehkan.</div>
        </div>

        <div class="mb-3">
          <label for="currency" class="form-label">Mata uang tujuan</label>
          <select id="currency" name="currency" class="form-select">
            <?php
            $opts = ['USD'=>'Dollar AS (USD)','EUR'=>'Euro (EUR)','JPY'=>'Yen Jepang (JPY)','GBP'=>'Pound Sterling (GBP)','SGD'=>'Dollar Singapura (SGD)','AUD'=>'Dollar Australia (AUD)'];
            foreach ($opts as $k=>$v) {
              $sel = ($input['currency']==$k) ? 'selected' : '';
              echo "<option value=\"$k\" $sel>$v</option>";
            }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="rate" class="form-label">Nilai kurs (Rp per 1 unit mata uang tujuan)</label>
          <input type="text" id="rate" name="rate" class="form-control" placeholder="Contoh: 15000" value="<?= htmlspecialchars($input['rate']) ?>">
          <div class="form-text">Masukkan nilai kurs manual (misal USD = 15000).</div>
        </div>

        <button class="btn btn-primary" type="submit">Hitung</button>
      </form>
    </div>
    <div class="col-md-5">
      <h3>Hasil</h3>
      <div class="card p-3 shadow-sm">
        <?php if ($result): ?>
          <p><strong>Jumlah Rupiah:</strong> Rp <?= $result['rupiah'] ?></p>
          <p><strong>Mata Uang Tujuan:</strong> <?= htmlspecialchars($input['currency']) ?></p>
          <p><strong>Nilai Kurs:</strong> Rp <?= $result['rate'] ?> per 1 <?= htmlspecialchars($input['currency']) ?></p>
          <hr>
          <h4>Hasil Konversi: <?= htmlspecialchars($input['currency']) ?> <?= $result['formatted'] ?></h4>
          <p class="text-muted small">Rumus: jumlah rupiah ÷ nilai kurs</p>
        <?php else: ?>
          <p class="text-muted">Hasil akan ditampilkan di sini setelah Anda mengisi form dan menekan tombol Hitung.</p>
        <?php endif; ?>
      </div>

      <hr>
      <h5>Ringkasan Input</h5>
      <ul class="list-group">
        <li class="list-group-item">Jumlah Rupiah: <?= htmlspecialchars($input['rupiah']) ?: '-' ?></li>
        <li class="list-group-item">Mata Uang Tujuan: <?= htmlspecialchars($input['currency']) ?: '-' ?></li>
        <li class="list-group-item">Nilai Kurs: <?= htmlspecialchars($input['rate']) ?: '-' ?></li>
      </ul>
    </div>
  </div>
</main>

<footer class="text-center py-4 bg-light">
  <small>© 2025 KonversiID</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - Toko Tanaman Hias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🪴 Toko Tanaman Hias</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link active" href="katalog.php">Katalog</a></li>
                <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <h2 class="fw-bold mb-4 border-bottom pb-2">Semua Koleksi Tanaman</h2>
    <div class="row g-4">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM tanaman");
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 shadow-sm">
                <img src="<?= $row['gambar_url'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="...">
                <div class="card-body">
                    <span class="badge bg-success mb-2"><?= $row['kategori'] ?></span>
                    <h5 class="card-title fw-bold"><?= $row['nama_tanaman'] ?></h5>
                    <h6 class="text-success fw-bold mb-3">Rp <?= number_format($row['harga'], 0, ',', '.') ?></h6>
                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-success w-100">Beli Sekarang</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Tanaman Hias - Beranda</title>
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
                <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="katalog.php">Katalog</a></li>
                <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="admin.php">Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid bg-success text-white py-5 text-center">
    <h1 class="display-4 fw-bold">Selamat Datang di Toko Tanaman Hias</h1>
    <p class="lead">Hijaukan sudut ruanganmu dengan koleksi tanaman hias premium kami.</p>
    <a href="katalog.php" class="btn btn-light btn-lg mt-3 text-success fw-bold">Lihat Semua Produk</a>
</div>

<div class="container mt-5 mb-5">
    <h3 class="text-center mb-4">✨ Produk Unggulan ✨</h3>
    <div class="row g-4 justify-content-center">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM tanaman ORDER BY id DESC LIMIT 3");
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <div class="col-md-4 col-sm-6">
            <div class="card h-100 shadow-sm border-0">
                <img src="<?= $row['gambar_url'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Gambar Tanaman">
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold"><?= $row['nama_tanaman'] ?></h5>
                    <p class="text-success fw-bold">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-outline-success btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
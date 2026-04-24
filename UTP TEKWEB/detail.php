<?php 
include 'koneksi.php'; 
if (!isset($_GET['id'])) { header("Location: katalog.php"); exit; }

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tanaman WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail - <?= $data['nama_tanaman'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🪴 Toko Tanaman Hias</a>
        <a href="katalog.php" class="btn btn-outline-light btn-sm">Kembali ke Katalog</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row p-4 bg-white shadow-sm rounded">
        <div class="col-md-5">
            <img src="<?= $data['gambar_url'] ?>" class="img-fluid rounded" style="width:100%; object-fit:cover;" alt="...">
        </div>
        <div class="col-md-7 mt-3 mt-md-0">
            <span class="badge bg-success mb-2"><?= $data['kategori'] ?></span>
            <h1 class="fw-bold"><?= $data['nama_tanaman'] ?></h1>
            <h3 class="text-success fw-bold my-3">Rp <?= number_format($data['harga'], 0, ',', '.') ?></h3>
            <p class="text-muted" style="white-space: pre-line;"><?= $data['deskripsi'] ?></p>
            <button class="btn btn-success btn-lg mt-4 w-100">Masukkan ke Keranjang</button>
        </div>
    </div>
</div>

</body>
</html>
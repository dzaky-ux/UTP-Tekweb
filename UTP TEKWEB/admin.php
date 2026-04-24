<?php
include 'koneksi.php';

// PROSES CREATE
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_POST['gambar'];
    
    $sql = "INSERT INTO tanaman (nama_tanaman, kategori, harga, deskripsi, gambar_url) 
            VALUES ('$nama', '$kategori', '$harga', '$deskripsi', '$gambar')";
    mysqli_query($conn, $sql);
    header("Location: admin.php"); 
}

// PROSES DELETE
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tanaman WHERE id='$id'");
    header("Location: admin.php");
}

// PROSES UPDATE
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $harga_baru = $_POST['harga'];
    mysqli_query($conn, "UPDATE tanaman SET harga='$harga_baru' WHERE id='$id'");
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Toko Tanaman Hias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">⚙️ Admin Panel - Toko Tanaman Hias</a>
        <a href="index.php" class="btn btn-sm btn-outline-light">Kembali ke Web</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0 fw-bold">Kelola Data Produk</h4>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Produk</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="10%">Foto</th>
                            <th width="25%">Nama Tanaman</th>
                            <th width="15%">Kategori</th>
                            <th width="25%">Harga (Edit Langsung)</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM tanaman ORDER BY id DESC");
                        while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><img src="<?= $row['gambar_url'] ?>" style="width: 50px; height: 50px; object-fit:cover;" class="rounded" alt="img"></td>
                            <td><?= $row['nama_tanaman'] ?></td>
                            <td><span class="badge bg-secondary"><?= $row['kategori'] ?></span></td>
                            <td>
                                <form action="" method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="number" name="harga" value="<?= $row['harga'] ?>" class="form-control form-control-sm">
                                    <button type="submit" name="edit" class="btn btn-sm btn-warning">Save</button>
                                </form>
                            </td>
                            <td>
                                <a href="admin.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger w-100" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Tambah Produk Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="" method="POST">
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Nama Tanaman</label>
                  <input type="text" name="nama" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Kategori</label>
                  <select name="kategori" class="form-select">
                      <option value="Indoor">Indoor</option>
                      <option value="Outdoor">Outdoor</option>
                      <option value="Sukulen">Sukulen</option>
                      <option value="Aksesoris">Aksesoris/Pot</option>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label">Harga (Angka saja)</label>
                  <input type="number" name="harga" class="form-control" required>
              </div>
              <div class="mb-3">
                  <label class="form-label">Deskripsi Produk</label>
                  <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
              </div>
              <div class="mb-3">
                  <label class="form-label">URL Link Gambar</label>
                  <input type="text" name="gambar" class="form-control" placeholder="https://..." required>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" name="tambah" class="btn btn-success">Simpan Produk</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
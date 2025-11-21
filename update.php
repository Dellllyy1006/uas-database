<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM kampus WHERE id_kampus=$id")
);

if(isset($_POST['submit'])){
    $nama = $_POST['nama_kampus'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi,
    "UPDATE kampus SET nama_kampus='$nama', alamat='$alamat' WHERE id_kampus=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Kampus</title>
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f5f6fa;
        }
        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h3 {
            font-weight: 600;
        }
    </style>
</head>

<body class="p-4">

<div class="container mt-4" style="max-width: 600px;">
    <div class="card p-4">

        <h3 class="mb-3 text-warning">✏️ Edit Data Kampus</h3>
        <p class="text-secondary" style="margin-top:-10px;">Perbarui data kampus dengan benar.</p>
        <hr>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Kampus</label>
                <input type="text" name="nama_kampus" class="form-control"
                value="<?= $data['nama_kampus'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control"
                value="<?= $data['alamat'] ?>" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-warning" name="submit">Update</button>
            </div>

        </form>

    </div>
</div>

</body>
</html>

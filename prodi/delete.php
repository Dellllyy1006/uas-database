<?php
include "../koneksi.php";

if (!isset($_GET['id']) || $_GET['id'] == "") {
    die("ID tidak ditemukan!");
}

$id = $_GET['id'];

// Ambil data prodi untuk ditampilkan di konfirmasi
$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT prodi.*, kampus.nama_kampus 
                            FROM prodi 
                            JOIN kampus ON kampus.id_kampus = prodi.id_kampus
                            WHERE id_prodi = $id")
);

if (!$data) {
    die("Data prodi tidak ditemukan!");
}

// Jika user menekan tombol "Hapus"
if (isset($_POST['hapus'])) {

    mysqli_query($koneksi, "DELETE FROM prodi WHERE id_prodi=$id");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="p-4 bg-light">

<div class="container col-md-6">

    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h4 class="m-0">Konfirmasi Hapus Prodi</h4>
        </div>

        <div class="card-body">
            <p><strong>Yakin ingin menghapus prodi ini?</strong></p>

            <ul>
                <li><b>Nama Prodi:</b> <?= $data['nama_prodi'] ?></li>
                <li><b>Kampus:</b> <?= $data['nama_kampus'] ?></li>
            </ul>

            <form method="POST">
                <button name="hapus" class="btn btn-danger w-100 mb-2">
                    Hapus Sekarang
                </button>

                <a href="index.php" class="btn btn-secondary w-100">
                    Batal
                </a>
            </form>
        </div>
    </div>

</div>

</body>
</html>

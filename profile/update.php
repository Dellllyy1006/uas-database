<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, 
        "SELECT * FROM profile_mahasiswa WHERE id_profile=$id"
    )
);

if(isset($_POST['submit'])){
    $nama = $_POST['nama_mahasiswa'];
    $nim = $_POST['nim'];
    $alamat = $_POST['alamat_mahasiswa'];
    $id_prodi = $_POST['id_prodi'];

    mysqli_query($koneksi,
    "UPDATE profile_mahasiswa SET 
        nama_mahasiswa='$nama',
        nim='$nim',
        alamat_mahasiswa='$alamat',
        id_prodi='$id_prodi'
     WHERE id_profile=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<style>
    body {
        background: #f2f6fc;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }
    h3 {
        font-weight: bold;
    }
</style>

</head>
<body class="p-4">

<div class="container mt-4" style="max-width: 700px;">

    <div class="card p-4">
        <h3 class="mb-3 text-center text-primary">Edit Profil Mahasiswa</h3>
        <hr>

        <form method="POST">

            <label class="fw-semibold mb-1">Pilih Prodi</label>
            <select name="id_prodi" class="form-select mb-3">
                <?php
                $prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
                while($p = mysqli_fetch_assoc($prodi)){
                    $selected = ($p['id_prodi'] == $data['id_prodi']) ? "selected" : "";
                    echo "<option value='$p[id_prodi]' $selected>$p[nama_prodi]</option>";
                }
                ?>
            </select>

            <label class="fw-semibold mb-1">Nama Mahasiswa</label>
            <input type="text" name="nama_mahasiswa" class="form-control mb-3"
                   value="<?= $data['nama_mahasiswa'] ?>">

            <label class="fw-semibold mb-1">NIM</label>
            <input type="text" name="nim" class="form-control mb-3"
                   value="<?= $data['nim'] ?>">

            <label class="fw-semibold mb-1">Alamat</label>
            <textarea name="alamat_mahasiswa" class="form-control mb-3"
                      rows="3"><?= $data['alamat_mahasiswa'] ?></textarea>

            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary px-4">Kembali</a>
                <button class="btn btn-warning px-4" name="submit">Update</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>

<?php
include "../koneksi.php";

if(isset($_POST['submit'])){
    $nama = trim($_POST['nama_mahasiswa']);
    $nim = trim($_POST['nim']);
    $alamat = trim($_POST['alamat_mahasiswa']);
    $id_prodi = $_POST['id_prodi'];

    if($nama != "" && $nim != "" && $alamat != "" && $id_prodi != ""){
        mysqli_query($koneksi,
        "INSERT INTO profile_mahasiswa(id_prodi, nama_mahasiswa, nim, alamat_mahasiswa)
         VALUES('$id_prodi', '$nama', '$nim', '$alamat')");

        header("Location: index.php");
        exit;
    } else {
        $error = "Semua field wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light p-4">

<div class="container col-md-6">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="m-0">Tambah Profil Mahasiswa</h4>
        </div>

        <div class="card-body">

            <?php if(isset($error)) { ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST">

                <!-- Pilih Prodi -->
                <label class="fw-bold">Pilih Prodi</label>
                <select name="id_prodi" class="form-control mb-3" required>
                    <option value="">-- Pilih Prodi --</option>

                    <?php
                    // Ambil semua prodi
                    $prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
                    while($p = mysqli_fetch_assoc($prodi)){
                        echo "<option value='".$p['id_prodi']."'>".$p['nama_prodi']."</option>";
                    }
                    ?>
                </select>

                <!-- Nama -->
                <label class="fw-bold">Nama Mahasiswa</label>
                <input type="text" name="nama_mahasiswa"
                       class="form-control mb-3"
                       placeholder="Masukkan nama mahasiswa..." required>

                <!-- NIM -->
                <label class="fw-bold">NIM</label>
                <input type="text" name="nim"
                       class="form-control mb-3"
                       placeholder="Masukkan NIM..." required>

                <!-- Alamat -->
                <label class="fw-bold">Alamat</label>
                <textarea name="alamat_mahasiswa"
                          class="form-control mb-3"
                          placeholder="Masukkan alamat..." required></textarea>

                <button class="btn btn-success w-100" name="submit">
                    Simpan Profil
                </button>

            </form>

        </div>
    </div>

    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

</div>

</body>
</html>

<?php
include "../koneksi.php";

if(isset($_POST['submit'])){
    $id_kampus = $_POST['id_kampus'];
    $nama_prodi = trim($_POST['nama_prodi']);

    // Validasi sederhana
    if($id_kampus != "" && $nama_prodi != ""){
        mysqli_query($koneksi,
        "INSERT INTO prodi(id_kampus, nama_prodi)
         VALUES('$id_kampus', '$nama_prodi')");

        header("Location: index.php");
        exit;
    } else {
        $error = "Isi semua field!";
    }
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
        <div class="card-header bg-primary text-white">
            <h4 class="m-0">Tambah Prodi</h4>
        </div>

        <div class="card-body">

            <?php if(isset($error)) { ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <!-- Dropdown Kampus -->
                <label class="fw-bold">Pilih Kampus</label>
                <select name="id_kampus" class="form-control mb-3" required>
                    <option value="">-- Pilih Kampus --</option>

                    <?php
                    $kampus = mysqli_query($koneksi, "SELECT * FROM kampus");
                    while($k = mysqli_fetch_assoc($kampus)){
                        echo "<option value='".$k['id_kampus']."'>".$k['nama_kampus']."</option>";
                    }
                    ?>
                </select>

                <!-- Nama Prodi -->
                <label class="fw-bold">Nama Prodi</label>
                <input type="text" name="nama_prodi" 
                       class="form-control mb-3" 
                       placeholder="Masukkan nama prodi..." required>

                <!-- Tombol Simpan -->
                <button class="btn btn-success w-100" name="submit">
                    Simpan Prodi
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

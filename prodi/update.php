<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM prodi WHERE id_prodi=$id")
);

if(isset($_POST['submit'])){
    $id_kampus = $_POST['id_kampus'];
    $nama_prodi = trim($_POST['nama_prodi']);

    if($id_kampus != "" && $nama_prodi != ""){
        mysqli_query($koneksi,
        "UPDATE prodi SET id_kampus='$id_kampus', nama_prodi='$nama_prodi'
        WHERE id_prodi=$id");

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

<body class="p-4 bg-light">

<div class="container col-md-6">

    <div class="card shadow">
        <div class="card-header bg-warning text-white">
            <h4 class="m-0">Edit Prodi</h4>
        </div>

        <div class="card-body">

            <?php if(isset($error)) { ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <!-- Pilihan Kampus -->
                <label class="fw-bold">Pilih Kampus</label>
                <select name="id_kampus" class="form-control mb-3" required>
                    <?php
                    $kampus = mysqli_query($koneksi, "SELECT * FROM kampus");
                    while($k = mysqli_fetch_assoc($kampus)){
                        $selected = ($k['id_kampus'] == $data['id_kampus']) ? "selected" : "";
                        echo "<option value='".$k['id_kampus']."' $selected>".$k['nama_kampus']."</option>";
                    }
                    ?>
                </select>

                <!-- Nama Prodi -->
                <label class="fw-bold">Nama Prodi</label>
                <input type="text" name="nama_prodi"
                       class="form-control mb-3"
                       value="<?= $data['nama_prodi'] ?>"
                       placeholder="Masukkan nama prodi..."
                       required>

                <!-- Tombol Update -->
                <button class="btn btn-warning w-100" name="submit">
                    Update Prodi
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

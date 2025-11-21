<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="p-4 bg-light">

<?php include '../header.php'; ?>

<div class="container">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="m-0">Data Prodi</h4>
        </div>

        <div class="card-body">

            <a href="create.php" class="btn btn-success mb-3">+ Tambah Prodi</a>

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th width="60">ID</th>
                        <th>Nama Prodi</th>
                        <th>Nama Kampus</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = "
                        SELECT prodi.*, kampus.nama_kampus 
                        FROM prodi 
                        JOIN kampus ON prodi.id_kampus = kampus.id_kampus
                        ORDER BY prodi.id_prodi DESC
                    ";
                    $query = mysqli_query($koneksi, $sql);

                    while($d = mysqli_fetch_assoc($query)) {
                        echo "
                        <tr>
                            <td>".htmlspecialchars($d['id_prodi'])."</td>
                            <td>".htmlspecialchars($d['nama_prodi'])."</td>
                            <td>".htmlspecialchars($d['nama_kampus'])."</td>
                            <td>
                                <a href='update.php?id=".$d['id_prodi']."' 
                                   class='btn btn-warning btn-sm'>Edit</a>

                                <a href='delete.php?id=".$d['id_prodi']."' 
                                   class='btn btn-danger btn-sm'>
                                   Hapus
                                </a>
                            </td>
                        </tr>
                        ";
                    }
                    ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>

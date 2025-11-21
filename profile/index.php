<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet"
     href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
<?php include '../header.php'; ?>

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="m-0">Data Profile Mahasiswa</h4>
        </div>

        <div class="card-body">

            <a href="create.php" class="btn btn-primary mb-3">Tambah Profil</a>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-secondary">
                        <tr>
                            <th>ID</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Prodi</th>
                            <th>Alamat</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi,
                            "SELECT profile_mahasiswa.*, prodi.nama_prodi 
                             FROM profile_mahasiswa
                             JOIN prodi ON profile_mahasiswa.id_prodi = prodi.id_prodi"
                        );

                        while($d = mysqli_fetch_assoc($query)){
                            echo "
                            <tr>
                                <td>$d[id_profile]</td>
                                <td>$d[nama_mahasiswa]</td>
                                <td>$d[nim]</td>
                                <td>$d[nama_prodi]</td>
                                <td>$d[alamat_mahasiswa]</td>
                                <td>
                                    <a href='update.php?id=$d[id_profile]' 
                                       class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='delete.php?id=$d[id_profile]' 
                                       class='btn btn-danger btn-sm'>Hapus</a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>

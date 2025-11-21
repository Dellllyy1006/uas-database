<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kampus</title>

    <link rel="stylesheet"
     href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f5f6fa;
        }

        h2 {
            font-weight: 600;
            color: #2d3436;
        }

        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }

        .btn-primary {
            border-radius: 10px;
        }
    </style>
</head>

<body class="p-4">
<?php include 'header.php'; ?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📘 Data Kampus</h2>
        <a href="create.php" class="btn btn-primary px-3">+ Tambah Kampus</a>
    </div>

    <!-- CARD WRAPPER -->
    <div class="card p-3">

        <div class="table-responsive">
            <table class="table table-bordered table-hover mt-2 align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Nama Kampus</th>
                        <th>Alamat</th>
                        <th style="width: 160px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM kampus");
                    while($row = mysqli_fetch_assoc($query)){
                        echo "
                        <tr>
                            <td class='text-center'>$row[id_kampus]</td>
                            <td>$row[nama_kampus]</td>
                            <td>$row[alamat]</td>
                            <td class='text-center'>
                                <a href='update.php?id=$row[id_kampus]' class='btn btn-warning btn-sm'>Edit</a>
                                <a href='delete.php?id=$row[id_kampus]' onclick=\"return confirm('Yakin ingin menghapus?')\" class='btn btn-danger btn-sm'>Hapus</a>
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

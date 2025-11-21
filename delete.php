<?php
include "koneksi.php";

$id = $_GET['id'];

// Cek apakah ID valid
if (!isset($id)) {
    header("Location: index.php");
    exit;
}

mysqli_query($koneksi, "DELETE FROM kampus WHERE id_kampus=$id");

header("Location: index.php");
exit;
?>

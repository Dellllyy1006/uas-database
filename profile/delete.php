<?php
include "../koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

mysqli_query($koneksi, "DELETE FROM profile_mahasiswa WHERE id_profile = $id");

header("Location: index.php?status=deleted");
exit;
?>

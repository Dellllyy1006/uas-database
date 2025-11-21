<?php
$koneksi = mysqli_connect("localhost","root","","uas_database");

if(!$koneksi){
    die("Koneksi gagal: ".mysqli_connect_error());
}

$base_url = "http://localhost/Uas_database";
?>

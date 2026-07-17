<?php
$koneksi = mysqli_connect("localhost","root","","db_toko");

if(!$koneksi){
    die("Koneksi Gagal : ".mysqli_connect_error());
}
?>
<?php

$koneksi = mysqli_connect('localhost','root','','coba_lagi');
if (!$koneksi) {
    // menutup dan menampilkan erorr
    die("koneksi gagal: ") . mysqli_connect_errno();
}
?>
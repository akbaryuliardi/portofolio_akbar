<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "portfolio_akbar"
);

if(!$koneksi){
    die("Koneksi gagal");
}

?>
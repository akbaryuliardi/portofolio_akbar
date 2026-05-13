<?php

header('Content-Type: application/json');

include 'koneksi.php';

if (!$koneksi) {
    die(json_encode([
        "error" => "Koneksi database gagal"
    ]));
}

$sql = "SELECT * FROM journals ORDER BY id DESC";

$result = mysqli_query($koneksi, $sql);

if (!$result) {
    die(json_encode([
        "error" => mysqli_error($koneksi)
    ]));
}

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
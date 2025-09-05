<?php
include('../../konf/koneksi.php');

// ambil data dari parameter GET
$id     = $_GET['id'];

$query = mysqli_query(
    $koneksi,
    "DELETE FROM tb_mahasiswa WHERE ID='$id'"
);

header("Location: ../dist/index.php?page=data-mahasiswa");
?>
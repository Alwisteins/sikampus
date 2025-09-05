<?php
include('../../konf/koneksi.php');

// ambil data dari parameter GET
$nama     = $_GET['nama'];
$nim      = $_GET['nim'];
$jurusan  = $_GET['jurusan'];
$semester = $_GET['semester'];

$query = mysqli_query(
    $koneksi,
    "INSERT INTO tb_mahasiswa (nama, nim, jurusan, semester)
     VALUES ('$nama', '$nim', '$jurusan', '$semester')"
);

header("Location: ../dist/index.php?page=data-mahasiswa");
?>
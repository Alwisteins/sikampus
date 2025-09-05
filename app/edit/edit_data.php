<?php
include('../../konf/koneksi.php');

// ambil data dari parameter POST
$id        = $_POST['id'];
$nama      = $_POST['nama'];
$nim       = $_POST['nim'];
$jurusan   = $_POST['jurusan'];
$semester  = $_POST['semester'];
$foto_name = $_FILES['foto']['name'];
$tmp_name = $_FILES['foto']['tmp_name'];

echo "foto" . $foto_name;

move_uploaded_file($tmp_name,"../foto/".$foto_name);

$query = mysqli_query(
    $koneksi, 
    "UPDATE `tb_mahasiswa` SET `nama`='$nama',`nim`='$nim',`jurusan`='$jurusan',`semester`='$semester',`foto`='$foto_name' WHERE id='$id'"
);

header("Location: ../dist/index.php?page=data-mahasiswa");
?>
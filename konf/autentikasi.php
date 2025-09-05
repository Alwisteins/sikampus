<?php
session_start();
include('./koneksi.php');
$username = $_POST["username"];
$password = $_POST["password"];

$query = mysqli_query($koneksi, "SELECT * FROM tb_users WHERE username = '$username' AND password = '$password'");

if (mysqli_num_rows($query) > 0) {
   $result = mysqli_fetch_array($query); 
   $_SESSION["name"] = $result["nama"];
   $_SESSION["level"] = $result["level"];
   header("Location:../app");
} else if ($username == "" | $password == "") {
    header("Location:../index.php?error=2");
} else {
    header("Location:../index.php?error=1");
}

?>
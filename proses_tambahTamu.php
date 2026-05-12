<?php
require_once "koneksi.php";
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_ktp = mysqli_real_escape_string($conn, $_POST['no_ktp']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat)
    VALUES ('$nama', '$no_ktp', '$no_hp', '$alamat')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
        }
    }
?>
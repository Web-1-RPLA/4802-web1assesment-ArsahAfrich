<?php
require_once "koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM tamu ORDER BY nama");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
</head>

<body>
    <h2>Form Tambah Tamu</h2>
    <form action="proses_create_tamu.php" method="post">
        <label for="nama">Nama : </label><br>
            <input type="text" name="nama" id="" required><br><br>
        <label for="no_ktp">NIM : </label><br>
            <input type="text" name="no_ktp" id="" required><br><br>
        <label for="no_hp">Jurusan : </label><br>
            <input type="text" name="no_hp" id="" required><br><br>
        <label for="alamat">No Telpon : </label><br>
            <input type="text" name="alamat" id="" required><br><br>
        <br>

        
        <button type="submit" name="simpan">Simpan Tamu</button>
        <a href="tamu.php">Batal</a>
    </form>
</body>

</html>
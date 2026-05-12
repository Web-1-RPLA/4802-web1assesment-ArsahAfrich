<?php
require_once "koneksi.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> 4902 607062500038 ARSAH AFRICH MALIKI </title>
    <style>
        body {font-family: Arial, sans-serif; background-color: #f8f1e9; margin:0; padding:0;}
        header {background-color: #8B4513; color: white; padding: 25px 0; text-align:center;}
        nav {background-color: #343a40; overflow:hidden;}
        nav a {float:left; display:block; color:white; padding:14px 20px; text-decoration:none;}
        nav a:hover {background-color:#ddd; color:black;}
        .content {text-align:center; margin-top:60px; padding:20px;}
        footer {background-color:#343a40; color:white; padding:12px; text-align:center; position:fixed; bottom:0; width:100%;}
    </style>
    <script>
        function confirmationDelete(id) {
            if (confirm("Apakah anda yakin?")) {
                window.location.href = "delete_kamar.php?id=" + id;
            }
        }
    </script>
</head>
<body>
    <header><h1>Data Kamar</h1></header>
    <nav>
        <a href="index.php">Home</a>
        <a href="tambahKamar.php">Tambah Kamar</a>
    </nav>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $nomor = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $nomor++;
            ?>
                <tr>
                    <td><?= $nomor ?></td>
                    <td><?= $row['nomor_kamar'] ?></td>
                    <td><?= $row['tipe'] ?></td>
                    <td><?= $row['harga_malam'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><a href="edit_kamar.php?id=<?= $row['id'] ?>">Edit</a>|<a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Hapus</a></td>
                <?php } ?>
                </tr>
        </tbody>
</body>
</html>
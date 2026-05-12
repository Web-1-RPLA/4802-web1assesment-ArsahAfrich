<?php
require_once "koneksi.php";

if (isset($_GET['tamu'])){
    $tamu = $_GET['tamu'];
    

    $sql = "SELECT b.nama, b.nim, b.jurusan, b.no_telp
            FROM berita b
            INNER JOIN tamu k ON b.id_tamu = k.id
            WHERE LOWER(k.nama) = LOWER('$tamu')";
            
    $result = mysqli_query($conn, $sql);

    echo "<h1>Berita $tamu</h1>";


    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            echo "<h3>" . $row['judul'] . "</h3>";
            echo "<p>" . $row['isi'] . "</p>";
            echo "<hr>";
            echo "<a href='editberita.php?id=" . $row['id'] . "'>Edit</a> | ";
            echo "<a href='hapus.php?id=" . $row['id'] . "' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>";
        }
    } else {
        echo "<p>Belum ada berita pada kategori ini.</p>";
    }
}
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
                window.location.href = "delete_mahasiswa.php?id=" + id;
            }
        }
    </script>
</head>

<body>
    <header><h1>Data Tamu</h1></header>
    <nav>
        <a href="index.php">Home</a>
        <a href="tambahTamu.php">Tambah Tamu</a>
    </nav>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>No KTP</th>
                <th>No HP</th>
                <th>Alamat</th>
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
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['nim'] ?></td>
                    <td><?= $row['jurusan'] ?></td>
                    <td><?= $row['no_telp'] ?></td>
                    <td><a href="edit_tamu.php?id=<?= $row['id'] ?>">Edit</a>|<a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Hapus</a></td>
                <?php } ?>
                </tr>
</body>
</html>
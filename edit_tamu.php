<?php
require_once "../koneksi.php";

$nama = mysqli_real_escape_string($conn, trim($_GET['nama']));
$nim = mysqli_real_escape_string($conn, trim($_POST['nim']));
$jurusan = mysqli_real_escape_string($conn, trim($_POST['jurusan']));
$no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp']));

function ifEmpty($data, $input)
{
    if (empty($input)) {
        echo $data . " is required";
        exit();
    }
}

ifEmpty("nama", $nama);
ifEmpty("nim", $nim);
ifEmpty("jurusan", $jurusan);
ifEmpty("no_hp", $no_hp);


$sql = "UPDATE tamu SET nama='$nama', no_ktp='$nim', jurusan='$jurusan', no_hp='$no_hp' WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    header("Location: tamu.php");
    exit();
} else {
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);
?>
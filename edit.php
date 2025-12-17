<?php
require_once "Buku.php";
$buku = new Buku();

$id = $_GET['id'];
$data = $buku->getById($id)->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
</head>
<body>
<h2>Edit Data Buku</h2>

<form action="proses.php?aksi=ubah" method="POST">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    Judul: <br>
    <input type="text" name="judul" value="<?= $data['judul'] ?>"><br><br>

    Penulis: <br>
    <input type="text" name="penulis" value="<?= $data['penulis'] ?>"><br><br>

    Tahun Terbit: <br>
    <input type="number" name="tahun" value="<?= $data['tahun_terbit'] ?>"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>

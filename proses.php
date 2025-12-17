<?php
require_once "Buku.php";
$buku = new Buku();

$aksi = $_GET['aksi'];

if ($aksi == "tambah") {
    $buku->tambah($_POST['judul'], $_POST['penulis'], $_POST['tahun']);
    header("Location: index.php");

} elseif ($aksi == "ubah") {
    $buku->ubah($_POST['id'], $_POST['judul'], $_POST['penulis'], $_POST['tahun']);
    header("Location: index.php");

} elseif ($aksi == "hapus") {
    $buku->hapus($_GET['id']);
    header("Location: index.php");
}
?>

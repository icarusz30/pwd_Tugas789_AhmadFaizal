<?php
require_once "Database.php";

class Buku extends Database {

    public function getAll() {
        return $this->conn->query("SELECT * FROM buku ORDER BY id DESC");
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM buku WHERE id=$id");
    }

    public function tambah($judul, $penulis, $tahun) {
        return $this->conn->query("INSERT INTO buku VALUES('', '$judul', '$penulis', '$tahun')");
    }

    public function ubah($id, $judul, $penulis, $tahun) {
        return $this->conn->query("UPDATE buku SET judul='$judul', penulis='$penulis', tahun_terbit='$tahun' WHERE id=$id");
    }

    public function hapus($id) {
        return $this->conn->query("DELETE FROM buku WHERE id=$id");
    }
}
?>

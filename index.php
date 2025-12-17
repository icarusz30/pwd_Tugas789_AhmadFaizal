<?php
require_once "Buku.php";
$buku = new Buku();
$data = $buku->getAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #eef2ff; }
        h2 { text-align: center; }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            box-shadow: 0 0 8px #ccc;
            background: white;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th { background: #4a7aff; color: white; }
        a.btn {
            padding: 8px 12px;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .add { background: green; }
        .edit { background: orange; }
        .delete { background: red; }
    </style>

    <script>
        function confirmDelete(id) {
            if (confirm("Apakah anda yakin ingin menghapus data ini?")) {
                window.location = "proses.php?aksi=hapus&id=" + id;
            }
        }
    </script>
</head>
<body>

<h2>Data Buku Perpustakaan</h2>

<a href="tambah.php" class="btn add">+ Tambah Data</a>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = $data->fetch_assoc()) { ?>

    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['judul'] ?></td>
        <td><?= $row['penulis'] ?></td>
        <td><?= $row['tahun_terbit'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn edit">Ubah</a>
            <a href="#" onclick="confirmDelete(<?= $row['id'] ?>)" class="btn delete">Hapus</a>
        </td>
    </tr>

    <?php } ?>
</table>

</body>
</html>

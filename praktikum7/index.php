
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "koneksi.php";
require_once "includes/helper.php";

$statement = $pdo->query(
    "SELECT id, judul, penulis, tahun, stok
     FROM buku
     ORDER BY judul"
);

$daftarBuku = $statement->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>
</head>
<body>

    <h2>Data Perpustakaan</h2>

    <?php if (isset($_GET["sukses"])): ?>
        <p>Data buku berhasil ditambahkan.</p>
    <?php endif; ?>

    <a href="tambah.php">Tambah Buku</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Stok</th>
        </tr>

        <?php foreach ($daftarBuku as $buku): ?>
        <tr>
            <td><?= e((string) $buku["id"]) ?></td>
            <td><?= e($buku["judul"]) ?></td>
            <td><?= e($buku["penulis"]) ?></td>
            <td><?= e((string) $buku["tahun"]) ?></td>
            <td><?= e((string) $buku["stok"]) ?></td>
        </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>

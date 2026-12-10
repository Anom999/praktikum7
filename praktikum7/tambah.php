
<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$errors = [];

$judul = "";
$penulis = "";
$tahun = "";
$stok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Mengambil data dari form
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $tahun = trim($_POST["tahun"] ?? "");
    $stok = trim($_POST["stok"] ?? "");

    // Validasi data
    if ($judul === "") {
        $errors["judul"] = "Judul wajib diisi.";
    }

    if ($penulis === "") {
        $errors["penulis"] = "Penulis wajib diisi.";
    }

    if ($tahun === "" || !ctype_digit($tahun) || (int)$tahun < 1 || (int)$tahun > 65535) {
        $errors["tahun"] = "Tahun harus berupa angka yang valid.";
    }

    if ($stok === "" || !ctype_digit($stok)) {
        $errors["stok"] = "Stok harus berupa angka.";
    }

    // Menyimpan data ke database
    if (count($errors) === 0) {

        $statement = $pdo->prepare(
            "INSERT INTO buku (judul, penulis, tahun, stok)
             VALUES (:judul, :penulis, :tahun, :stok)"
        );

        $statement->execute([
            "judul" => $judul,
            "penulis" => $penulis,
            "tahun" => $tahun,
            "stok" => $stok
        ]);

        header("Location: index.php?sukses=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
</head>
<body>

    <h2>Tambah Data Buku</h2>

    <form method="POST">

        <label>Judul Buku</label><br>
        <input type="text" name="judul"
               value="<?= e($judul) ?>">
        <p><?= e($errors["judul"] ?? "") ?></p>

        <label>Penulis</label><br>
        <input type="text" name="penulis"
               value="<?= e($penulis) ?>">
        <p><?= e($errors["penulis"] ?? "") ?></p>

        <label>Tahun Terbit</label><br>
        <input type="number" name="tahun"
               value="<?= e($tahun) ?>">
        <p><?= e($errors["tahun"] ?? "") ?></p>

        <label>Stok</label><br>
        <input type="number" name="stok"
               value="<?= e($stok) ?>">
        <p><?= e($errors["stok"] ?? "") ?></p>

        <button type="submit">Simpan Buku</button>

    </form>

    <br>

    <a href="index.php">Kembali</a>

</body>
</html>

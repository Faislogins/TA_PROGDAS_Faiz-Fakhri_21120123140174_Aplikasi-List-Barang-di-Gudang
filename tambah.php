<?php
$data = json_decode(file_get_contents("data.json"), true);

if (isset($_POST['simpan'])) {
    $new = [
        "id" => time(),
        "nama" => $_POST['nama'],
        "keterangan" => $_POST['keterangan'],
        "tanggal" => $_POST['tanggal'],
        "jumlah" => intval($_POST['jumlah'])
    ];

    $data[] = $new;

    file_put_contents("data.json", json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Barang</h2>

<form method="POST">
    <label>Nama Barang</label>
    <input type="text" name="nama" required>

    <label>Keterangan</label>
    <textarea name="keterangan" required></textarea>

    <label>Tanggal Masuk</label>
    <input type="date" name="tanggal" required>

    <label>Jumlah Barang</label>
    <input type="number" name="jumlah" min="1" required>

    <button type="submit" name="simpan" class="btn">Simpan</button>
    <a href="index.php" class="btn2">Kembali</a>
</form>

</body>
</html>

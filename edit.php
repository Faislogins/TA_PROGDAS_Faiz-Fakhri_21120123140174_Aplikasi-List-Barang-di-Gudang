<?php
$data = json_decode(file_get_contents("data.json"), true);
$id = $_GET['id'];
$barang = null;

// cari data berdasarkan id
foreach ($data as $item) {
    if ($item['id'] == $id) {
        $barang = $item;
        break;
    }
}

// ketika tombol update ditekan
if (isset($_POST['update'])) {
    $newData = [];

    foreach ($data as $item) {
        if ($item['id'] == $id) {
            // Update tanggal
            $item['tanggal'] = $_POST['tanggal'];

            // Tambah jumlah
            $item['jumlah'] += intval($_POST['tambah_nominal']);
        }
        $newData[] = $item;
    }

    file_put_contents("data.json", json_encode($newData, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Barang</h2>

<form method="POST">
    <label>Nama Barang</label>
    <input type="text" value="<?= $barang['nama'] ?>" disabled>

    <label>Keterangan</label>
    <textarea disabled><?= $barang['keterangan'] ?></textarea>

    <label>Edit Tanggal</label>
    <input type="date" name="tanggal" value="<?= $barang['tanggal'] ?>" required>

    <label>Tambah Nominal (Jumlah Barang)</label>
    <input type="number" name="tambah_nominal" value="0" min="0" required>

    <button type="submit" name="update" class="btn">Simpan Perubahan</button>
    <a href="index.php" class="btn2">Kembali</a>
</form>

</body>
</html>

<?php 
$data = json_decode(file_get_contents("data.json"), true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Barang Gudang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>📦 Daftar Barang Gudang</h2>

<a href="tambah.php" class="btn">+ Tambah Barang</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Barang</th>
        <th>Keterangan</th>
        <th>Tanggal</th>
        <th>Jumlah</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($data as $d) { ?>
    <tr>
        <td><?= $d['id'] ?></td>
        <td><?= $d['nama'] ?></td>
        <td><?= $d['keterangan'] ?></td>
        <td><?= $d['tanggal'] ?></td>
        <td><?= $d['jumlah'] ?></td>
        <td style="display:flex; gap:5px;">
    <!-- Kurangi jumlah -->
    <form action="hapus.php" method="POST">
        <input type="hidden" name="id" value="<?= $d['id'] ?>">
        <input type="number" name="kurang" placeholder="Kurangi" min="1" max="<?= $d['jumlah'] ?>" required>
        <button type="submit" class="btn2">OK</button>
    </form>

    <!-- Edit -->
    <a href="edit.php?id=<?= $d['id'] ?>" class="btn">Edit</a>
</td>

    </tr>
    <?php } ?>

</table>

</body>
</html>

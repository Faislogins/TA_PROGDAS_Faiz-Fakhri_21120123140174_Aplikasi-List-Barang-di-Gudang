<?php
$data = json_decode(file_get_contents("data.json"), true);

$id = $_GET['id'];
$aksi = $_GET['aksi'];

foreach ($data as &$barang) {
    if ($barang['id'] == $id) {

        if ($aksi == "tambah") {
            $barang['jumlah'] += 1;
        }

        if ($aksi == "kurang" && $barang['jumlah'] > 0) {
            $barang['jumlah'] -= 1;
        }
        
        break;
    }
}

file_put_contents("data.json", json_encode($data, JSON_PRETTY_PRINT));

header("Location: index.php");
exit();
?>

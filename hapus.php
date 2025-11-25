<?php

$id = $_POST['id'];
$kurang = intval($_POST['kurang']);

$data = json_decode(file_get_contents("data.json"), true);
$newData = [];

foreach ($data as $item) {
    if ($item['id'] == $id) {
        $item['jumlah'] -= $kurang;

        // Jika jumlah sudah 0 → hapus dari list
        if ($item['jumlah'] > 0) {
            $newData[] = $item;
        }
    } else {
        $newData[] = $item;
    }
}

file_put_contents("data.json", json_encode($newData, JSON_PRETTY_PRINT));
header("Location: index.php");
?>

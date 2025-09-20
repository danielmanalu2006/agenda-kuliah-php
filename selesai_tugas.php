<?php
$tugas = json_decode(file_get_contents("tugas.json"), true);
$id = $_GET['id'] ?? '';

foreach ($tugas as &$t) {
    if ($t['id'] === $id) {
        $t['selesai'] = !$t['selesai'];
        break;
    }
}
unset($t);

file_put_contents("tugas.json", json_encode($tugas, JSON_PRETTY_PRINT));
header("Location: tugas.php");

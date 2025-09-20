<?php
$tugas = json_decode(file_get_contents("tugas.json"), true);
$id = $_GET['id'] ?? '';

$tugas = array_filter($tugas, fn($t) => $t['id'] !== $id);
$tugas = array_values($tugas); // reset indeks

file_put_contents("tugas.json", json_encode($tugas, JSON_PRETTY_PRINT));
header("Location: tugas.php");

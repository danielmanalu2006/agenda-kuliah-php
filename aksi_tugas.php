<?php
$tugas = json_decode(file_get_contents("tugas.json"), true);
if (!is_array($tugas)) $tugas = [];

$tugas_baru = [
    'id' => uniqid(),  // ID unik
    'mata_kuliah' => $_POST['mata_kuliah'],
    'deskripsi' => $_POST['deskripsi'],
    'deadline' => $_POST['deadline'],
    'selesai' => false
];

$tugas[] = $tugas_baru;

file_put_contents("tugas.json", json_encode($tugas, JSON_PRETTY_PRINT));
header("Location: tugas.php");

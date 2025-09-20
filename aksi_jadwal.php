<?php
$jadwal = json_decode(file_get_contents("jadwal.json"), true);
if (!is_array($jadwal)) $jadwal = [];

$jadwal[] = [
    "mata_kuliah" => $_POST['mata_kuliah'],
    "hari"        => $_POST['hari'],
    "jam_mulai"   => $_POST['jam_mulai'],
    "jam_selesai" => $_POST['jam_selesai'],
    "ruangan"     => $_POST['ruangan'],
    "dosen"       => $_POST['dosen'],
    "sks"         => (int)$_POST['sks']
];

file_put_contents("jadwal.json", json_encode($jadwal, JSON_PRETTY_PRINT));
header("Location: jadwal.php");

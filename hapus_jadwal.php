<?php
$data = json_decode(file_get_contents("jadwal.json"), true);
$id = $_GET['id'];

unset($data[$id]);
$data = array_values($data);

file_put_contents("jadwal.json", json_encode($data, JSON_PRETTY_PRINT));
header("Location: jadwal.php");

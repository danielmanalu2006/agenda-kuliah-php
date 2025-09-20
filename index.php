<?php
$jadwal = json_decode(file_get_contents("jadwal.json"), true);
$tugas  = json_decode(file_get_contents("tugas.json"), true);

if (!is_array($jadwal)) $jadwal = [];
if (!is_array($tugas)) $tugas = [];

// === SORTING TASKS BERDASARKAN DEADLINE ===
usort($tugas, function($a, $b){
    return strtotime($a['deadline']) <=> strtotime($b['deadline']);
});

$hariIni = date("l");

// Total SKS Hari Ini
$totalSKSHariIni = 0;
foreach ($jadwal as $j) {
    if ($j['hari'] == $hariIni) {
        $totalSKSHariIni += isset($j['sks']) ? $j['sks'] : 0;
    }
}

// Total SKS Keseluruhan
$totalSKSKeseluruhan = 0;
foreach ($jadwal as $j) {
    $totalSKSKeseluruhan += isset($j['sks']) ? $j['sks'] : 0;
}

// Kumpulkan tugas mendekati deadline (kurang dari 2 hari)
$alertTugas = [];
foreach ($tugas as $t) {
    $deadline = strtotime($t['deadline']);
    if (!$t['selesai'] && $deadline - time() <= 2*24*60*60 && $deadline - time() > 0) {
        $alertTugas[] = $t;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Agenda Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>📘 Dashboard Agenda Kuliah</h1><br>

    <!-- Jadwal Hari Ini -->
    <div class="card">
        <h2>Jadwal Hari Ini (<?= $hariIni ?>)</h2>
        <ul>
        <?php
        $adaJadwal = false;
        foreach ($jadwal as $j):
            if ($j['hari'] == $hariIni):
                $adaJadwal = true; ?>
                <li>
                    <?= htmlspecialchars($j['mata_kuliah']) ?> 
                    (<?= $j['jam_mulai'] ?> - <?= $j['jam_selesai'] ?>, <?= htmlspecialchars($j['ruangan']) ?>)
                </li>
        <?php endif; endforeach;
        if (!$adaJadwal) echo "<p style='text-align:center;'>Tidak ada jadwal hari ini 🎉</p>";
        ?>
        </ul>
        <p style="text-align:center; font-weight:bold;">Total SKS Hari Ini: <?= $totalSKSHariIni ?> SKS</p>
    </div>

    <!-- Tugas Belum Selesai -->
    <div class="card">
        <h2>Tugas Belum Selesai</h2>
        <ul>
        <?php
        $adaTugas = false;
        foreach ($tugas as $t):
            if (!$t['selesai']):
                $adaTugas = true; 
                $deadline = new DateTime($t['deadline']); ?>
                <li>
                    <?= htmlspecialchars($t['mata_kuliah']) ?> - <?= htmlspecialchars($t['deskripsi']) ?>
                    (Deadline: <?= $deadline->format("d-m-Y H:i") ?>)
                </li>
        <?php 
            endif; 
        endforeach;

        if (!$adaTugas) echo "<p style='text-align:center;'>Horee, tidak ada tugas 🎉</p>";
        ?>
        </ul>
    </div>

    <!-- Alert Tugas Mendekati Deadline -->
    <?php if (!empty($alertTugas)): ?>
    <div class="card alert">
        <h2>⚠️ Tugas Mendekati Deadline</h2>
        <ul>
            <?php foreach ($alertTugas as $a): ?>
                <?php $deadline = new DateTime($a['deadline']); ?>
                <li>
                    <?= htmlspecialchars($a['mata_kuliah']) ?> - <?= htmlspecialchars($a['deskripsi']) ?> 
                    (Deadline: <?= $deadline->format("d-m-Y H:i") ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <!-- Total SKS Keseluruhan -->
    <div class="card" style="text-align:center; font-weight:bold;">
        <h2>Total SKS Semester 3: <?= $totalSKSKeseluruhan ?> SKS</h2>
    </div>

    <!-- Navigasi -->
    <div class="card" style="text-align:center;">
        <a href="jadwal.php" class="btn">Kelola Jadwal</a>
        <a href="tugas.php" class="btn">Kelola Tugas</a>
    </div>

</div>
</body>
</html>

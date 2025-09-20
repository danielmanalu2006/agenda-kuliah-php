<?php
$jadwal = json_decode(file_get_contents("jadwal.json"), true);
if (!is_array($jadwal)) $jadwal = [];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Jadwal Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h1>📚 Daftar Jadwal Kuliah</h1>

    <div class="action-buttons"><br><br><br>
        <a href="tambah_jadwal.php" class="btn">Tambah Jadwal</a>
        <a href="index.php" class="btn-secondary">⬅ Kembali</a>
    </div>

    <?php if (empty($jadwal)): ?>
        <p style="text-align:center;">Belum ada jadwal kuliah.</p>
    <?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>Mata Kuliah</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Ruangan</th>
                <th>Dosen</th>
                <th>SKS</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jadwal as $i => $j): ?>
            <tr>
                <td><?= $j['mata_kuliah'] ?></td>
                <td><?= $j['hari'] ?></td>
                <td><?= $j['jam_mulai'] ?> - <?= $j['jam_selesai'] ?></td>
                <td><?= $j['ruangan'] ?></td>
                <td><?= $j['dosen'] ?></td>
                <td><?= $j['sks'] ?></td>
                <td>
                    <a href="hapus_jadwal.php?id=<?= $i ?>" class="btn-hapus">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
</body>
</html>
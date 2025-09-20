<?php
$tugas = json_decode(file_get_contents("tugas.json"), true);
if (!is_array($tugas)) $tugas = [];

// Fungsi custom untuk sorting tugas berdasarkan deadline
function sortTugasByDeadline($a, $b) {
    return strtotime($a['deadline']) <=> strtotime($b['deadline']);
}

// Urutkan tugas menggunakan fungsi custom
$display_tugas = $tugas;
usort($display_tugas, 'sortTugasByDeadline');
?>

<!DOCTYPE html>
<html>
<head>
    <title> Daftar Tugas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>📌 Daftar Tugas</h1><br><br><br>

        <?php
    $ada_tugas_mendesak = false;
    foreach ($display_tugas as $t) {
        $deadline = new DateTime($t['deadline']);
        $sekarang = new DateTime();
        $diff_seconds = $deadline->getTimestamp() - $sekarang->getTimestamp();
        $isAlert = !$t['selesai'] && $diff_seconds > 0 && $diff_seconds <= 2 * 24 * 60 * 60; // 2 hari
    }
    ?>
    
    <div class="action-buttons">
        <a href="tambah_tugas.php" class="btn">Tambah Tugas</a>
        <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
    </div>

    <?php if (empty($display_tugas)): ?>
        <p style="text-align:center;">Belum ada tugas.</p>
    <?php else: ?>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Deskripsi</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($display_tugas as $t): ?>
                    <?php
                        $deadline = new DateTime($t['deadline']);
                        $sekarang = new DateTime();
                        $diff = $deadline->getTimestamp() - $sekarang->getTimestamp();
                        $isAlert = !$t['selesai'] && $diff > 0 && $diff <= 2*24*60*60; // 2 hari
                    ?>
                    <tr class="<?= $isAlert ? 'alert-row' : '' ?>">
                        <td><?= htmlspecialchars($t['mata_kuliah']) ?></td>
                        <td><?= htmlspecialchars($t['deskripsi']) ?></td>
                        <td><?= $deadline->format("d-m-Y H:i") ?></td>
                        <td><?= $t['selesai'] ? 'Selesai' : 'Belum' ?></td>
                        <td>
                            <div class="aksi-buttons">
                                <?php if (!$t['selesai']): ?>
                                    <a href="selesai_tugas.php?id=<?= htmlspecialchars($t['id']) ?>" class="btn-selesai">✔ Tandai Selesai</a>
                                <?php endif; ?>
                                <a href="hapus_tugas.php?id=<?= htmlspecialchars($t['id']) ?>" class="btn-hapus">🗑 Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Tambah Jadwal Kuliah</h1>

    <form action="aksi_jadwal.php" method="POST">
        <label>Mata Kuliah:</label>
        <input type="text" name="mata_kuliah" required>

        <label>Hari:</label>
        <select name="hari" required>
            <option value="Monday">Monday</option>
            <option value="Tuesday">Tuesday</option>
            <option value="Wednesday">Wednesday</option>
            <option value="Thursday">Thursday</option>
            <option value="Friday">Friday</option>
            <option value="Saturday">Saturday</option>
            <option value="Sunday">Sunday</option>
        </select>

        <label>Jam Mulai:</label>
        <input type="time" name="jam_mulai" required>

        <label>Jam Selesai:</label>
        <input type="time" name="jam_selesai" required>

        <label>Ruangan:</label>
        <input type="text" name="ruangan" required>

        <label>Dosen Pengampu:</label>
        <input type="text" name="dosen" required>

        <label>Jumlah SKS:</label>
        <input type="number" name="sks" min="1" max="6" required>

        <button type="submit">Simpan</button>
    </form>

    <div class="action-buttons" style="text-align:center; margin-top:15px;">
        <a href="jadwal.php" class="btn-secondary">⬅ Kembali</a>
    </div>
</div>
</body>
</html>
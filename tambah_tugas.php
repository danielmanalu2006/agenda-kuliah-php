<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tugas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Tambah Tugas</h1>
    <form action="aksi_tugas.php" method="post">
        <label>Mata Kuliah:</label>
        <input type="text" name="mata_kuliah" required>

        <label>Deskripsi:</label>
        <input type="text" name="deskripsi" required>

        <label>Deadline:</label>
        <input type="datetime-local" name="deadline" required>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
</body>
</html>

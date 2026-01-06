<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { padding: 8px; width: 250px; }
        button { padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Formulir Data Pengguna</h2>
    <form action="submit.php" method="POST">
        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="nama" required placeholder="Masukkan nama">
        </div>

        <div class="form-group">
            <label>Email (Gmail):</label>
            <input type="email" name="email" required placeholder="contoh@gmail.com">
        </div>

        <div class="form-group">
            <label>No HP:</label>
            <input type="text" name="nohp" pattern="[0-9]+" title="Hanya boleh angka" required placeholder="08123xxx">
        </div>

        <button type="submit">Kirim Data</button>
    </form>
</body>
</html>
<?php
// Tentukan zona waktu
date_default_timezone_set("Asia/Jakarta");

// Bagian API Sederhana
// Jika diakses menggunakan parameter ?api=time
if (isset($_GET['api']) && $_GET['api'] == 'time') {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => "allow",
        "current_time" => date("Y-m-d H:i:s")
    ]);
    exit;
}

// Bagian Proses Form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $nohp = trim($_POST['nohp']);

    $errors = [];

    // Validasi Nama
    if (empty($nama)) {
        $errors[] = "Nama tidak boleh kosong.";
    }

    // Validasi Gmail (harus mengandung @ dan domain gmail)
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !strpos($email, '@gmail.com')) {
        $errors[] = "Email harus berupa alamat Gmail yang valid (@gmail.com).";
    }

    // Validasi No HP (harus angka)
    if (!ctype_digit($nohp)) {
        $errors[] = "No HP harus berupa angka.";
    }

    // Cek hasil validasi
    if (empty($errors)) {
        echo "<h2>Data Berhasil Diterima!</h2>";
        echo "Nama: $nama <br>";
        echo "Email: $email <br>";
        echo "No HP: $nohp <br>";
        echo "<br><a href='index.php'>Kembali</a>";
    } else {
        echo "<h2>Terjadi Kesalahan:</h2>";
        foreach ($errors as $error) {
            echo "- $error <br>";
        }
        echo "<br><a href='index.php'>Coba Lagi</a>";
    }
} else {
    // Jika mencoba akses langsung tanpa POST
    echo "Silakan isi <a href='index.php'>formulir</a> terlebih dahulu.";
}
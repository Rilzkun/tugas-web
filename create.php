<?php
require 'config.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $email = htmlspecialchars(trim($_POST['email']));

    if (!$nama || !$email) {
        $msg = "⚠️ Nama dan Email wajib diisi!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO mahasiswa (nama,email) VALUES (:n,:e)");
            $stmt->execute(['n'=>$nama,'e'=>$email]);
            $msg = "Data berhasil ditambahkan!";
        } catch (PDOException $e) {
            $msg = " Gagal menambah data.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Tambah Mahasiswa</h2>
<p><?= $msg ?></p>
<form method="POST">
    Nama: <input name="nama"><br><br>
    Email: <input name="email" type="email"><br><br>
    <button type="submit">Simpan</button>
</form>
<a href="index.php">← Kembali</a>
</body>
</html>

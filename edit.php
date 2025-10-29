<?php
require 'config.php';
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id=:id");
$stmt->execute(['id'=>$id]);
$m = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$m) die("Data tidak ditemukan!");

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $email = htmlspecialchars(trim($_POST['email']));

    if (!$nama || !$email) {
        $msg = "⚠️ Nama dan Email wajib diisi!";
    } else {
        try {
            $update = $pdo->prepare("UPDATE mahasiswa SET nama=:n,email=:e WHERE id=:id");
            $update->execute(['n'=>$nama,'e'=>$email,'id'=>$id]);
            $msg = " Data berhasil diperbarui!";
            $stmt->execute(['id'=>$id]);
            $m = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $msg = " Gagal memperbarui data.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Mahasiswa</h2>
<p><?= $msg ?></p>
<form method="POST">
    Nama: <input name="nama" value="<?= htmlspecialchars($m['nama']) ?>"><br><br>
    Email: <input name="email" value="<?= htmlspecialchars($m['email']) ?>"><br><br>
    <button type="submit">Simpan Perubahan</button>
</form>
<a href="index.php">← Kembali</a>
</body>
</html>

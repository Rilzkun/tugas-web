<?php
require 'config.php';
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id=:id");
$stmt->execute(['id'=>$id]);
$m = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$m) die("Data tidak ditemukan!");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Detail Mahasiswa</h2>
<p><b>ID:</b> <?= $m['id'] ?></p>
<p><b>Nama:</b> <?= htmlspecialchars($m['nama']) ?></p>
<p><b>Email:</b> <?= htmlspecialchars($m['email']) ?></p>
<p><b>Dibuat:</b> <?= $m['created_at'] ?></p>
<a href="index.php">← Kembali</a>
</body>
</html>

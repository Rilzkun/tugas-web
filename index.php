<?php
require 'config.php';

$limit = 5;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$start = ($page - 1) * $limit;

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

$stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nama LIKE :k OR email LIKE :k ORDER BY created_at DESC LIMIT $start, $limit");
$stmt->execute(['k' => "%$keyword%"]);
$mahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = $pdo->prepare("SELECT COUNT(*) FROM mahasiswa WHERE nama LIKE :k OR email LIKE :k");
$total->execute(['k' => "%$keyword%"]);
$pages = ceil($total->fetchColumn() / $limit);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Daftar Mahasiswa</h2>

<form method="GET" style="margin-bottom:10px;">
    <input type="text" name="keyword" placeholder="Cari nama/email..." value="<?= htmlspecialchars($keyword) ?>">
    <button type="submit">Cari</button>
</form>
<a href="create.php">+ Tambah Mahasiswa</a>
<br><br>

<table>
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Dibuat</th>
    <th>Aksi</th>
</tr>
<?php foreach($mahasiswa as $m): ?>
<tr>
    <td><?= $m['id'] ?></td>
    <td><?= htmlspecialchars($m['nama']) ?></td>
    <td><?= htmlspecialchars($m['email']) ?></td>
    <td><?= $m['created_at'] ?></td>
    <td>
        <a href="detail.php?id=<?= $m['id'] ?>">Detail</a> |
        <a href="edit.php?id=<?= $m['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $m['id'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<div style="margin-top:10px;">
<?php for($i=1; $i<=$pages; $i++): ?>
    <a href="?page=<?= $i ?>&keyword=<?= htmlspecialchars($keyword) ?>"><?= $i ?></a>
<?php endfor; ?>
</div>
</body>
</html>

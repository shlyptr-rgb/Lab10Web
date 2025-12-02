<?php
include "database.php";
$db = new Database();

$mhs = $db->get("mahasiswa", "nim='112233'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card-custom">
        <h3 class="text-center fw-bold mb-4">Data Mahasiswa</h3>

        <?php if ($mhs): ?>
            <p><strong>Nama:</strong> <?= $mhs['nama']; ?></p>
            <p><strong>NIM:</strong> <?= $mhs['nim']; ?></p>
            <p><strong>Alamat:</strong> <?= $mhs['alamat']; ?></p>
        <?php else: ?>
            <p class="text-danger fw-bold">Data tidak ditemukan.</p>
        <?php endif; ?>
    </div>
</div>

<footer>© 2025 Praktikum Web — Styled by Sherly </footer>

</body>
</html>

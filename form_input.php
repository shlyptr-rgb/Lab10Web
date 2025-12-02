<?php
include "form.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card-custom">
        <h3 class="text-center mb-4 fw-bold">Form Input Mahasiswa</h3>

        <?php
        $form = new Form("", "Kirim Data");
        $form->addField("txtnim", "NIM");
        $form->addField("txtnama", "Nama");
        $form->addField("txtalamat", "Alamat");
        $form->displayForm();
        ?>
    </div>
</div>

<footer>© 2025 Praktikum Web — Styled by Sherly</footer>

</body>
</html>

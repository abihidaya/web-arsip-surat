<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/db.php';

if (isset($_POST['submit'])) {
    $nomor_surat    = $_POST['nomor_surat'];
    $tanggal_keluar = $_POST['tanggal_keluar'];
    $sumber_surat   = $_POST['sumber_surat'];
    $tujuan_surat   = $_POST['tujuan_surat'];
    $perihal        = $_POST['perihal'];

    // Upload file
    $fileName = "";
    if (!empty($_FILES['file_surat']['name'])) {
        $fileName = time() . "_" . $_FILES['file_surat']['name'];
        move_uploaded_file($_FILES['file_surat']['tmp_name'], "uploads/surat_keluar/" . $fileName);
    }

    $query = mysqli_query($conn, "INSERT INTO surat_keluar 
        (nomor_surat, tanggal_keluar, sumber_surat, tujuan_surat, perihal, file_surat)
        VALUES ('$nomor_surat', '$tanggal_keluar', '$sumber_surat', '$tujuan_surat', '$perihal', '$fileName')");

    if ($query) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='surat_keluar.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Surat Keluar</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3 class="mb-4">Tambah Surat Keluar</h3>

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Nomor Surat</label>
        <input type="text" name="nomor_surat" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tanggal Keluar</label>
        <input type="date" name="tanggal_keluar" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Sumber Surat</label>
        <input type="text" name="sumber_surat" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tujuan Surat</label>
        <input type="text" name="tujuan_surat" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Perihal</label>
        <textarea name="perihal" class="form-control" rows="3" required></textarea>
    </div>

    <div class="mb-3">
        <label>Upload File (PDF/JPG)</label>
        <input type="file" name="file_surat" class="form-control">
    </div>

    <a href="surat_keluar.php" class="btn btn-secondary">Kembali</a>
    <button type="submit" name="submit" class="btn btn-primary">Simpan</button>

</form>

</body>
</html>

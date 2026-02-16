<?php
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Koneksi DB
include 'config/db.php';

// Pastikan ID ada di URL
if (!isset($_GET['id'])) {
    die("ID surat tidak ditemukan!");
}

$id = intval($_GET['id']); // lebih aman

// Ambil data surat keluar
$query = mysqli_query($conn, "SELECT * FROM surat_keluar WHERE id_surat_keluar = $id");

// Cek jika query gagal
if (!$query) {
    die("Query error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    die("Data surat tidak ditemukan!");
}

// Jika tombol update ditekan
if (isset($_POST['update'])) {

    $nomor_surat    = $_POST['nomor_surat'];
    $tanggal_keluar = $_POST['tanggal_keluar'];
    $sumber_surat   = $_POST['sumber_surat'];
    $tujuan_surat   = $_POST['tujuan_surat'];
    $perihal        = $_POST['perihal'];

    // Update database
    $update = mysqli_query($conn, "UPDATE surat_keluar SET 
        nomor_surat='$nomor_surat',
        tanggal_keluar='$tanggal_keluar',
        sumber_surat='$sumber_surat',
        tujuan_surat='$tujuan_surat',
        perihal='$perihal'
        WHERE id_surat_keluar = $id
    ");

    if ($update) {
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location='surat_keluar.php';
              </script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Surat Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Surat Keluar</h4>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nomor Surat</label>
                    <input type="text" name="nomor_surat" class="form-control" 
                           value="<?= $data['nomor_surat']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" class="form-control" 
                           value="<?= $data['tanggal_keluar']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sumber Surat</label>
                    <input type="text" name="sumber_surat" class="form-control" 
                           value="<?= $data['sumber_surat']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tujuan Surat</label>
                    <input type="text" name="tujuan_surat" class="form-control" 
                           value="<?= $data['tujuan_surat']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Perihal</label>
                    <input type="text" name="perihal" class="form-control" 
                           value="<?= $data['perihal']; ?>" required>
                </div>

                <a href="surat_keluar.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" name="update" class="btn btn-warning">Update</button>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

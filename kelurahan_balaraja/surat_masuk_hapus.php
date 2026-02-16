<?php
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Cek role: petugas tidak boleh hapus
if ($_SESSION['role'] !== 'admin') {
    echo "<script>
            alert('Petugas tidak memiliki akses untuk menghapus data!');
            window.location='surat_masuk.php';
          </script>";
    exit;
}

include 'config/db.php';

// Cek apakah id tersedia
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='surat_masuk.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil file surat untuk dihapus dari folder
$qFile = mysqli_query($conn, "SELECT file_surat FROM surat_masuk WHERE id_surat_masuk='$id'");
$dFile = mysqli_fetch_assoc($qFile);

if ($dFile && $dFile['file_surat'] != "") {
    $filePath = "uploads/surat_masuk/" . $dFile['file_surat'];
    if (file_exists($filePath)) {
        unlink($filePath); // hapus file
    }
}

// Hapus dari database
$delete = mysqli_query($conn, "DELETE FROM surat_masuk WHERE id_surat_masuk='$id'");

if ($delete) {
    echo "<script>
            alert('Data berhasil dihapus!');
            window.location='surat_masuk.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data!');
            window.location='surat_masuk.php';
          </script>";
}
?>

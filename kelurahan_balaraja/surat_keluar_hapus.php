<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    echo "<script>alert('Hanya admin yang bisa menghapus!'); window.location='surat_keluar.php';</script>";
    exit;
}

include 'config/db.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='surat_keluar.php';</script>";
    exit;
}

$id = $_GET['id'];

// Ambil file
$q = mysqli_query($conn, "SELECT file_surat FROM surat_keluar WHERE id_surat_keluar='$id'");
$d = mysqli_fetch_assoc($q);

if ($d && $d['file_surat']) {
    $path = "uploads/surat_keluar/" . $d['file_surat'];
    if (file_exists($path)) unlink($path);
}

mysqli_query($conn, "DELETE FROM surat_keluar WHERE id_surat_keluar='$id'");

echo "<script>alert('Berhasil dihapus!'); window.location='surat_keluar.php';</script>";

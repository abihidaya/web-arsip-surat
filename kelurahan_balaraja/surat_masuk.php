<?php 
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require "config/db.php";

// Tentukan halaman kembali
$dashboard = ($_SESSION['role'] == 'admin') 
            ? 'dashboard_admin.php' 
            : 'dashboard_petugas.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Masuk</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function loadData(keyword = "") {
            $.post("search_surat_masuk.php", { keyword: keyword }, function(response) {
                $("#result").html(response);
            });
        }

        $(document).ready(function() {
            loadData();

            $("#searchBox").keyup(function() {
                loadData($(this).val());
            });
        });
    </script>
</head>
<body class="p-4">

<!-- Header + Tombol Kembali -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Surat Masuk</h3>
    <div class="text-center mb-3">
    <img src="assets/img/tangerang.png" alt="Logo Kelurahan" style="height: 150px;">
</div>
    <a href="<?= $dashboard ?>" class="btn btn-secondary">← Kembali</a>
</div>

<!-- Tombol Tambah + Search -->
<div class="d-flex justify-content-between mb-3">
    <a href="surat_masuk_tambah.php" class="btn btn-primary">+ Tambah Surat</a>
    <input type="text" id="searchBox" class="form-control w-25" placeholder="Cari surat...">
</div>

<!-- Hasil Tabel -->
<div id="result"></div>

</body>
</html>

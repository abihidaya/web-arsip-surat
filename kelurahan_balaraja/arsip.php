<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/db.php';

// INPUT FILTER
$tgl_mulai   = $_GET['tgl_mulai'] ?? '';
$tgl_selesai = $_GET['tgl_selesai'] ?? '';
$perihal     = $_GET['perihal'] ?? '';
$tujuan      = $_GET['tujuan'] ?? '';

// QUERY GABUNGAN
$queryDasar = "
    SELECT 
        'masuk' AS jenis,
        id_surat_masuk AS id,
        tanggal_masuk AS tanggal,
        sumber_surat AS asal,
        tujuan_surat AS tujuan,
        perihal,
        file_surat
    FROM surat_masuk

    UNION ALL

    SELECT 
        'keluar' AS jenis,
        id_surat_keluar AS id,
        tanggal_keluar AS tanggal,
        tujuan_surat AS asal,
        tujuan_surat AS tujuan,
        perihal,
        file_surat
    FROM surat_keluar
";

$conditions = [];

// FILTER TANGGAL
if ($tgl_mulai && $tgl_selesai) {
    $conditions[] = "tanggal BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
}

// FILTER PERIHAL
if ($perihal) {
    $conditions[] = "perihal LIKE '%$perihal%'";
}

// FILTER TUJUAN
if ($tujuan) {
    $conditions[] = "tujuan LIKE '%$tujuan%'";
}

// FINAL QUERY
if ($conditions) {
    $query = "SELECT * FROM ($queryDasar) AS arsip WHERE " . implode(" AND ", $conditions) . " ORDER BY tanggal DESC";
} else {
    $query = "SELECT * FROM ($queryDasar) AS arsip ORDER BY tanggal DESC";
}

$result = mysqli_query($conn, $query);

// DASHBOARD BERDASARKAN ROLE
$role = $_SESSION['role'];
$dashboard = ($role === 'admin') ? 'dashboard_admin.php' : 'dashboard_petugas.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Arsip Surat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="p-4">

<h3>📂 Arsip Dokumen Surat</h3>
<a href="<?= $dashboard ?>" class="btn btn-secondary mb-3">← Kembali ke Dashboard</a>

<div class="text-center mb-3">
    <img src="assets/img/tangerang.png" alt="Logo Kelurahan" style="height:120px;">
</div>

<!-- FORM FILTER -->
<div class="card p-3 mb-4">
    <form method="GET">
        <div class="row">
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tgl_mulai" value="<?= $tgl_mulai ?>" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tgl_selesai" value="<?= $tgl_selesai ?>" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Perihal</label>
                <input type="text" name="perihal" value="<?= $perihal ?>" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Tujuan</label>
                <input type="text" name="tujuan" value="<?= $tujuan ?>" class="form-control">
            </div>
        </div>

        <button class="btn btn-primary mt-3">🔍 Filter</button>
        <a href="arsip.php" class="btn btn-warning mt-3">♻ Reset</a>
    </form>
</div>

<!-- TABEL ARSIP -->
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Jenis</th>
            <th>Tanggal</th>
            <th>Asal / Tujuan</th>
            <th>Perihal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {

            $linkCetak = ($row['jenis'] === 'masuk')
                ? "cetak_surat_masuk.php?id=" . $row['id']
                : "cetak_surat_keluar.php?id=" . $row['id'];
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= ucfirst($row['jenis']) ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['tujuan'] ?></td>
            <td><?= $row['perihal'] ?></td>
            <td>
                <a href="<?= $linkCetak ?>" target="_blank" class="btn btn-danger btn-sm">
                    🖨 Cetak
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>

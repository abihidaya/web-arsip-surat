<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/db.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan!";
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM surat_masuk WHERE id_surat_masuk='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}

$file = $data['file_surat'];
$path_file = "uploads/surat_masuk/" . $file;
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Surat Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f7fb; }
        .card-header-custom {
            background: linear-gradient(45deg, #007bff, #0056d2);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
        }
        .label-title {
            font-weight: 600;
            color: #2c3e50;
        }
        .content-box {
            background: #ffffff;
            padding: 18px;
            border-radius: 10px;
            border: 1px solid #e6e6e6;
            margin-bottom: 15px;
        }
        iframe, img {
            border-radius: 10px;
            border: 1px solid #ccc;
            width: 100%;
        }
    </style>
</head>

<body class="p-4">
<div class="container">

<div class="card shadow-lg border-0">
    <div class="card-header-custom">
        <h3 class="mb-0">📄 Detail Surat Masuk</h3>
    </div>

    <div class="card-body">

        <!-- Informasi Surat -->
        <div class="content-box">
            <p><span class="label-title">Nomor Surat:</span><br><?= $data['nomor_surat'] ?></p>
            <p><span class="label-title">Tanggal Masuk:</span><br><?= $data['tanggal_masuk'] ?></p>
            <p><span class="label-title">Sumber Surat:</span><br><?= $data['sumber_surat'] ?></p>
            <p><span class="label-title">Tujuan Surat:</span><br><?= $data['tujuan_surat'] ?></p>
            <p><span class="label-title">Perihal:</span><br><?= $data['perihal'] ?></p>
        </div>

        <!-- File Terlampir -->
        <div class="content-box">
            <h5 class="label-title mb-3">📎 File Terlampir</h5>

            <?php if (!empty($file) && file_exists($path_file)) { ?>

                <?php if ($ext == 'pdf') { ?>
                    <iframe src="<?= $path_file ?>" height="500px"></iframe>

                <?php } elseif (in_array($ext, ['jpg','jpeg','png'])) { ?>
                    <img src="<?= $path_file ?>" alt="File Surat">

                <?php } else { ?>
                    <p class="text-secondary">File tidak dapat ditampilkan, silakan download.</p>
                <?php } ?>

                <a href="<?= $path_file ?>" class="btn btn-success mt-3" download>
                    ⬇ Download File Asli
                </a>

                <a href="cetak_surat_masuk.php?id=<?= $data['id_surat_masuk'] ?>" 
                   class="btn btn-warning mt-3" target="_blank">
                    🖨 Cetak Surat (Hasil Input)
                </a>

            <?php } else { ?>
                <p class="text-danger">Tidak ada file terlampir.</p>
            <?php } ?>
        </div>

        <a href="surat_masuk.php" class="btn btn-secondary mt-3">← Kembali</a>

    </div>
</div>

</div>
</body>
</html>

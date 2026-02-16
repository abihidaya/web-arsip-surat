<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/db.php';

/* ======================
   PROSES SIMPAN DATA
====================== */
if (isset($_POST['simpan'])) {

    $nomor_surat   = $_POST['nomor_surat'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $sumber_surat  = $_POST['sumber_surat'];
    $tujuan_surat  = $_POST['tujuan_surat'];
    $perihal       = $_POST['perihal'];

    // Folder upload
    $folder = "uploads/surat_masuk/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // File
    $file_name = $_FILES['file_surat']['name'];
    $tmp       = $_FILES['file_surat']['tmp_name'];
    $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed = ['pdf','doc','docx'];
    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Format file harus PDF / DOC / DOCX');</script>";
    } else {

        $file_baru = time().'_'.$file_name;
        move_uploaded_file($tmp, $folder.$file_baru);

        // Simpan ke database
        $query = mysqli_query($conn, "
            INSERT INTO surat_masuk 
            (nomor_surat, tanggal_masuk, sumber_surat, tujuan_surat, perihal, file_surat)
            VALUES
            ('$nomor_surat', '$tanggal_masuk', '$sumber_surat', '$tujuan_surat', '$perihal', '$file_baru')
        ");

        if ($query) {
            echo "<script>
                alert('Surat masuk berhasil disimpan');
                window.location='surat_masuk.php';
            </script>";
        } else {
            echo "<script>alert('Gagal menyimpan data');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Surat Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Surat Masuk</h4>
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nomor Surat</label>
                    <input type="text" name="nomor_surat" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sumber Surat</label>
                    <input type="text" name="sumber_surat" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tujuan Surat</label>
                    <input type="text" name="tujuan_surat" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Perihal (Judul Singkat)</label>
                    <input type="text" name="perihal" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload File Surat (PDF / DOC / DOCX)</label>
                    <input type="file" name="file_surat" class="form-control"
                           accept=".pdf,.doc,.docx" required>
                </div>

                <a href="surat_masuk.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" name="simpan" class="btn btn-primary">
                    Simpan Surat
                </button>

            </form>
        </div>
    </div>
</div>

</body>
</html>

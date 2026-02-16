<?php
// search_surat_masuk.php - versi robust (cek koneksi, kolom, debug friendly)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config/db.php';

// Support both $conn and $koneksi naming
$db = null;
if (isset($conn) && $conn instanceof mysqli) $db = $conn;
if (isset($koneksi) && $koneksi instanceof mysqli) $db = $koneksi;

if (!$db) {
    echo "<div class='alert alert-danger'>Koneksi database tidak ditemukan. Pastikan <code>config/db.php</code> mendefinisikan <code>\$conn</code> atau <code>\$koneksi</code> sebagai koneksi mysqli.</div>";
    exit;
}

$keyword = isset($_POST['keyword']) ? trim($_POST['keyword']) : '';

// --- 1) Periksa kolom tabel surat_masuk dan pilih nama kolom yang cocok ---
$columns_res = mysqli_query($db, "SHOW COLUMNS FROM surat_masuk");
if (!$columns_res) {
    echo "<div class='alert alert-danger'>Gagal membaca struktur tabel <strong>surat_masuk</strong>: " . htmlspecialchars(mysqli_error($db)) . "</div>";
    exit;
}
$cols = [];
while ($c = mysqli_fetch_assoc($columns_res)) $cols[] = $c['Field'];

// helper: pilih kolom pertama yang ada dari daftar kemungkinan
function pick_col($candidates, $cols) {
    foreach ($candidates as $cand) {
        if (in_array($cand, $cols)) return $cand;
    }
    return null;
}

$col_id        = pick_col(['id_surat_masuk','id','idsurat','id_sm'], $cols) ?? $cols[0];
$col_nomor     = pick_col(['nomor_surat','no_surat','nomor','no'], $cols) ?? $cols[0];
$col_tanggal   = pick_col(['tanggal_masuk','tanggal','tgl_masuk','tgl'], $cols) ?? $cols[0];
$col_sumber    = pick_col(['sumber_surat','pengirim','asal_surat','asal'], $cols) ?? null;
$col_tujuan    = pick_col(['tujuan_surat','penerima','kepada'], $cols) ?? null;
$col_perihal   = pick_col(['perihal','perihal_surat','isi_singkat','subjek'], $cols) ?? $cols[0];
$col_file      = pick_col(['file_surat','file','lampiran','attachment'], $cols) ?? null;

// Jika beberapa kolom penting tidak ketemu, beritahu supaya user cek DB
$missing = [];
if (!$col_nomor) $missing[] = 'nomor_surat';
if (!$col_tanggal) $missing[] = 'tanggal_masuk';
if (!$col_perihal) $missing[] = 'perihal';
if (!empty($missing)) {
    echo "<div class='alert alert-danger'>Kolom penting tidak ditemukan di tabel <strong>surat_masuk</strong>: " . htmlspecialchars(implode(', ', $missing)) . ".<br>Silakan cek struktur tabel atau kirimkan struktur tabel ke developer.</div>";
    exit;
}

// --- 2) Buat query pencarian menggunakan kolom yang ditemukan ---
$like = '%' . mysqli_real_escape_string($db, $keyword) . '%';

// Susun where: cari di beberapa kolom yang tersedia
$whereParts = [];
$whereParts[] = "$col_nomor LIKE '$like'";
$whereParts[] = "$col_perihal LIKE '$like'";
if ($col_sumber) $whereParts[] = "$col_sumber LIKE '$like'";
if ($col_tujuan) $whereParts[] = "$col_tujuan LIKE '$like'";

$whereSQL = implode(' OR ', $whereParts);
$sql = "SELECT * FROM surat_masuk WHERE ($whereSQL) ORDER BY $col_tanggal DESC, $col_id DESC";

// Jalankan query
$res = mysqli_query($db, $sql);
if ($res === false) {
    echo "<div class='alert alert-danger'>Query gagal: " . htmlspecialchars(mysqli_error($db)) . "<br><small>SQL: " . htmlspecialchars($sql) . "</small></div>";
    exit;
}

// --- 3) Output tabel (format sama dengan search_surat_keluar.php) ---
echo "
<div class='table-responsive'>
<table class='table table-bordered table-striped align-middle text-center'>
<thead class='table-dark'>
<tr>
    <th style='width:60px'>No</th>
    <th>Nomor Surat</th>
    <th>Tanggal Masuk</th>
    <th>Sumber Surat</th>
    <th>Tujuan</th>
    <th>Perihal</th>
    <th style='width:200px'>Aksi</th>
</tr>
</thead>
<tbody>
";

$no = 1;
if (mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $id    = htmlspecialchars($row[$col_id]);
        $nomor = htmlspecialchars($row[$col_nomor]);
        $tgl   = htmlspecialchars($row[$col_tanggal]);
        $sumber= $col_sumber ? htmlspecialchars($row[$col_sumber]) : '-';
        $tujuan= $col_tujuan ? htmlspecialchars($row[$col_tujuan]) : '-';
        $peri  = htmlspecialchars($row[$col_perihal]);

        // build aksi (sesuaikan nama file/detail/edit/hapus bila berbeda)
        $detailLink = "surat_masuk_lihat.php?id={$id}";
        $editLink   = "surat_masuk_edit.php?id={$id}";
        $hapusLink  = "surat_masuk_hapus.php?id={$id}";

        echo "
        <tr>
            <td>{$no}</td>
            <td>{$nomor}</td>
            <td>{$tgl}</td>
            <td>{$sumber}</td>
            <td>{$tujuan}</td>
            <td>{$peri}</td>
            <td>
                <a href='{$detailLink}' class='btn btn-primary btn-sm'>Detail</a>
                <a href='{$editLink}' class='btn btn-warning btn-sm'>Edit</a>
                <a href='{$hapusLink}' onclick='return confirm(\"Yakin ingin menghapus?\")' class='btn btn-danger btn-sm'>Hapus</a>
            </td>
        </tr>
        ";
        $no++;
    }
} else {
    echo "
    <tr>
        <td colspan='7'>Tidak ada data ditemukan.</td>
    </tr>
    ";
}

echo "
</tbody>
</table>
</div>
";

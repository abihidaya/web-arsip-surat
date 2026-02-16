<?php
// search_surat.php (fixed for your schema)
// menerima POST 'keyword' (bisa kosong)
// mengembalikan HTML tabel (dipakai oleh AJAX pada surat_masuk.php)

require "config/db.php"; // pastikan path ini benar

$keyword = isset($_POST["keyword"]) ? mysqli_real_escape_string($conn, $_POST["keyword"]) : "";

// pastikan tabel ada (guard)
$check = mysqli_query($conn, "SHOW TABLES LIKE 'surat_masuk'");
if (!$check || mysqli_num_rows($check) == 0) {
    echo "<div class='alert alert-danger'>Tabel <b>surat_masuk</b> tidak ditemukan.</div>";
    exit;
}

// build query — cari di kolom yang ada di DB mu
$where = [];
if ($keyword !== "") {
    $k = "%{$keyword}%";
    // gunakan kolom yang ada: nomor_surat, perihal, sumber_surat, tujuan_surat, tanggal_masuk
    $where[] = "nomor_surat LIKE '$k'";
    $where[] = "perihal LIKE '$k'";
    $where[] = "sumber_surat LIKE '$k'";
    $where[] = "tujuan_surat LIKE '$k'";
    $where[] = "tanggal_masuk LIKE '$k'";
}

$sql = "SELECT * FROM surat_masuk";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" OR ", $where);
}
$sql .= " ORDER BY id_surat_masuk DESC";

$result = mysqli_query($conn, $sql);
if ($result === false) {
    echo "<div class='alert alert-danger'>Query Error: " . mysqli_error($conn) . "</div>";
    // optionally echo the SQL for debugging:
    // echo "<pre>$sql</pre>";
    exit;
}

if (mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-warning'>Tidak ada data surat ditemukan...</div>";
    exit;
}

// render table (HTML)
echo "<div class='table-responsive'>
<table class='table table-bordered table-striped'>
<thead class='table-dark'>
<tr>
    <th>No</th>
    <th>Nomor Surat</th>
    <th>Perihal</th>
    <th>Sumber / Pengirim</th>
    <th>Tujuan</th>
    <th>Tanggal</th>
    <th>File</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
";

$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $fileBtn = ($row['file_surat']) 
        ? "<a href='uploads/surat_masuk/".htmlspecialchars($row['file_surat'])."' target='_blank' class='btn btn-sm btn-info'>File</a>"
        : "-";

    // adjust field names to your DB (using id_surat_masuk as PK)
    $id = htmlspecialchars($row['id_surat_masuk']);
    $nomor = htmlspecialchars($row['nomor_surat']);
    $perihal = htmlspecialchars($row['perihal']);
    $sumber = htmlspecialchars($row['sumber_surat']);
    $tujuan = htmlspecialchars($row['tujuan_surat']);
    $tanggal = htmlspecialchars($row['tanggal_masuk']);

    echo "
    <tr>
        <td>{$no}</td>
        <td>{$nomor}</td>
        <td>{$perihal}</td>
        <td>{$sumber}</td>
        <td>{$tujuan}</td>
        <td>{$tanggal}</td>
        <td>{$fileBtn}</td>
        <td>
            <a href='surat_masuk_lihat.php?id={$id}' class='btn btn-sm btn-primary'>Detail</a>
            <a href='surat_masuk_edit.php?id={$id}' class='btn btn-sm btn-warning'>Edit</a>
            <a href='surat_masuk_hapus.php?id={$id}' onclick=\"return confirm('Hapus surat ini?')\" class='btn btn-sm btn-danger'>Hapus</a>
        </td>
    </tr>
    ";
    $no++;
}

echo "</tbody></table></div>";

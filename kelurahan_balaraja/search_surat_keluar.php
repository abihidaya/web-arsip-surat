<?php
require "config/db.php";

$keyword = isset($_POST['keyword']) ? mysqli_real_escape_string($conn, $_POST['keyword']) : "";

$where = [];

if ($keyword !== "") {
    $k = "%$keyword%";

    $where[] = "nomor_surat LIKE '$k'";
    $where[] = "perihal LIKE '$k'";
    $where[] = "sumber_surat LIKE '$k'";
    $where[] = "tujuan_surat LIKE '$k'";
    $where[] = "tanggal_keluar LIKE '$k'";
}

$sql = "SELECT * FROM surat_keluar";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" OR ", $where);
}

$sql .= " ORDER BY id_surat_keluar DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo "<div class='alert alert-danger'>Query Error: " . mysqli_error($conn) . "</div>";
    exit;
}

if (mysqli_num_rows($result) == 0) {
    echo "<div class='alert alert-warning'>Tidak ada surat keluar ditemukan...</div>";
    exit;
}

echo "
<div class='table-responsive'>
<table class='table table-bordered table-striped'>
<thead class='table-dark'>
<tr>
    <th>No</th>
    <th>Nomor Surat</th>
    <th>Tanggal Keluar</th>
    <th>Sumber Surat</th>
    <th>Tujuan</th>
    <th>Perihal</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
";

$no = 1;
while ($row = mysqli_fetch_assoc($result)) {


    echo "
    <tr>
        <td>{$no}</td>
        <td>{$row['nomor_surat']}</td>
        <td>{$row['tanggal_keluar']}</td>
        <td>{$row['sumber_surat']}</td>
        <td>{$row['tujuan_surat']}</td>
        <td>{$row['perihal']}</td>
       
        <td>
            <a href='surat_keluar_lihat.php?id={$row['id_surat_keluar']}' class='btn btn-sm btn-primary'>Detail</a>
            <a href='surat_keluar_edit.php?id={$row['id_surat_keluar']}' class='btn btn-sm btn-warning'>Edit</a>
            <a href='surat_keluar_hapus.php?id={$row['id_surat_keluar']}' onclick=\"return confirm('Yakin ingin menghapus?')\" class='btn btn-sm btn-danger'>Hapus</a>
        </td>
    </tr>";
    $no++;
}

echo "</tbody></table></div>";

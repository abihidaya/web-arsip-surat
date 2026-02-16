<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit;
}
include '../config/db.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { echo json_encode(['success'=>false,'message'=>'ID tidak valid']); exit; }

// ambil foto
$old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM users WHERE id_user = $id"))['foto'];
if ($old && file_exists('../uploads/users/'.$old)) unlink('../uploads/users/'.$old);

$ok = mysqli_query($conn, "DELETE FROM users WHERE id_user = $id");
if ($ok) echo json_encode(['success'=>true,'message'=>'User dihapus']);
else echo json_encode(['success'=>false,'message'=>'Gagal hapus: '.mysqli_error($conn)]);

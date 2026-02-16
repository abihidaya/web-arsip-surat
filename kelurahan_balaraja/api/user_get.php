<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit;
}
include '../config/db.php';
$id = intval($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT id_user, username, nama, role, foto FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
if ($row) echo json_encode(['success'=>true,'data'=>$row]);
else echo json_encode(['success'=>false,'message'=>'Data tidak ditemukan']);

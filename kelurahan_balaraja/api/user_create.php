<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit;
}
include '../config/db.php';

// ambil input
$nama = $_POST['nama'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'petugas';

if (!$nama || !$username || !$password) {
    echo json_encode(['success'=>false,'message'=>'Lengkapi semua field']); exit;
}

// cek username unik
$stmt = mysqli_prepare($conn, "SELECT id_user FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_get_result($stmt)->num_rows > 0) {
    echo json_encode(['success'=>false,'message'=>'Username sudah dipakai']); exit;
}

// handle foto
$fotoName = '';
if (!empty($_FILES['foto']['name'])) {
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];
    if (!in_array($ext, $allowed)) {
        echo json_encode(['success'=>false,'message'=>'Format foto tidak didukung']); exit;
    }
    $fotoName = time() . '_' . preg_replace('/[^a-z0-9._-]/i','', $_FILES['foto']['name']);
    if (!is_dir('../uploads')) mkdir('../uploads', 0755);
    if (!is_dir('../uploads/users')) mkdir('../uploads/users', 0755);
    move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/users/'.$fotoName);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, "INSERT INTO users (username,password,nama,role,foto) VALUES (?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "sssss", $username, $hash, $nama, $role, $fotoName);
$ok = mysqli_stmt_execute($stmt);
if ($ok) echo json_encode(['success'=>true,'message'=>'User berhasil ditambahkan']);
else echo json_encode(['success'=>false,'message'=>'Gagal menambahkan: '.mysqli_error($conn)]);

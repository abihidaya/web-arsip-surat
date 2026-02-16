<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit;
}
include '../config/db.php';

$id = intval($_POST['id_user'] ?? 0);
$nama = $_POST['nama'] ?? '';
$username = $_POST['username'] ?? '';
$role = $_POST['role'] ?? 'petugas';
$password = $_POST['password'] ?? '';

if (!$id || !$nama || !$username) {
    echo json_encode(['success'=>false,'message'=>'Lengkapi field']); exit;
}

// cek username conflict
$stmt = mysqli_prepare($conn, "SELECT id_user FROM users WHERE username = ? AND id_user <> ?");
mysqli_stmt_bind_param($stmt, "si", $username, $id);
mysqli_stmt_execute($stmt);
if (mysqli_stmt_get_result($stmt)->num_rows > 0) {
    echo json_encode(['success'=>false,'message'=>'Username sudah dipakai']); exit;
}

// handle foto
$fotoName = null;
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
    // hapus foto lama
    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM users WHERE id_user = $id"))['foto'];
    if ($old && file_exists('../uploads/users/'.$old)) unlink('../uploads/users/'.$old);
}

// build update
if ($password !== '') {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if ($fotoName !== null) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET username=?, password=?, nama=?, role=?, foto=? WHERE id_user=?");
        mysqli_stmt_bind_param($stmt, "sssssi", $username, $hash, $nama, $role, $fotoName, $id);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE users SET username=?, password=?, nama=?, role=? WHERE id_user=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $username, $hash, $nama, $role, $id);
    }
} else {
    if ($fotoName !== null) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET username=?, nama=?, role=?, foto=? WHERE id_user=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $username, $nama, $role, $fotoName, $id);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE users SET username=?, nama=?, role=? WHERE id_user=?");
        mysqli_stmt_bind_param($stmt, "sssi", $username, $nama, $role, $id);
    }
}

$ok = mysqli_stmt_execute($stmt);
if ($ok) echo json_encode(['success'=>true,'message'=>'User berhasil diperbarui']);
else echo json_encode(['success'=>false,'message'=>'Gagal update: '.mysqli_error($conn)]);

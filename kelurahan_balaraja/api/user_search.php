<?php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([]);
    exit;
}
include '../config/db.php';

$q = $_GET['q'] ?? '';
$role = $_GET['role'] ?? '';

$q = trim($q);
$params = [];
$sql = "SELECT id_user, username, nama, role, foto FROM users";

$where = [];
if ($q !== '') {
    $like = '%' . $q . '%';
    $where[] = "(username LIKE ? OR nama LIKE ?)";
    $params[] = $like; $params[] = $like;
}
if ($role !== '') {
    $where[] = "role = ?";
    $params[] = $role;
}
if (!empty($where)) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY id_user DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($stmt === false) { echo json_encode([]); exit;}
if (!empty($params)) {
    // bind params dynamically
    $types = str_repeat('s', count($params));
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$data = [];
while ($row = mysqli_fetch_assoc($res)) $data[] = $row;
echo json_encode($data);

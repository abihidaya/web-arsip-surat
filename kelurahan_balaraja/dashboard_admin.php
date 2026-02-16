<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config/db.php';

$username = $_SESSION['username'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE username='$username'"));
$role = $_SESSION['role'];

$count_surat_masuk = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS total FROM surat_masuk"))['total'];
$count_surat_keluar = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS total FROM surat_keluar"))['total'];
$count_user = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Kelurahan Balaraja</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f5f6fa; }
        .sidebar { background:#2f3640; color:white; height:100vh; position:fixed; width:250px; padding:20px 10px; }
        .profile-img { width:80px; height:80px; border-radius:50%; object-fit:cover; border:2px solid #fff; }
        .dashboard-card { background:white; border-radius:10px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1); padding:20px; }
        .main-content { margin-left:260px; padding:40px; }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar d-flex flex-column justify-content-between">
    <div class="text-center">
        <img src="<?php echo !empty($user['foto']) ? 'uploads/'.$user['foto'] : 'https://via.placeholder.com/80'; ?>" class="profile-img">
        <p class="mt-2"><strong><?php echo $user['nama']; ?></strong><br>
        <span class="badge bg-warning text-dark"><?php echo $role; ?></span></p>

        <a href="dashboard_admin.php" class="btn btn-light w-100 mb-2">Dashboard</a>
        <div class="dropdown w-100 mb-2">
            <button class="btn btn-secondary dropdown-toggle w-100" data-bs-toggle="dropdown">Kelola User</button>
            <ul class="dropdown-menu w-100">
                <li><a class="dropdown-item" href="kelola_user.php">Edit User</a></li>
                <li><a class="dropdown-item" href="user_search_ajax.php">Search User</a></li>

            </ul>
        </div>
       
        <div class="dropdown w-100 mb-2">
            <button class="btn btn-secondary dropdown-toggle w-100" data-bs-toggle="dropdown">Administrasi Surat</button>
            <ul class="dropdown-menu w-100">
                <li><a class="dropdown-item" href="surat_masuk.php">Surat Masuk</a></li>
                <li><a class="dropdown-item" href="surat_keluar.php">Surat Keluar</a></li>
                <li><a class="dropdown-item" href="arsip.php">Arsip</a></li>

            </ul>
        </div>
        
         <div class="dropdown w-100 mb-2">
            <button class="btn btn-secondary dropdown-toggle w-100" data-bs-toggle="dropdown">Manajemen Sistem</button>
            <ul class="dropdown-menu w-100">
                <li><a class="dropdown-item" href="account_settings.php">Pengaturan Akun</a></li>
            </ul>
        </div>
    </div>

    <a href="logout.php" class="btn btn-danger w-100">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content text-center">
    <h4>Dashboard Admin</h4>
    <hr>

    <div class="row justify-content-center mt-4">
        <div class="col-md-3 m-2 dashboard-card">
            <h5>Surat Masuk</h5><h2><?= $count_surat_masuk ?></h2>
        </div>
        <div class="col-md-3 m-2 dashboard-card">
            <h5>Surat Keluar</h5><h2><?= $count_surat_keluar ?></h2>
        </div>
        <div class="col-md-3 m-2 dashboard-card">
            <h5>User Terdaftar</h5><h2><?= $count_user ?></h2>
        </div>
    </div>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</html>

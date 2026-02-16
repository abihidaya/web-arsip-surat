<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/db.php';


// Ambil data user dari database
$username = $_SESSION['username'];
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query_user);

// Proses update data
if (isset($_POST['update_profile'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password_baru = mysqli_real_escape_string($conn, $_POST['password_baru']);
    $foto_baru = $_FILES['foto']['name'];

    // Proses upload foto jika ada file baru
    if (!empty($foto_baru)) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($foto_baru);
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png'];

        if (in_array($file_type, $allowed_types)) {
            move_uploaded_file($_FILES['foto']['tmp_name'], $target_file);
            mysqli_query($conn, "UPDATE users SET foto='$foto_baru' WHERE username='$username'");
        } else {
            echo "<script>alert('Format foto harus JPG, JPEG, atau PNG.');</script>";
        }
    }

    // Update nama
    mysqli_query($conn, "UPDATE users SET nama='$nama' WHERE username='$username'");

    // Update password jika diisi
    if (!empty($password_baru)) {
        $hashed = password_hash($password_baru, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE username='$username'");
    }

    echo "<script>alert('Data berhasil diperbarui!'); window.location='account_settings.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Akun - Kelurahan Balaraja</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f5f6fa;
        }
        .sidebar {
            background-color: #2f3640;
            color: white;
            height: 100vh;
            padding: 20px;
            position: relative;
        }
        .profile-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            margin-bottom: 10px;
        }
        .logout-btn {
            position: absolute;
            bottom: 20px;
            width: 85%;
        }
        .form-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar d-flex flex-column align-items-center">
            <img src="<?php echo !empty($user['foto']) ? 'uploads/'.$user['foto'] : 'https://via.placeholder.com/80'; ?>" alt="Foto Profil" class="profile-img">
            <p>Halo, <strong><?php echo htmlspecialchars($user['nama']); ?></strong></p>

            <a href="dashboard_admin.php" class="btn btn-light w-100 mb-2">Dashboard</a>
    
            <div class="dropdown w-100 mb-2">
                <button class="btn btn-secondary dropdown-toggle w-100" data-bs-toggle="dropdown">Administrasi Surat</button>
                <ul class="dropdown-menu w-100">
                    <li><a class="dropdown-item" href="surat_masuk.php">Surat Masuk</a></li>
                    <li><a class="dropdown-item" href="surat_keluar.php">Surat Keluar</a></li>
                </ul>
            </div>

            
            <div class="dropdown w-100 mb-2">
                <button class="btn btn-secondary dropdown-toggle w-100" data-bs-toggle="dropdown">Manajemen Sistem</button>
                <ul class="dropdown-menu w-100">
                    <li><a class="dropdown-item active" href="account_settings.php">Pengaturan Akun</a></li>
                </ul>
            </div>
            <a href="logout.php" class="btn btn-danger logout-btn">Log Out</a>
        </div>

        <!-- Konten Utama -->
        <div class="col-md-9 col-lg-10 p-5">
            <h4>Pengaturan Akun</h4>
            <hr>

            <div class="form-container mx-auto" style="max-width: 600px;">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3 text-center">
                        <img src="<?php echo !empty($user['foto']) ? 'uploads/'.$user['foto'] : 'https://via.placeholder.com/100'; ?>" 
                             alt="Foto Profil" 
                             class="rounded-circle" 
                             style="width: 100px; height: 100px; object-fit: cover;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru (Opsional)</label>
                        <input type="password" name="password_baru" class="form-control" placeholder="Isi jika ingin mengganti password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Profil (Opsional)</label>
                        <input type="file" name="foto" class="form-control" accept=".jpg, .jpeg, .png">
                    </div>

                    <button type="submit" name="update_profile" class="btn btn-primary w-100">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

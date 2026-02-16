<?php
session_start();
include 'config/db.php';

$message = "";

if (isset($_POST['reset'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $newPassword = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    if ($newPassword != $confirmPassword) {
        $message = "<div class='alert alert-danger'>Konfirmasi password tidak cocok!</div>";
    } else {
        // Gunakan password_hash agar cocok dengan login.php
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $query = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $update = "UPDATE users SET password='$hashedPassword' WHERE username='$username'";
            if (mysqli_query($conn, $update)) {
                $message = "<div class='alert alert-success'>Password berhasil diubah! <a href='login.php'>Login Sekarang</a></div>";
            } else {
                $message = "<div class='alert alert-danger'>Gagal mengubah password!</div>";
            }
        } else {
            $message = "<div class='alert alert-warning'>Username tidak ditemukan!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            width: 400px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="card p-4">
        <h4 class="text-center mb-3">Reset Password</h4>
        <?= $message ?>
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" name="reset" class="btn btn-primary w-100">Reset Password</button>
            <div class="text-center mt-3">
                <a href="login.php">Kembali ke Login</a>
            </div>
        </form>
    </div>
</body>
</html>

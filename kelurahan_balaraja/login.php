<?php
session_start();
require_once 'config/db.php';

// Jika sudah login → langsung redirect
if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_petugas.php");
    }
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username === "" || $password === "") {
        $error = "Username dan password wajib diisi!";
    } else {

        // Gunakan prepared statement (AMAN)
        $stmt = mysqli_prepare($conn, "SELECT username, password, role FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) === 1) {

            $user = mysqli_fetch_assoc($result);

            // VALIDASI PASSWORD (BCRYPT)
            if (password_verify($password, $user['password'])) {

                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: dashboard_admin.php");
                } else {
                    header("Location: dashboard_petugas.php");
                }
                exit;

            } else {
                $error = "Password salah!";
            }

        } else {
            $error = "Username tidak ditemukan!";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Pengarsipan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .login-card {
            max-width: 420px;
            margin: 80px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
            background: #ffffff;
        }
        .logo {
            display: block;
            margin: 0 auto 15px auto;
            width: 80px;
        }
        .password-wrapper {
            position: relative;
        }
       .toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    width: 26px;
    height: 26px;
}

.toggle-password .eye {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    transition: all 0.3s ease;
}

/* Default */
.eye-close {
    opacity: 0;
    transform: scale(0.6) rotate(-20deg);
}

/* Aktif */
.toggle-password.active .eye-open {
    opacity: 0;
    transform: scale(0.6) rotate(20deg);
}

.toggle-password.active .eye-close {
    opacity: 1;
    transform: scale(1) rotate(0deg);
}
    </style>
</head>
<body>

<div class="login-card">

    <img src="assets/img/tangerang.png" class="logo" alt="Logo">

    <h4 class="text-center mb-3">Login Sistem Pengarsipan</h4>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required autofocus>
        </div>

        <div class="mb-3">
    <label class="form-label">Password</label>
    <div class="password-wrapper">
        <input type="password" name="password" id="password-field" class="form-control" required>
        <span class="toggle-password" id="togglePassword">
            <span class="eye eye-close">👁</span>
            <span class="eye eye-open">🙈</span>
        </span>
    </div>
</div>


        <button type="submit" class="btn btn-primary w-100">Login</button>
          <div class="text-center mt-3">
              <a href="reset_password.php" class="text-decoration-none">
                  Lupa password?
    </a>
</div>

    </form>

</div>

<script>
const toggle = document.getElementById("togglePassword");
const password = document.getElementById("password-field");

toggle.addEventListener("click", () => {
    const isPassword = password.type === "password";
    password.type = isPassword ? "text" : "password";
    toggle.classList.toggle("active");
});
</script>


</body>
</html>

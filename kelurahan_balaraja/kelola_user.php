<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'config/db.php';

$msg = "";

// =========================
// TAMBAH USER
// =========================
if (isset($_POST['tambah_user'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $insert = mysqli_query($conn, "INSERT INTO users (nama, username, password, role) 
                                   VALUES ('$nama', '$username', '$password', '$role')");

    $msg = $insert ? "User berhasil ditambahkan!" : "Gagal menambahkan user: " . mysqli_error($conn);
}

// =========================
// UPDATE USER
// =========================
if (isset($_POST['edit_user'])) {
    $id = $_POST['id_user'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $update = mysqli_query($conn, "UPDATE users SET 
            nama='$nama',
            username='$username',
            role='$role',
            password='$password'
            WHERE id_user='$id'");
    } else {
        $update = mysqli_query($conn, "UPDATE users SET 
            nama='$nama',
            username='$username',
            role='$role'
            WHERE id_user='$id'");
    }
     $fotoName = null;
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $fotoName = time() . "_" . rand(1000,9999) . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/user/" . $fotoName);
    }

    $msg = $update ? "User berhasil diperbarui!" : "Gagal update user: " . mysqli_error($conn);
}

// =========================
// HAPUS USER
// =========================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id_user='$id'");
    $msg = "Data User sudah Update!";
}

// =========================
// AMBIL DAFTAR USER
// =========================
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola User - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between mb-3 align-items-center">
        <a href="dashboard_admin.php" class="btn btn-secondary">← Kembali</a>
        <h4 class="m-0">Kelola User</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            Tambah User
        </button>
    </div>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-info"><?= $msg ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?= $row['id_user'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['username'] ?></td>
                        <td><span class="badge bg-info"><?= $row['role'] ?></span></td>

                        <td>
                            <!-- OPEN MODAL EDIT -->
                            <button
                                class="btn btn-warning btn-sm"
                                onclick="openEditModal(
                                    '<?= $row['id_user'] ?>',
                                    '<?= addslashes($row['nama']) ?>',
                                    '<?= addslashes($row['username']) ?>',
                                    '<?= $row['role'] ?>'
                                )"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEdit">
                                Edit
                            </button>

                            <!-- DELETE -->
                            <a href="?hapus=<?= $row['id_user'] ?>"
                               onclick="return confirm('Hapus user ini?')"
                               class="btn btn-danger btn-sm">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ===================================== -->
<!-- MODAL EDIT USER (GLOBAL) -->
<!-- ===================================== -->
<div class="modal fade" id="modalEdit">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5>Edit User</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <input type="hidden" name="id_user" id="edit_id">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" id="edit_nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" id="edit_username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" id="edit_role" class="form-control">
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Password Baru (opsional)</label>
                    <input type="password" name="password" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                </div>

            </div>

            <div class="modal-footer">
                <button type="submit" name="edit_user" class="btn btn-warning">Simpan Perubahan</button>
            </div>

        </form>
    </div>
</div>

<!-- ===================================== -->
<!-- MODAL TAMBAH USER -->
<!-- ===================================== -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">

            <div class="modal-header">
                <h5>Tambah User Baru</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                    </select>
                </div>

            </div>

            <div class="modal-footer">
                <button type="submit" name="tambah_user" class="btn btn-primary">Tambah</button>
            </div>

        </form>
    </div>
</div>

<script>
function openEditModal(id, nama, username, role) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_username').value = username;
    document.getElementById('edit_role').value = role;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

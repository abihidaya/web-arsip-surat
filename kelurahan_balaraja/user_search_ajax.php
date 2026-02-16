<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<title>Pencarian User (AJAX)</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.container { max-width: 1100px; }
.table-avatar img { width:40px; height:40px; object-fit:cover; border-radius:50%; }
</style>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="m-0">Pencarian & Kelola User</h4>
        <div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">+ Tambah User</button>
            <a href="dashboard_admin.php" class="btn btn-secondary">← Dashboard</a>
        </div>
    </div>

    <div class="card mb-3 shadow-sm p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <input id="searchInput" type="search" class="form-control" placeholder="Cari username / nama ..." autofocus>
            </div>
            <div class="col-md-3">
                <select id="roleFilter" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                </select>
            </div>
            <div class="col-md-3 text-end">
                <small class="text-muted">Hasil akan muncul otomatis saat mengetik</small>
            </div>
        </div>
    </div>

    <div id="alertPlaceholder"></div>

    <div class="card shadow-sm">
        <div class="card-body p-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th style="width:5%">No</th>
                            <th>Foto</th>
                            <th>Username</th>
                            <th>Nama</th>
                            <th>Role</th>
                            <th style="width:18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="resultBody">
                        <!-- diisi by JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Create -->
<div class="modal fade" id="modalCreate" tabindex="-1">
  <div class="modal-dialog">
    <form id="formCreate" class="modal-content" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title">Tambah User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <div id="createMsg"></div>
          <div class="mb-3">
              <label>Nama</label>
              <input name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
              <label>Username</label>
              <input name="username" class="form-control" required>
          </div>
          <div class="mb-3">
              <label>Password</label>
              <input name="password" type="password" class="form-control" required>
          </div>
          <div class="mb-3">
              <label>Role</label>
              <select name="role" class="form-select">
                  <option value="petugas">Petugas</option>
                  <option value="admin">Admin</option>
              </select>
          </div>
          <div class="mb-3">
              <label>Foto (opsional)</label>
              <input name="foto" type="file" accept="image/*" class="form-control">
          </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary" type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog">
    <form id="formEdit" class="modal-content" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
          <div id="editMsg"></div>
          <input type="hidden" name="id_user" id="edit_id">
          <div class="mb-3">
              <label>Nama</label>
              <input name="nama" id="edit_nama" class="form-control" required>
          </div>
          <div class="mb-3">
              <label>Username</label>
              <input name="username" id="edit_username" class="form-control" required>
          </div>
          <div class="mb-3">
              <label>Password Baru (kosong = tidak berubah)</label>
              <input name="password" type="password" class="form-control">
          </div>
          <div class="mb-3">
              <label>Role</label>
              <select name="role" id="edit_role" class="form-select">
                  <option value="petugas">Petugas</option>
                  <option value="admin">Admin</option>
              </select>
          </div>
          <div class="mb-3">
              <label>Foto (opsional gantikan)</label>
              <input name="foto" type="file" accept="image/*" class="form-control">
              <div id="currentFoto" class="mt-2"></div>
          </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-warning" type="submit">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const resultBody = document.getElementById('resultBody');
const searchInput = document.getElementById('searchInput');
const roleFilter = document.getElementById('roleFilter');
const alertPlaceholder = document.getElementById('alertPlaceholder');

let timer = null;

function showAlert(msg, type='success') {
    alertPlaceholder.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>`;
    setTimeout(()=> alertPlaceholder.innerHTML='', 4000);
}

async function fetchUsers(q='', role='') {
    const params = new URLSearchParams({ q, role });
    const res = await fetch('api/user_search.php?'+params.toString());
    const data = await res.json();
    renderTable(data);
}

function renderTable(data) {
    if (!Array.isArray(data)) { resultBody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Terjadi kesalahan</td></tr>'; return; }
    if (data.length === 0) {
        resultBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Tidak ada data</td></tr>';
        return;
    }
    let html = '';
    data.forEach((u,i) => {
        html += `<tr class="text-center">
            <td>${i+1}</td>
            <td class="table-avatar">${u.foto ? `<img src="uploads/${u.foto}" alt="">` : '<span class="text-secondary">-</span>'}</td>
            <td>${u.username}</td>
            <td>${u.nama}</td>
            <td><span class="badge bg-${u.role==='admin'?'danger':'success'}">${u.role}</span></td>
            <td>
                <button class="btn btn-sm btn-info me-1" onclick="openEdit(${u.id_user})">Edit</button>
                <button class="btn btn-sm btn-danger" onclick="doDelete(${u.id_user})">Hapus</button>
            </td>
        </tr>`;
    });
    resultBody.innerHTML = html;
}

// realtime search
searchInput.addEventListener('input', ()=> {
    clearTimeout(timer);
    timer = setTimeout(()=> fetchUsers(searchInput.value.trim(), roleFilter.value), 250);
});
roleFilter.addEventListener('change', ()=> fetchUsers(searchInput.value.trim(), roleFilter.value));

// initial load
fetchUsers();

// Create user
document.getElementById('formCreate').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const form = e.currentTarget;
    const fd = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    const res = await fetch('api/user_create.php', { method:'POST', body: fd });
    const json = await res.json();
    btn.disabled = false;
    if (json.success) {
        showAlert(json.message, 'success');
        form.reset();
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalCreate'));
        modal.hide();
        fetchUsers(searchInput.value.trim(), roleFilter.value);
    } else {
        document.getElementById('createMsg').innerHTML = `<div class="alert alert-danger">${json.message}</div>`;
    }
});

// Open edit modal and fill data
async function openEdit(id) {
    const res = await fetch('api/user_get.php?id=' + id);
    const json = await res.json();
    if (!json.success) { showAlert(json.message, 'danger'); return; }
    const u = json.data;
    document.getElementById('edit_id').value = u.id_user;
    document.getElementById('edit_nama').value = u.nama;
    document.getElementById('edit_username').value = u.username;
    document.getElementById('edit_role').value = u.role;
    document.getElementById('currentFoto').innerHTML = u.foto ? `<img src="uploads/${u.foto}" width="80" class="rounded">` : '';
    const modal = new bootstrap.Modal(document.getElementById('modalEdit'));
    modal.show();
}

// Update user
document.getElementById('formEdit').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const form = e.currentTarget;
    const fd = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    const res = await fetch('api/user_update.php', { method:'POST', body: fd });
    const json = await res.json();
    btn.disabled = false;
    if (json.success) {
        showAlert(json.message, 'success');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalEdit'));
        modal.hide();
        fetchUsers(searchInput.value.trim(), roleFilter.value);
    } else {
        document.getElementById('editMsg').innerHTML = `<div class="alert alert-danger">${json.message}</div>`;
    }
});

// Delete
async function doDelete(id) {
    if (!confirm('Yakin ingin menghapus user ini?')) return;
    const res = await fetch('api/user_delete.php?id=' + id, { method:'POST' });
    const json = await res.json();
    if (json.success) {
        showAlert(json.message, 'success');
        fetchUsers(searchInput.value.trim(), roleFilter.value);
    } else {
        showAlert(json.message, 'danger');
    }
}
</script>
</body>
</html>

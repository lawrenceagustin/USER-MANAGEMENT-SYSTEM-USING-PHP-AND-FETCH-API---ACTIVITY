<?php
require_once 'db.php';
if (empty($_SESSION['user'])) {
    header('Location: login.php'); exit;
}
if (!$_SESSION['user']['is_admin']) {
    header('Location: index.php'); exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="p-4">
<div class="container">
    <h2>All Users</h2>

    <div class="mb-3">
        <input id="search" class="form-control" placeholder="Search by username or name...">
    </div>

    <div class="mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Add User</button>
    </div>

    <table class="table table-bordered" id="usersTable">
        <thead>
            <tr><th>ID</th><th>Username</th><th>First</th><th>Last</th><th>Is Admin</th><th>Date Added</th></tr>
        </thead>
        <tbody id="usersBody"></tbody>
    </table>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addUserForm" class="p-3">
        <div class="modal-header"><h5 class="modal-title">Add User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2"><label>Username</label><input class="form-control" id="add_username"></div>
          <div class="mb-2"><label>First name</label><input class="form-control" id="add_firstname"></div>
          <div class="mb-2"><label>Last name</label><input class="form-control" id="add_lastname"></div>
          <div class="mb-2"><label>Password</label><input type="password" class="form-control" id="add_password"></div>
          <div class="mb-2 form-check">
            <input type="checkbox" class="form-check-input" id="add_is_admin"><label class="form-check-label">Is admin</label>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
          <button class="btn btn-primary" type="submit">Add User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="core.js"></script>
<script>
async function loadUsers() {
    const res = await apiPost('get_users', {});
    if (!res.ok) {
        Swal.fire('Error', res.data.error || 'Could not load users', 'error');
        return;
    }
    const users = res.data.users || [];
    const tbody = document.getElementById('usersBody');
    tbody.innerHTML = '';
    users.forEach(u => {
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${u.id}</td>
                        <td>${u.username}</td>
                        <td>${u.firstname}</td>
                        <td>${u.lastname}</td>
                        <td>${u.is_admin==1 ? 'Yes' : 'No'}</td>
                        <td>${u.date_added}</td>`;
        tbody.appendChild(tr);
    });
}

document.getElementById('search').addEventListener('input', function(){
    const q = this.value.toLowerCase();
    document.querySelectorAll('#usersBody tr').forEach(tr => {
        const text = tr.textContent.toLowerCase();
        tr.style.display = text.includes(q) ? '' : 'none';
    });
});

document.getElementById('addUserForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const username = document.getElementById('add_username').value.trim();
    const firstname = document.getElementById('add_firstname').value.trim();
    const lastname = document.getElementById('add_lastname').value.trim();
    const password = document.getElementById('add_password').value;
    const is_admin = document.getElementById('add_is_admin').checked ? 1 : 0;

    if (!username || !firstname || !lastname || !password) {
        return Swal.fire('Validation', 'All fields are required.', 'error');
    }
    if (password.length < 8) return Swal.fire('Validation', 'Password must be at least 8 characters.', 'error');

    const res = await apiPost('add_user', { username, firstname, lastname, password, is_admin });
    if (res.ok) {
        Swal.fire('Success', res.data.message || 'User added', 'success');
        const modalEl = document.getElementById('addModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();
        loadUsers();
    } else {
        Swal.fire('Error', res.data.error || 'Add user failed', 'error');
    }
});

loadUsers();
</script>
</body>
</html>

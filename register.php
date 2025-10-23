<?php
require_once 'db.php';
if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="p-4">
<div class="container">
    <h2>Register</h2>
    <form id="registerForm">
        <div class="mb-2">
            <label>Username</label>
            <input class="form-control" id="username" />
        </div>
        <div class="mb-2">
            <label>First name</label>
            <input class="form-control" id="firstname" />
        </div>
        <div class="mb-2">
            <label>Last name</label>
            <input class="form-control" id="lastname" />
        </div>
        <div class="mb-2">
            <label>Password</label>
            <input type="password" class="form-control" id="password" />
        </div>
        <div class="mb-2">
            <label>Confirm Password</label>
            <input type="password" class="form-control" id="confirm_password" />
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="is_admin">
            <label class="form-check-label" for="is_admin">
                Register as Admin
            </label>
        </div>

        <button class="btn btn-primary" type="submit">Register</button>
        <a href="login.php" class="btn btn-link">Login</a>
    </form>
</div>

<script src="core.js"></script>
<script>
document.getElementById('registerForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const username = document.getElementById('username').value.trim();
    const firstname = document.getElementById('firstname').value.trim();
    const lastname = document.getElementById('lastname').value.trim();
    const password = document.getElementById('password').value;
    const confirm_password = document.getElementById('confirm_password').value;
    const is_admin = document.getElementById('is_admin').checked ? 1 : 0;

    if (!username || !firstname || !lastname || !password || !confirm_password) {
        return Swal.fire('Validation', 'All fields are required.', 'error');
    }
    if (password.length < 8) return Swal.fire('Validation', 'Password must be at least 8 characters.', 'error');
    if (password !== confirm_password) return Swal.fire('Validation', 'Passwords do not match.', 'error');

    const check = await apiPost('check_username', { username });
    if (check.ok && check.data.exists) {
        return Swal.fire('Username', 'Username already taken.', 'error');
    }

    const res = await apiPost('register', { username, firstname, lastname, password, confirm_password, is_admin });
    if (res.ok) {
        Swal.fire('Success', 'Registered successfully. You can now login.', 'success').then(() => {
            window.location.href = 'login.php';
        });
    } else {
        Swal.fire('Error', res.data.error || 'Registration failed.', 'error');
    }
});
</script>
</body>
</html>

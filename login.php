<?php
require_once 'db.php';
if (!empty($_SESSION['user'])) {
    header('Location: index.php'); exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="p-4">
<div class="container">
    <h2>Login</h2>
    <form id="loginForm">
        <div class="mb-2"><label>Username</label><input id="username" class="form-control" /></div>
        <div class="mb-2"><label>Password</label><input type="password" id="password" class="form-control" /></div>
        <button class="btn btn-primary" type="submit">Login</button>
        <a href="register.php" class="btn btn-link">Register</a>
    </form>
</div>

<script src="core.js"></script>
<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;

    if (!username || !password) return Swal.fire('Validation', 'Username and password are required.', 'error');

    const res = await apiPost('login', { username, password });
    if (res.ok) {
        Swal.fire('Success', 'Logged in.', 'success').then(() => {
            window.location.href = 'index.php';
        });
    } else {
        Swal.fire('Error', res.data.error || 'Login failed', 'error');
    }
});
</script>
</body>
</html>

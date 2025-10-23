<?php
require_once 'db.php';
if (empty($_SESSION['user'])) {
    header('Location: login.php'); exit;
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Index</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>Hello there, <?php echo htmlspecialchars($user['username']); ?>.</h2>
    <p>Welcome <?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>.</p>
    <p>
        <a href="all_users.php">All users</a> |
        <a href="#" id="logoutBtn">Logout</a>
    </p>
</div>

<script src="core.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('logoutBtn').addEventListener('click', async function(e){
    e.preventDefault();
    const res = await apiPost('logout', {});
    if (res.ok) {
        location.href = 'login.php';
    } else {
        Swal.fire('Error', res.data.error || 'Logout failed', 'error');
    }
});
</script>
</body>
</html>

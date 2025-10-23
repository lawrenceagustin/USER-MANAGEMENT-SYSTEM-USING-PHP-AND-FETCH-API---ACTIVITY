<?php
header('Content-Type: application/json');
require_once 'db.php';

$body = file_get_contents('php://input');
$data = json_decode($body, true);
$action = $_GET['action'] ?? ($data['action'] ?? null);

function json_error($msg, $code = 400) {
    http_response_code($code);
    echo json_encode(['error' => $msg]);
    exit;
}

function json_ok($payload = []) {
    echo json_encode($payload);
    exit;
}

if ($action === 'check_username') {
    if (empty($data['username'])) json_error('Username is required.');
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$data['username']]);
    $exists = $stmt->fetch() ? true : false;
    json_ok(['exists' => $exists]);
}

if ($action === 'register') {
    $u = trim($data['username'] ?? '');
    $f = trim($data['firstname'] ?? '');
    $l = trim($data['lastname'] ?? '');
    $pw = $data['password'] ?? '';
    $pw2 = $data['confirm_password'] ?? '';
    $is_admin = isset($data['is_admin']) && $data['is_admin'] ? 1 : 0;

    if ($u === '' || $f === '' || $l === '' || $pw === '' || $pw2 === '') {
        json_error('All fields are required.');
    }
    if (strlen($pw) < 8) json_error('Password must be at least 8 characters.');
    if ($pw !== $pw2) json_error('Passwords do not match.');

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$u]);
    if ($stmt->fetch()) json_error('Username already taken.');

    $hash = password_hash($pw, PASSWORD_DEFAULT);

    $count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $is_admin = ($count == 0) ? 1 : 0;

    $ins = $pdo->prepare("INSERT INTO users (username, firstname, lastname, password, is_admin) VALUES (?, ?, ?, ?, ?)");
    $ins->execute([$u, $f, $l, $hash, $is_admin]);


    json_ok(['message' => 'Registered successfully.']);
}

if ($action === 'login') {
    $u = trim($data['username'] ?? '');
    $pw = $data['password'] ?? '';

    if ($u === '' || $pw === '') json_error('Username and password are required.');

    $stmt = $pdo->prepare("SELECT id, username, password, is_admin, firstname, lastname FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$u]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) json_error('Invalid username or password.');

    if (!password_verify($pw, $user['password'])) json_error('Invalid username or password.');

    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'username' => $user['username'],
        'is_admin' => (bool)$user['is_admin'],
        'firstname' => $user['firstname'],
        'lastname' => $user['lastname']
    ];

    json_ok(['message' => 'Logged in successfully.']);
}

if ($action === 'logout') {
    session_unset();
    session_destroy();
    json_ok(['message' => 'Logged out.']);
}

if ($action === 'get_users') {
    if (empty($_SESSION['user'])) json_error('Not authenticated', 401);
    if (!$_SESSION['user']['is_admin']) json_error('Unauthorized', 403);

    $q = $pdo->query("SELECT id, username, firstname, lastname, is_admin, date_added FROM users ORDER BY id ASC");
    $users = $q->fetchAll(PDO::FETCH_ASSOC);
    json_ok(['users' => $users]);
}

if ($action === 'add_user') {
    if (empty($_SESSION['user'])) json_error('Not authenticated', 401);
    if (!$_SESSION['user']['is_admin']) json_error('Unauthorized', 403);

    $u = trim($data['username'] ?? '');
    $f = trim($data['firstname'] ?? '');
    $l = trim($data['lastname'] ?? '');
    $pw = $data['password'] ?? '';
    $is_admin = isset($data['is_admin']) && $data['is_admin'] ? 1 : 0;

    if ($u === '' || $f === '' || $l === '' || $pw === '') json_error('All fields are required.');
    if (strlen($pw) < 8) json_error('Password must be at least 8 characters.');

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$u]);
    if ($stmt->fetch()) json_error('Username already taken.');

    $hash = password_hash($pw, PASSWORD_DEFAULT);
    $ins = $pdo->prepare("INSERT INTO users (username, firstname, lastname, password, is_admin) VALUES (?, ?, ?, ?, ?)");
    $ins->execute([$u, $f, $l, $hash, $is_admin]);

    json_ok(['message' => 'User added.']);
}

json_error('Invalid action or no action provided.', 400);
?>

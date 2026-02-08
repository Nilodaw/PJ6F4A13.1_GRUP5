<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

function start_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function is_logged(): bool {
    start_session();
    return isset($_SESSION['user']);
}

function require_login(): void {
    if (!is_logged()) {
        redirect('/login.php'); // ✅ antes /public/login.php
    }
}

function require_role(string $role): void {
    require_login();
    if (($_SESSION['user']['tipus'] ?? '') !== $role) {
        redirect('/error.php'); // ✅ antes /public/error.php
    }
}

function login_user(string $username, string $password): bool {
    start_session();

    $conn = db();
    $stmt = $conn->prepare("SELECT id, username, password_hash, tipus FROM Treballadors WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $res = $stmt->get_result();
    $u = $res->fetch_assoc();

    $stmt->close();
    $conn->close();

    if (!$u) return false;
    if ($u['password_hash'] === 'PENDING_HASH') return false;
    if (!password_verify($password, $u['password_hash'])) return false;

    $_SESSION['user'] = [
        'id' => (int)$u['id'],
        'username' => $u['username'],
        'tipus' => $u['tipus']
    ];
    return true;
}

function logout_user(): void {
    start_session();
    $_SESSION = [];
    session_destroy();
}

function current_username(): string {
    start_session();
    return $_SESSION['user']['username'] ?? '';
}

function current_role(): string {
    start_session();
    return $_SESSION['user']['tipus'] ?? '';
}

<?php
// Shared session + auth helpers. Included by login.php, api.php, ticket-app.php.
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Returns the logged-in user's row (id, name, email, coins, cash) or null.
 */
function current_user(mysqli $conn): ?array {
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $stmt = $conn->prepare("SELECT id, name, email, coins, cash FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $user ?: null;
}

/**
 * For pages that must not render without a logged-in user (e.g. ticket-app.php).
 * Redirects to login.php if nobody is signed in.
 */
function require_login_or_redirect(mysqli $conn): array {
    $user = current_user($conn);
    if (!$user) {
        header("Location: login.php");
        exit;
    }
    return $user;
}

/**
 * For api.php endpoints: same check but responds with JSON 401 instead of redirecting.
 */
function require_login_json(mysqli $conn): array {
    $user = current_user($conn);
    if (!$user) {
        http_response_code(401);
        echo json_encode(["ok" => false, "error" => "ยังไม่ได้เข้าสู่ระบบ"]);
        exit;
    }
    return $user;
}

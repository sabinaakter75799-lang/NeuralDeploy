<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__ . '/../config/db.php';
function respond(array $data, int $code=200): never {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function request_data(): array {
    $raw=file_get_contents('php://input');
    $json=json_decode($raw,true);
    return is_array($json) ? $json : ($_POST ?: []);
}
function method_is(string $method): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== $method) respond(['status'=>'error','message'=>'Method not allowed.'],405);
}
function require_login(): int {
    if (empty($_SESSION['user_id'])) respond(['status'=>'error','message'=>'Please log in first.'],401);
    return (int)$_SESSION['user_id'];
}
function require_role(array $roles): int {
    $id=require_login();
    if (!in_array($_SESSION['role'] ?? '',$roles,true)) respond(['status'=>'error','message'=>'You do not have permission for this action.'],403);
    return $id;
}

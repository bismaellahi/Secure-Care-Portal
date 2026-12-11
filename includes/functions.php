<?php
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf_token'] ?? '';
        if (!is_string($sent) || !hash_equals($_SESSION['csrf_token'] ?? '', $sent)) {
            http_response_code(419);
            exit('Session token expired. Go back and try again.');
        }
    }
}
function logged_in(): bool {
    return isset($_SESSION['user']);
}
function require_login(): void {
    if (!logged_in()) {
        header('Location: login.php');
        exit;
    }
}
function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function audit(string $action, ?int $recordId = null): void {
    if (!isset($_SESSION['user']['id'])) return;
    $stmt = db()->prepare('INSERT INTO audit_logs (user_id, action, record_id, ip_address) VALUES (?, ?, ?, ?)');
    $stmt->execute([$_SESSION['user']['id'], $action, $recordId, $_SERVER['REMOTE_ADDR'] ?? null]);
}
function encrypt_value(string $plain): string {
    if (!preg_match('/^[a-f0-9]{64}$/', APP_ENCRYPTION_KEY)) {
        throw new RuntimeException('Set APP_ENCRYPTION_KEY in config/config.php to 64 hexadecimal characters first.');
    }
    $key = hex2bin(APP_ENCRYPTION_KEY);
    $iv = random_bytes(12);
    $tag = '';
    $cipher = openssl_encrypt($plain, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    if ($cipher === false) throw new RuntimeException('Encryption failed.');
    return base64_encode($iv . $tag . $cipher);
}
function decrypt_value(string $encoded): string {
    if (!preg_match('/^[a-f0-9]{64}$/', APP_ENCRYPTION_KEY)) {
        throw new RuntimeException('Encryption key is not configured.');
    }
    $raw = base64_decode($encoded, true);
    if ($raw === false || strlen($raw) < 28) throw new RuntimeException('Invalid encrypted value.');
    $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', hex2bin(APP_ENCRYPTION_KEY), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
    if ($plain === false) throw new RuntimeException('Unable to decrypt this record.');
    return $plain;
}

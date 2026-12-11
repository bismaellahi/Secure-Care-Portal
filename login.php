<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Staff login';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=? LIMIT 1');
    $stmt->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        audit('login');
        header('Location: dashboard.php'); exit;
    }
    $error = 'Email or password is incorrect.';
}
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><span class="eyebrow">STAFF ACCESS</span><h1>Welcome back</h1><p>Sign in to access the staff dashboard.</p></div>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form class="form-card" method="post"><?= csrf_field() ?>
  <div class="field"><label>Email</label><input type="email" name="email" required></div>
  <div class="field"><label>Password</label><input type="password" name="password" required></div>
  <button class="btn btn-primary">Sign in</button>
  <p class="muted">No account yet? <a href="register.php">Create one</a></p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
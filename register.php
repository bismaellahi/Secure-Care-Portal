<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Create staff account';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter your name, a valid email and a password of at least 8 characters.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
            $stmt->execute([$name,$email,password_hash($password, PASSWORD_DEFAULT),'staff']);
            flash('Account created. You can now log in.');
            header('Location: login.php'); exit;
        } catch (PDOException $ex) { $error = 'This email may already be registered, or the database is not installed.'; }
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><span class="eyebrow">STAFF ACCESS</span><h1>Create account</h1><p>For local project demonstration only.</p></div>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form class="form-card" method="post"><?= csrf_field() ?>
  <div class="field"><label>Full name</label><input name="name" required></div>
  <div class="field"><label>Email</label><input type="email" name="email" required></div>
  <div class="field"><label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required></div>
  <button class="btn btn-primary">Create account</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
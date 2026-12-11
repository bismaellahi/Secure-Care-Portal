<?php $pageTitle = $pageTitle ?? 'Portal'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">S</span><span>secure<span class="brand-accent">care</span></span></a>
  <nav>
    <a href="index.php">Home</a>
    <a href="patient-intake.php">Patient form</a>
    <a href="opportunities.php">Opportunities</a>
    <?php if (logged_in()): ?>
      <a href="dashboard.php">Dashboard</a><a href="logout.php" class="nav-cta">Logout</a>
    <?php else: ?>
      <a href="login.php">Staff login</a><a href="register.php" class="nav-cta">Create account</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div>
<?php endif; ?>
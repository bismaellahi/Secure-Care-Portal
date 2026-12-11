<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$pageTitle = 'Dashboard';
$counts = ['patients'=>0,'scholarships'=>0,'internships'=>0];
foreach ($counts as $table => $unused) {
    try { $counts[$table] = (int)db()->query("SELECT COUNT(*) FROM `$table`")->fetchColumn(); } catch (Throwable $e) {}
}
audit('view_dashboard');
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><span class="eyebrow">STAFF WORKSPACE</span><h1>Hello, <?= e($_SESSION['user']['name']) ?></h1><p>Your project overview and quick links.</p></div>
<div class="feature-grid">
  <div class="feature-card"><span class="feature-icon">＋</span><h3><?= $counts['patients'] ?> patient records</h3><p>Sample patient symptom entries stored in the database.</p><a class="card-link" href="patient-intake.php">Open intake form →</a></div>
  <div class="feature-card"><span class="feature-icon">✧</span><h3><?= $counts['scholarships'] ?> scholarships</h3><p>Scholarship opportunities available in the portal.</p><a class="card-link" href="opportunities.php?type=scholarship">Browse →</a></div>
  <div class="feature-card"><span class="feature-icon">↗</span><h3><?= $counts['internships'] ?> internships</h3><p>Internship opportunities available in the portal.</p><a class="card-link" href="opportunities.php?type=internship">Browse →</a></div>
</div>
<div class="content-card"><strong>Signed in as:</strong> <?= e($_SESSION['user']['email']) ?><br><span class="muted">Role: <?= e($_SESSION['user']['role']) ?></span></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
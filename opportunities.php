<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Scholarships & internships';
$type = $_GET['type'] ?? 'all';
if (!in_array($type, ['all','scholarship','internship'], true)) $type = 'all';
$items = [];
try {
    if ($type === 'all') $items = db()->query('SELECT * FROM opportunities WHERE is_active=1 ORDER BY deadline IS NULL, deadline ASC')->fetchAll();
    else { $stmt = db()->prepare('SELECT * FROM opportunities WHERE is_active=1 AND type=? ORDER BY deadline IS NULL, deadline ASC'); $stmt->execute([$type]); $items = $stmt->fetchAll(); }
} catch (Throwable $e) {}
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><span class="eyebrow">STUDENT OPPORTUNITIES</span><h1>Find your next opportunity</h1><p>Explore scholarships and internships. Add real listings only after verifying their source and deadline.</p></div>
<div class="hero-actions" style="margin:0 0 24px"><a class="btn <?= $type==='all'?'btn-primary':'btn-light' ?>" href="opportunities.php">All</a><a class="btn <?= $type==='scholarship'?'btn-primary':'btn-light' ?>" href="?type=scholarship">Scholarships</a><a class="btn <?= $type==='internship'?'btn-primary':'btn-light' ?>" href="?type=internship">Internships</a></div>
<?php if (!$items): ?><div class="empty">No opportunities have been added yet. Sample opportunities can be inserted using the SQL file in the database folder.</div><?php else: ?>
<div class="list-grid"><?php foreach ($items as $item): ?><article class="opportunity"><span class="tag"><?= e(ucfirst($item['type'])) ?></span><h3><?= e($item['title']) ?></h3><p><?= e($item['description']) ?></p><div class="meta"><?= e($item['organization'] ?? 'Organization not specified') ?> · Deadline: <?= e($item['deadline'] ?: 'Not specified') ?></div><?php if (!empty($item['apply_url'])): ?><a class="card-link" href="<?= e($item['apply_url']) ?>" target="_blank" rel="noopener noreferrer">Application details →</a><?php endif; ?></article><?php endforeach; ?></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">PRIVATE • SECURE • STUDENT-FRIENDLY</span>
    <h1>Care, opportunities<br><span>and a safer tomorrow.</span></h1>
    <p>A single portal for secure patient symptom reporting, scholarship discovery and internship opportunities.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="patient-intake.php">Submit symptoms</a>
      <a class="btn btn-light" href="opportunities.php">Explore opportunities</a>
    </div>
  </div>
  <div class="hero-panel">
    <div class="panel-orbit">✦</div>
    <div class="panel-label">SECURE CARE PORTAL</div>
    <div class="panel-title">Your information<br>deserves protection.</div>
    <div class="panel-note">Demo portal · Use sample information only</div>
  </div>
</section>
<section class="section">
  <div class="section-heading"><span class="eyebrow">WHAT YOU CAN DO</span><h2>Everything in one place</h2></div>
  <div class="feature-grid">
    <a class="feature-card" href="patient-intake.php"><span class="feature-icon">＋</span><h3>Patient symptom log</h3><p>Submit symptoms through a simple form with input validation.</p><span class="card-link">Open patient form →</span></a>
    <a class="feature-card" href="opportunities.php?type=scholarship"><span class="feature-icon">✧</span><h3>Scholarships</h3><p>Find funding opportunities, eligibility details and deadlines.</p><span class="card-link">Find scholarships →</span></a>
    <a class="feature-card" href="opportunities.php?type=internship"><span class="feature-icon">↗</span><h3>Internships</h3><p>Explore internships, requirements and application links.</p><span class="card-link">Explore internships →</span></a>
  </div>
</section>
<section class="notice"><strong>Academic demonstration only.</strong> Do not enter real patient information. This project is for coursework and uses sample data.</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Patient symptom form';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $age = filter_var($_POST['age'] ?? '', FILTER_VALIDATE_INT);
    $phone = trim($_POST['phone'] ?? '');
    $symptoms = trim($_POST['symptoms'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $severity = $_POST['severity'] ?? '';
    if (!preg_match('/^[\p{L} ]{3,50}$/u', $name)) $errors[] = 'Name must contain 3–50 letters and spaces.';
    if ($age === false || $age < 0 || $age > 120) $errors[] = 'Age must be between 0 and 120.';
    if (!preg_match('/^03[0-9]{9}$/', $phone)) $errors[] = 'Enter a valid 11-digit Pakistani mobile number.';
    if ($symptoms === '' || mb_strlen($symptoms) > 1000) $errors[] = 'Please enter symptoms (maximum 1000 characters).';
    if (!in_array($severity, ['Low','Medium','High'], true)) $errors[] = 'Choose a valid severity.';
    if (!$errors) {
        try {
            $patientCode = 'PAT-' . strtoupper(bin2hex(random_bytes(4)));
            $keyConfigured = preg_match('/^[a-f0-9]{64}$/', APP_ENCRYPTION_KEY);
            if (!$keyConfigured) {
                $errors[] = 'Before saving records, configure the encryption key in config/config.php. See README.';
            } else {
                $stmt = db()->prepare('INSERT INTO patients (patient_code, name_encrypted, age, phone_encrypted, symptoms, duration, severity, triage_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$patientCode, encrypt_value($name), $age, encrypt_value($phone), $symptoms, $duration, $severity, 'Pending']);
                flash('Your sample entry was saved. Your patient ID is ' . $patientCode);
                header('Location: patient-intake.php'); exit;
            }
        } catch (Throwable $ex) {
            $errors[] = 'Could not save record. Check database setup and encryption key.';
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><span class="eyebrow">HEALTHCARE MODULE</span><h1>Patient symptom log</h1><p>Enter sample details. This coursework demo must not be used for real medical information.</p></div>
<?php foreach ($errors as $error): ?><div class="alert error"><?= e($error) ?></div><?php endforeach; ?>
<form class="form-card" method="post">
  <?= csrf_field() ?>
  <div class="form-grid">
    <div class="field"><label>Patient name</label><input name="name" required maxlength="50" value="<?= e($_POST['name'] ?? '') ?>"></div>
    <div class="field"><label>Age</label><input type="number" name="age" min="0" max="120" required value="<?= e($_POST['age'] ?? '') ?>"></div>
    <div class="field"><label>Pakistani mobile number</label><input name="phone" placeholder="03001234567" pattern="03[0-9]{9}" required value="<?= e($_POST['phone'] ?? '') ?>"></div>
    <div class="field"><label>Severity</label><select name="severity" required><option value="">Select severity</option><?php foreach (['Low','Medium','High'] as $s): ?><option <?= (($_POST['severity'] ?? '') === $s) ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
    <div class="field full"><label>Symptoms</label><textarea name="symptoms" maxlength="1000" required><?= e($_POST['symptoms'] ?? '') ?></textarea></div>
    <div class="field full"><label>How long have symptoms lasted?</label><input name="duration" maxlength="100" value="<?= e($_POST['duration'] ?? '') ?>" placeholder="e.g. 2 days"></div>
  </div>
  <button class="btn btn-primary" type="submit">Submit sample record</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
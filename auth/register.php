<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (is_logged_in())
  redirect(BASE_URL . '/index.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = clean($_POST['name'] ?? '');
  $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';
  $role = in_array($_POST['role'] ?? '', ['buyer', 'agent']) ? $_POST['role'] : 'buyer';
  $phone = clean($_POST['phone'] ?? '');

  if (!$name || !$email || !$password)
    $errors[] = 'All required fields must be filled.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors[] = 'Invalid email address.';
  if (strlen($password) < 6)
    $errors[] = 'Password must be at least 6 characters.';
  if ($password !== $confirm)
    $errors[] = 'Passwords do not match.';

  if (empty($errors)) {
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
      $errors[] = 'An account with that email already exists.';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $agentStatus = ($role === 'agent') ? 'pending' : null;
      $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, agent_status) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->execute([$name, $email, $hash, $role, $phone, $agentStatus]);

      if ($role === 'agent') {
        set_flash('success', 'Account created! Your agent account is pending admin approval before you can post listings.');
      } else {
        set_flash('success', 'Account created! Please log in.');
      }
      redirect(BASE_URL . '/auth/login.php');
    }
  }
}

$user = current_user();
$pageTitle = 'Sign Up';
require_once '../includes/header.php';

?>
<div class="container py-5 auth-wrapper">
  <div class="row justify-content-center w-100">
    <div class="col-md-6 col-lg-5">
      <div class="auth-card">
        <h4 class="fw-bold text-center mb-1">Create an Account</h4>
        <p class="text-muted text-center small mb-4">Join EstateHub as a buyer or list properties as an agent</p>

        <?php foreach ($errors as $e): ?>
          <div class="alert alert-danger py-2 small"><?= clean($e) ?></div>
        <?php endforeach; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label small fw-semibold">I want to</label>
            <div class="d-flex gap-2">
              <label class="btn btn-outline-brand flex-fill">
                <input type="radio" name="role" value="buyer" class="d-none" checked> Browse & Buy
              </label>
              <label class="btn btn-outline-brand flex-fill">
                <input type="radio" name="role" value="agent" class="d-none"> List Properties
              </label>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Full Name</label>
            <input type="text" name="name" class="form-control" required value="<?= clean($_POST['name'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" required value="<?= clean($_POST['email'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= clean($_POST['phone'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>
          <button class="btn btn-brand w-100">Create Account</button>
        </form>
        <p class="text-center small mt-3 mb-0">Already have an account? <a href="login.php">Log in</a></p>
      </div>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('input[name="role"]').forEach(r => {
    r.addEventListener('change', () => {
      document.querySelectorAll('label.btn-outline-brand').forEach(l => l.classList.remove('active'));
      r.closest('label').classList.add('active');
    });
  });
  document.querySelector('input[name="role"]:checked').closest('label').classList.add('active');
</script>
<?php require_once '../includes/footer.php'; ?>
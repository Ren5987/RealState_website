<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (is_logged_in())
  redirect(BASE_URL . '/index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $u = $stmt->fetch();

  if (!$u || !password_verify($password, $u['password'])) {
    $error = 'Invalid email or password.';
  } elseif ($u['status'] === 'banned') {
    $error = 'This account has been suspended. Contact support.';
  } elseif ($u['role'] === 'agent' && $u['agent_status'] === 'pending') {
    $error = 'Your agent account is still pending admin approval.';
  } elseif ($u['role'] === 'agent' && $u['agent_status'] === 'rejected') {
    $error = 'Your agent application was not approved. Contact support.';
  } else {
    $_SESSION['user_id'] = $u['id'];
    set_flash('success', 'Welcome back, ' . $u['name'] . '!');
    if ($u['role'] === 'admin')
      redirect(BASE_URL . '/admin/dashboard.php');
    if ($u['role'] === 'agent')
      redirect(BASE_URL . '/agent/dashboard.php');
    redirect(BASE_URL . '/user/dashboard.php');
  }
}
$user = current_user();

$pageTitle = 'Login';
require_once '../includes/header.php';
?>
<div class="container py-5 auth-wrapper">
  <div class="row justify-content-center w-100">
    <div class="col-md-5">
      <div class="auth-card">
        <h4 class="fw-bold text-center mb-1">Welcome Back</h4>
        <p class="text-muted text-center small mb-4">Log in to your EstateHub account</p>

        <?php if ($error): ?>
          <div class="alert alert-danger py-2 small"><?= clean($error) ?></div><?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button class="btn btn-brand w-100">Log In</button>
        </form>
        <p class="text-center small mt-3 mb-1">Don't have an account? <a href="register.php">Sign up</a></p>
        <p class="text-center text-muted auth-demo-hint" style="font-size:.75rem;">Demo: admin@realestate.com /
          Admin@123 &middot; agent@realestate.com / Agent@123</p>
      </div>
    </div>
  </div>
</div>
<?php require_once '../includes/footer.php'; ?>
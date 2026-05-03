<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
session_start();

if (isCustomerLoggedIn()) redirect(BASE_URL . '/customer/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM customers WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $customer = $stmt->get_result()->fetch_assoc();

    if ($customer && password_verify($password, $customer['password'])) {
        if ($customer['account_status'] === 'terminated') {
            $error = 'Your account has been terminated. Please contact support.';
        } else {
            $_SESSION['customer_id']   = $customer['id'];
            $_SESSION['customer_name'] = $customer['full_name'];
            redirect(BASE_URL . '/customer/dashboard.php');
        }
    } else {
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Customer Login — TeleoCRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    body { background: linear-gradient(135deg, #0d1b2a 0%, #1a3a5c 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; }
    .login-card { background:#fff; border-radius:16px; padding:40px; width:100%; max-width:420px; box-shadow:0 20px 60px rgba(0,0,0,.3); }
    .brand { font-size:28px; font-weight:800; color:#1a6cf5; text-align:center; margin-bottom:4px; }
    .brand span { color:#0d1b2a; }
    .form-control:focus { border-color:#1a6cf5; box-shadow:0 0 0 3px rgba(26,108,245,.1); }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="brand">Teleo<span>CRM</span></div>
    <p class="text-center text-muted mb-4" style="font-size:13px;">Customer Portal — Sign in to your account</p>

    <?php if ($error): ?>
      <div class="alert alert-danger py-2 mb-3" style="font-size:13px;"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Email Address</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required/>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" required/>
        </div>
      </div>
      <button type="submit" class="btn btn-primary text-white w-100 py-2">Sign In</button>
    </form>
    <p class="text-center mt-3 text-muted" style="font-size:12px;">Demo: ali@example.com / password</p>
    <hr/>
    <p class="text-center text-muted mb-0" style="font-size:12px;">Admin? <a href="<?= BASE_URL ?>/admin/login.php">Go to Admin Portal</a></p>
  </div>
</body>
</html>

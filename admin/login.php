<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
session_start();

if (isAdminLoggedIn()) redirect(BASE_URL . '/admin/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? OR email = ? LIMIT 1");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        $_SESSION['admin_role'] = $admin['role'];
        redirect(BASE_URL . '/admin/dashboard.php');
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Admin Login — TeleoCRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    body { background: #0d1b2a; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    .login-card { background: #fff; border-radius: 16px; padding: 40px; width: 100%; max-width: 420px; }
    .brand { font-size: 28px; font-weight: 800; color: #1a6cf5; text-align: center; margin-bottom: 6px; }
    .brand span { color: #0d1b2a; }
    .subtitle { text-align: center; color: #64748b; font-size: 13px; margin-bottom: 28px; }
    .form-control:focus { border-color: #1a6cf5; box-shadow: 0 0 0 3px rgba(26,108,245,.1); }
    .btn-login { background: #1a6cf5; border: none; width: 100%; padding: 12px; font-size: 15px; border-radius: 8px; }
    .btn-login:hover { background: #1558d0; }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="brand">Teleo<span>CRM</span></div>
    <div class="subtitle">Admin Portal — Sign in to continue</div>

    <?php if ($error): ?>
      <div class="alert alert-danger py-2 mb-3" style="font-size:13px;"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold" style="font-size:13px;">Username or Email</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="username" class="form-control" placeholder="admin" required/>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold" style="font-size:13px;">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required/>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-login text-white">Sign In</button>
    </form>
   <p class="text-center mt-3 text-muted" style="font-size:12px;">Default: admin / password</p>
<hr/>
<p class="text-center mb-0" style="font-size:13px;">
  Not an admin? 
  <a href="<?= BASE_URL ?>/customer/login.php" style="color:#1a6cf5;font-weight:600;">
    Go to Customer Portal →
  </a>
</p>
  </div>
</body>
</html>

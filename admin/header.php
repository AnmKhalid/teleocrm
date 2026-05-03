<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
session_start();
requireAdmin();

$admin = null;
$res = $conn->query("SELECT * FROM admins WHERE id = " . (int)$_SESSION['admin_id']);
if ($res) $admin = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title><?= $pageTitle ?? 'Admin' ?> — TeleoCRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    :root {
      --sidebar-bg: #0d1b2a;
      --sidebar-accent: #1a6cf5;
      --topbar-bg: #ffffff;
    }
    body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }
    .sidebar {
      width: 240px; min-height: 100vh; background: var(--sidebar-bg);
      position: fixed; top: 0; left: 0; z-index: 1000; padding-top: 0;
    }
    .sidebar-brand {
      background: var(--sidebar-accent); padding: 18px 20px;
      font-size: 20px; font-weight: 700; color: #fff; letter-spacing: .03em;
      border-bottom: 1px solid #1a3a5c;
    }
    .sidebar-brand span { color: #a8d4ff; }
    .sidebar .nav-link {
      color: #8bafc8; padding: 10px 20px; border-radius: 0;
      font-size: 14px; display: flex; align-items: center; gap: 10px;
      transition: all .15s;
    }
    .sidebar .nav-link:hover, .sidebar .nav-link.active {
      color: #fff; background: rgba(26,108,245,.25);
      border-left: 3px solid var(--sidebar-accent);
    }
    .sidebar .nav-section {
      font-size: 10px; text-transform: uppercase; letter-spacing: .1em;
      color: #3a5a78; padding: 16px 20px 6px; font-weight: 600;
    }
    .main-content { margin-left: 240px; padding: 0; }
    .topbar {
      background: #fff; border-bottom: 1px solid #e2e8f0;
      padding: 14px 28px; display: flex; justify-content: space-between;
      align-items: center; position: sticky; top: 0; z-index: 900;
    }
    .page-body { padding: 28px; }
    .stat-card {
      background: #fff; border-radius: 12px; padding: 24px;
      border: 1px solid #e2e8f0; transition: transform .2s;
    }
    .stat-card:hover { transform: translateY(-2px); }
    .stat-card .icon {
      width: 48px; height: 48px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 22px;
    }
    .card { border: 1px solid #e2e8f0; border-radius: 12px; }
    .card-header { background: #fff; border-bottom: 1px solid #e2e8f0; font-weight: 600; }
    .table th { font-size: 12px; text-transform: uppercase; letter-spacing: .05em; color: #64748b; }
    .btn-primary { background: var(--sidebar-accent); border-color: var(--sidebar-accent); }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <div class="sidebar-brand">Teleo<span>CRM</span></div>
  <nav class="mt-2">
    <div class="nav-section">Main</div>
    <a href="<?= BASE_URL ?>/admin/dashboard.php" class="nav-link <?= ($pageTitle=='Dashboard')?'active':'' ?>">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="nav-section">Customers</div>
    <a href="<?= BASE_URL ?>/admin/customers.php" class="nav-link <?= (strpos($pageTitle,'Customer')!==false)?'active':'' ?>">
      <i class="bi bi-people"></i> All Customers
    </a>
    <a href="<?= BASE_URL ?>/admin/add_customer.php" class="nav-link">
      <i class="bi bi-person-plus"></i> Add Customer
    </a>

    <div class="nav-section">Services</div>
    <a href="<?= BASE_URL ?>/admin/packages.php" class="nav-link <?= (strpos($pageTitle,'Package')!==false)?'active':'' ?>">
      <i class="bi bi-box-seam"></i> Packages
    </a>
    <a href="<?= BASE_URL ?>/admin/billing.php" class="nav-link <?= (strpos($pageTitle,'Billing')!==false)?'active':'' ?>">
      <i class="bi bi-receipt"></i> Billing
    </a>
    <a href="<?= BASE_URL ?>/admin/generate_bill.php" class="nav-link">
      <i class="bi bi-plus-circle"></i> Generate Bill
    </a>
    <a href="<?= BASE_URL ?>/admin/complaints.php" class="nav-link <?= (strpos($pageTitle,'Complaint')!==false)?'active':'' ?>">
      <i class="bi bi-chat-left-dots"></i> Complaints
    </a>

    <div class="nav-section">Account</div>
    <a href="<?= BASE_URL ?>/admin/logout.php" class="nav-link">
      <i class="bi bi-box-arrow-left"></i> Logout
    </a>
  </nav>
</div>

<!-- Main -->
<div class="main-content">
  <div class="topbar">
    <h5 class="mb-0 fw-600"><?= $pageTitle ?? '' ?></h5>
    <div class="d-flex align-items-center gap-3">
      <span class="text-muted" style="font-size:13px;"><?= date('l, d M Y') ?></span>
      <div class="d-flex align-items-center gap-2">
        <div style="width:32px;height:32px;background:#1a6cf5;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;font-weight:700;">
          <?= strtoupper(substr($admin['full_name'] ?? 'A', 0, 1)) ?>
        </div>
        <span style="font-size:13px;"><?= htmlspecialchars($admin['full_name'] ?? 'Admin') ?></span>
      </div>
    </div>
  </div>
  <div class="page-body">

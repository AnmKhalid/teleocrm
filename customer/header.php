<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
session_start();
requireCustomer();

$cid = (int)$_SESSION['customer_id'];
$customer = $conn->query("SELECT c.*, p.name as package_name, p.data_gb, p.calls_minutes, p.sms_count FROM customers c LEFT JOIN packages p ON c.package_id=p.id WHERE c.id=$cid")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title><?= $pageTitle ?? 'My Account' ?> — TeleoCRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <style>
    body { background:#f0f4f8; font-family:'Segoe UI',sans-serif; }
    .topnav { background:#0d1b2a; padding:0 28px; }
    .topnav .navbar-brand { color:#00a8ff!important; font-weight:800; font-size:20px; }
    .topnav .nav-link { color:#8bafc8!important; font-size:13px; padding:18px 14px!important; }
    .topnav .nav-link:hover, .topnav .nav-link.active { color:#fff!important; border-bottom:2px solid #1a6cf5; }
    .page-body { padding:28px; }
    .card { border:1px solid #e2e8f0; border-radius:12px; }
    .card-header { background:#fff; border-bottom:1px solid #e2e8f0; font-weight:600; }
    .info-card { background:#fff; border-radius:12px; padding:20px 24px; border:1px solid #e2e8f0; }
    .status-bar { background:#0d1b2a; color:#8bafc8; font-size:12px; padding:6px 28px; display:flex; justify-content:space-between; }
  </style>
</head>
<body>
<div class="status-bar">
  <span><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($customer['full_name']) ?></span>
  <span><?= statusBadge($customer['account_status']) ?> &nbsp; <?= statusBadge($customer['account_type']) ?></span>
</div>
<nav class="navbar topnav">
  <a class="navbar-brand" href="#">Teleo<span style="color:#fff">CRM</span></a>
  <div class="d-flex">
    <a href="<?= BASE_URL ?>/customer/dashboard.php" class="nav-link <?= ($pageTitle=='Dashboard')?'active':'' ?>"><i class="bi bi-house me-1"></i>Dashboard</a>
    <a href="<?= BASE_URL ?>/customer/my_package.php" class="nav-link <?= ($pageTitle=='My Package')?'active':'' ?>"><i class="bi bi-box-seam me-1"></i>My Package</a>
    <a href="<?= BASE_URL ?>/customer/complaints.php" class="nav-link <?= (strpos($pageTitle,'Complaint')!==false)?'active':'' ?>"><i class="bi bi-chat-left-dots me-1"></i>Complaints</a>
    <a href="<?= BASE_URL ?>/customer/billing.php" class="nav-link <?= ($pageTitle=='Billing')?'active':'' ?>"><i class="bi bi-receipt me-1"></i>Billing</a>
    <a href="<?= BASE_URL ?>/customer/edit_profile.php" class="nav-link <?= ($pageTitle=='Edit Profile')?'active':'' ?>"><i class="bi bi-person-gear me-1"></i>My Profile</a>
    <a href="<?= BASE_URL ?>/customer/package_request.php" class="nav-link <?= ($pageTitle=='Package Change Request')?'active':'' ?>"><i class="bi bi-arrow-repeat me-1"></i>Change Package</a>
    <a href="<?= BASE_URL ?>/customer/logout.php" class="nav-link"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </div>
</nav>
<div class="page-body">

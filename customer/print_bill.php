<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
session_start();

// Works for both admin and customer
$isAdmin    = isset($_SESSION['admin_id']);
$isCustomer = isset($_SESSION['customer_id']);
if (!$isAdmin && !$isCustomer) {
    header('Location: ../customer/login.php'); exit;
}

$id   = (int)($_GET['id'] ?? 0);
$bill = $conn->query("
    SELECT b.*, c.full_name, c.phone, c.email, c.cnic, c.address, c.city,
           p.name as package_name
    FROM billing b
    JOIN customers c ON b.customer_id = c.id
    LEFT JOIN packages p ON c.package_id = p.id
    WHERE b.id = $id
")->fetch_assoc();

if (!$bill) { die('Bill not found.'); }
if ($isCustomer && $bill['customer_id'] != $_SESSION['customer_id']) { die('Access denied.'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Bill #<?= $id ?> — TeleoCRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }
    .bill-wrapper { max-width: 720px; margin: 30px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,.1); }
    .bill-header { background: #0d1b2a; color: #fff; padding: 32px 40px; }
    .bill-header .brand { font-size: 28px; font-weight: 800; color: #00a8ff; }
    .bill-header .brand span { color: #fff; }
    .bill-body { padding: 32px 40px; }
    .bill-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
    .bill-total { background: #0d1b2a; color: #fff; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
    .status-paid { background: #dcfce7; color: #16a34a; padding: 4px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; }
    .status-unpaid { background: #fee2e2; color: #dc2626; padding: 4px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; }
    @media print {
      body { background: #fff; }
      .no-print { display: none !important; }
      .bill-wrapper { box-shadow: none; margin: 0; }
    }
  </style>
</head>
<body>

<!-- Print/Back buttons -->
<div class="no-print text-center py-3 d-flex justify-content-center gap-3">
  <button onclick="window.print()" class="btn btn-primary px-4">
    <i class="bi bi-printer me-2"></i>Print / Save as PDF
  </button>
  <button onclick="history.back()" class="btn btn-outline-secondary px-4">← Back</button>
</div>

<div class="bill-wrapper">
  <!-- Header -->
  <div class="bill-header">
    <div class="d-flex justify-content-between align-items-start">
      <div>
        <div class="brand">Teleo<span>CRM</span></div>
        <div style="color:#8bafc8;font-size:13px;margin-top:4px;">Telecom Customer Management</div>
      </div>
      <div class="text-end">
        <div style="font-size:22px;font-weight:700;">INVOICE</div>
        <div style="color:#8bafc8;font-size:13px;">Bill #<?= str_pad($id, 6, '0', STR_PAD_LEFT) ?></div>
      </div>
    </div>
  </div>

  <div class="bill-body">
    <!-- Customer + Bill info -->
    <div class="row mb-4">
      <div class="col-6">
        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:8px;">Billed To</div>
        <div class="fw-bold" style="font-size:15px;"><?= htmlspecialchars($bill['full_name']) ?></div>
        <div style="font-size:13px;color:#64748b;"><?= htmlspecialchars($bill['phone']) ?></div>
        <div style="font-size:13px;color:#64748b;"><?= htmlspecialchars($bill['email']) ?></div>
        <div style="font-size:13px;color:#64748b;">CNIC: <?= htmlspecialchars($bill['cnic']) ?></div>
        <?php if ($bill['address']): ?>
        <div style="font-size:13px;color:#64748b;"><?= htmlspecialchars($bill['address']) ?>, <?= htmlspecialchars($bill['city']) ?></div>
        <?php endif; ?>
      </div>
      <div class="col-6 text-end">
        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:8px;">Bill Details</div>
        <div style="font-size:13px;"><span class="text-muted">Issue Date:</span> <strong><?= date('d M Y', strtotime($bill['created_at'])) ?></strong></div>
        <div style="font-size:13px;"><span class="text-muted">Due Date:</span> <strong><?= date('d M Y', strtotime($bill['due_date'])) ?></strong></div>
        <?php if ($bill['paid_date']): ?>
        <div style="font-size:13px;"><span class="text-muted">Paid On:</span> <strong><?= date('d M Y', strtotime($bill['paid_date'])) ?></strong></div>
        <?php endif; ?>
        <div class="mt-2">
          <span class="<?= $bill['status']=='paid'?'status-paid':'status-unpaid' ?>">
            <?= strtoupper($bill['status']) ?>
          </span>
        </div>
      </div>
    </div>

    <hr/>

    <!-- Bill items -->
    <table class="table mb-0">
      <thead style="background:#f8fafc;">
        <tr>
          <th style="font-size:12px;text-transform:uppercase;letter-spacing:.05em;color:#64748b;">Description</th>
          <th style="font-size:12px;text-transform:uppercase;letter-spacing:.05em;color:#64748b;">Package</th>
          <th class="text-end" style="font-size:12px;text-transform:uppercase;letter-spacing:.05em;color:#64748b;">Amount</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><?= htmlspecialchars($bill['description'] ?? 'Monthly Telecom Bill') ?></td>
          <td style="font-size:13px;color:#64748b;"><?= htmlspecialchars($bill['package_name'] ?? '—') ?></td>
          <td class="text-end fw-bold"><?= formatPKR($bill['amount']) ?></td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Total -->
  <div class="bill-total">
    <div style="font-size:15px;color:#8bafc8;">Total Amount Due</div>
    <div style="font-size:28px;font-weight:800;color:#00a8ff;"><?= formatPKR($bill['amount']) ?></div>
  </div>

  <!-- Footer note -->
  <div style="padding:16px 40px;background:#f8fafc;font-size:12px;color:#94a3b8;text-align:center;">
    For queries contact support · TeleoCRM Billing System · <?= date('Y') ?>
  </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
</body>
</html>

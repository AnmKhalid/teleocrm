<?php
$pageTitle = 'Billing';
require_once 'header.php';

$status = sanitize($conn, $_GET['status'] ?? '');
$where  = $status ? "WHERE b.status='$status'" : "";

$bills = $conn->query("
    SELECT b.*, c.full_name, c.phone
    FROM billing b
    JOIN customers c ON b.customer_id = c.id
    $where
    ORDER BY b.created_at DESC
");

// Mark paid
if (isset($_GET['mark_paid'])) {
    $bid = (int)$_GET['mark_paid'];
    $conn->query("UPDATE billing SET status='paid', paid_date=CURDATE() WHERE id=$bid");
    redirect(BASE_URL . '/admin/billing.php');
}

// Summary
$totalUnpaid = $conn->query("SELECT SUM(amount) as s FROM billing WHERE status='unpaid'")->fetch_assoc()['s'] ?? 0;
$totalPaid   = $conn->query("SELECT SUM(amount) as s FROM billing WHERE status='paid'")->fetch_assoc()['s'] ?? 0;
?>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="stat-card">
      <div class="d-flex align-items-center gap-3">
        <div class="icon bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle"></i></div>
        <div><div style="font-size:12px;color:#64748b;">Collected</div>
          <div style="font-size:20px;font-weight:700;">PKR <?= number_format($totalPaid,0) ?></div></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="stat-card">
      <div class="d-flex align-items-center gap-3">
        <div class="icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-circle"></i></div>
        <div><div style="font-size:12px;color:#64748b;">Outstanding</div>
          <div style="font-size:20px;font-weight:700;">PKR <?= number_format($totalUnpaid,0) ?></div></div>
      </div>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="unpaid" <?= $status=='unpaid'?'selected':'' ?>>Unpaid</option>
          <option value="paid" <?= $status=='paid'?'selected':'' ?>>Paid</option>
          <option value="overdue" <?= $status=='overdue'?'selected':'' ?>>Overdue</option>
        </select>
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button class="btn btn-primary text-white flex-fill">Filter</button>
        <a href="billing.php" class="btn btn-outline-secondary flex-fill">Clear</a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header px-4 py-3">Billing Records (<?= $bills->num_rows ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr><th>#</th><th>Customer</th><th>Amount</th><th>Description</th><th>Due Date</th><th>Paid Date</th><th>Status</th><th>Action</th></tr>
      </thead>
      <tbody>
      <?php if ($bills->num_rows === 0): ?>
        <tr><td colspan="8" class="text-center py-4 text-muted">No billing records</td></tr>
      <?php else: while ($b = $bills->fetch_assoc()): ?>
      <tr>
        <td class="text-muted" style="font-size:12px;">#<?= $b['id'] ?></td>
        <td>
          <div class="fw-semibold" style="font-size:13px;"><?= htmlspecialchars($b['full_name']) ?></div>
          <small class="text-muted"><?= htmlspecialchars($b['phone']) ?></small>
        </td>
        <td class="fw-bold"><?= formatPKR($b['amount']) ?></td>
        <td style="font-size:12px;"><?= htmlspecialchars($b['description'] ?? '—') ?></td>
        <td><small><?= date('d M Y', strtotime($b['due_date'])) ?></small></td>
        <td><small><?= $b['paid_date'] ? date('d M Y', strtotime($b['paid_date'])) : '—' ?></small></td>
        <td><?= statusBadge($b['status']) ?></td>
        <td>
          <?php if ($b['status'] !== 'paid'): ?>
            <a href="billing.php?mark_paid=<?= $b['id'] ?>" class="btn btn-sm btn-success text-white"
               onclick="return confirm('Mark as paid?')">Mark Paid</a>
          <?php endif; ?>
          <a href="<?= BASE_URL ?>/print_bill.php?id=<?= $b['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-printer"></i>
          </a>
        </td>
      </tr>
      <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'footer.php'; ?>

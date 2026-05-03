<?php
$pageTitle = 'Billing';
require_once 'header.php';

$bills     = $conn->query("SELECT * FROM billing WHERE customer_id=$cid ORDER BY created_at DESC");
$totalPaid = $conn->query("SELECT SUM(amount) as s FROM billing WHERE customer_id=$cid AND status='paid'")->fetch_assoc()['s'] ?? 0;
$totalDue  = $conn->query("SELECT SUM(amount) as s FROM billing WHERE customer_id=$cid AND status='unpaid'")->fetch_assoc()['s'] ?? 0;
?>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="info-card">
      <div style="font-size:12px;color:#64748b;">Total Paid</div>
      <div style="font-size:22px;font-weight:700;color:#22c55e;"><?= formatPKR($totalPaid) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-card">
      <div style="font-size:12px;color:#64748b;">Outstanding</div>
      <div style="font-size:22px;font-weight:700;color:#ef4444;"><?= formatPKR($totalDue) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-card">
      <div style="font-size:12px;color:#64748b;">Account Balance</div>
      <div style="font-size:22px;font-weight:700;color:#1a6cf5;"><?= formatPKR($customer['balance']) ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header px-4 py-3">Billing History</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr><th>#</th><th>Description</th><th>Amount</th><th>Due Date</th><th>Paid Date</th><th>Status</th><th>Print</th></tr>
      </thead>
      <tbody>
      <?php if ($bills->num_rows === 0): ?>
        <tr><td colspan="6" class="text-center py-4 text-muted">No billing history</td></tr>
      <?php else: while ($b = $bills->fetch_assoc()): ?>
      <tr>
        <td class="text-muted" style="font-size:12px;">#<?= $b['id'] ?></td>
        <td><?= htmlspecialchars($b['description'] ?? 'Monthly Bill') ?></td>
        <td class="fw-bold"><?= formatPKR($b['amount']) ?></td>
        <td><?= date('d M Y', strtotime($b['due_date'])) ?></td>
        <td><?= $b['paid_date'] ? date('d M Y', strtotime($b['paid_date'])) : '<span class="text-muted">—</span>' ?></td>
        <td><?= statusBadge($b['status']) ?></td>
        <td>
          <a href="<?= BASE_URL ?>/print_bill.php?id=<?= $b['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-printer"></i> Print
          </a>
        </td>
      </tr>
      <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

</div></body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>

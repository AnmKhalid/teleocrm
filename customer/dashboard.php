<?php
$pageTitle = 'Dashboard';
require_once 'header.php';

$unpaidBills   = $conn->query("SELECT COUNT(*) as c FROM billing WHERE customer_id=$cid AND status='unpaid'")->fetch_assoc()['c'];
$openComps     = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE customer_id=$cid AND status='open'")->fetch_assoc()['c'];
$totalBilled   = $conn->query("SELECT SUM(amount) as s FROM billing WHERE customer_id=$cid")->fetch_assoc()['s'] ?? 0;

$recentBills = $conn->query("SELECT * FROM billing WHERE customer_id=$cid ORDER BY created_at DESC LIMIT 4");
$recentComps = $conn->query("SELECT * FROM complaints WHERE customer_id=$cid ORDER BY created_at DESC LIMIT 4");
?>

<?php if ($customer['account_status'] === 'suspended'): ?>
<div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>Your account is <strong>suspended</strong>. Please contact support or pay outstanding bills.</div>
<?php endif; ?>

<!-- Info cards -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="info-card">
      <div class="d-flex align-items-center gap-3">
        <div style="width:48px;height:48px;background:#e8f4ff;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#1a6cf5;"><i class="bi bi-wallet2"></i></div>
        <div>
          <div style="font-size:12px;color:#64748b;">Account Balance</div>
          <div style="font-size:22px;font-weight:700;color:#0d1b2a;"><?= formatPKR($customer['balance']) ?></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-card">
      <div class="d-flex align-items-center gap-3">
        <div style="width:48px;height:48px;background:#fff5e5;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#f59e0b;"><i class="bi bi-receipt"></i></div>
        <div>
          <div style="font-size:12px;color:#64748b;">Unpaid Bills</div>
          <div style="font-size:22px;font-weight:700;color:#0d1b2a;"><?= $unpaidBills ?></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-card">
      <div class="d-flex align-items-center gap-3">
        <div style="width:48px;height:48px;background:#ffe8ec;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#ef4444;"><i class="bi bi-chat-left-dots"></i></div>
        <div>
          <div style="font-size:12px;color:#64748b;">Open Complaints</div>
          <div style="font-size:22px;font-weight:700;color:#0d1b2a;"><?= $openComps ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Package info -->
<div class="row g-3 mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header px-4 py-3">Current Package</div>
      <div class="card-body px-4">
        <?php if ($customer['package_name']): ?>
        <div class="row g-3">
          <div class="col-md-3"><div style="font-size:12px;color:#64748b;">Package</div><div class="fw-bold"><?= htmlspecialchars($customer['package_name']) ?></div></div>
          <div class="col-md-2"><div style="font-size:12px;color:#64748b;">Data</div><div class="fw-bold"><?= $customer['data_gb'] ?> GB</div></div>
          <div class="col-md-2"><div style="font-size:12px;color:#64748b;">Calls</div><div class="fw-bold"><?= number_format($customer['calls_minutes']) ?> mins</div></div>
          <div class="col-md-2"><div style="font-size:12px;color:#64748b;">SMS</div><div class="fw-bold"><?= number_format($customer['sms_count']) ?></div></div>
          <div class="col-md-3"><div style="font-size:12px;color:#64748b;">Type</div><?= statusBadge($customer['account_type']) ?></div>
        </div>
        <?php else: ?>
        <p class="text-muted mb-0">No package assigned. Please contact support.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Recent bills + complaints -->
<div class="row g-3">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
        <span>Recent Bills</span>
        <a href="<?= BASE_URL ?>/customer/billing.php" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="list-group list-group-flush">
        <?php while ($b = $recentBills->fetch_assoc()): ?>
        <div class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
          <div>
            <div style="font-size:13px;"><?= htmlspecialchars($b['description'] ?? 'Bill') ?></div>
            <small class="text-muted">Due: <?= date('d M Y', strtotime($b['due_date'])) ?></small>
          </div>
          <div class="text-end">
            <div class="fw-bold"><?= formatPKR($b['amount']) ?></div>
            <?= statusBadge($b['status']) ?>
          </div>
        </div>
        <?php endwhile; ?>
        <?php if ($recentBills->num_rows === 0): ?>
          <div class="list-group-item px-4 py-3 text-muted text-center">No bills yet</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
        <span>My Complaints</span>
        <a href="<?= BASE_URL ?>/customer/complaints.php" class="btn btn-sm btn-outline-danger">View All</a>
      </div>
      <div class="list-group list-group-flush">
        <?php while ($cp = $recentComps->fetch_assoc()): ?>
        <div class="list-group-item px-4 py-3 d-flex justify-content-between align-items-center">
          <div>
            <div style="font-size:13px;"><?= htmlspecialchars($cp['subject']) ?></div>
            <small class="text-muted"><?= ucfirst($cp['category']) ?> · <?= timeAgo($cp['created_at']) ?></small>
          </div>
          <?= statusBadge($cp['status']) ?>
        </div>
        <?php endwhile; ?>
        <?php if ($recentComps->num_rows === 0): ?>
          <div class="list-group-item px-4 py-3 text-muted text-center">No complaints</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</div></body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>

<?php
$pageTitle = 'Package Change Request';
require_once 'header.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requested_package = sanitize($conn, $_POST['requested_package']);
    $reason            = sanitize($conn, $_POST['reason']);
    $subject           = "Package Change Request — $requested_package";
    $description       = "I would like to change my package to: $requested_package\n\nReason: $reason";

    $stmt = $conn->prepare("INSERT INTO complaints (customer_id, subject, category, priority, description) VALUES (?, ?, 'package', 'medium', ?)");
    $stmt->bind_param("iss", $cid, $subject, $description);
    $stmt->execute() ? $success = 'Request submitted! Our team will process it within 24 hours.' : $error = $conn->error;
}

$packages = $conn->query("SELECT * FROM packages WHERE status='active' AND id != " . (int)($customer['package_id'] ?? 0) . " ORDER BY type, price");
?>

<div class="row justify-content-center">
<div class="col-lg-8">

  <?php if ($success): ?><div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= $success ?></div><?php endif; ?>
  <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

  <!-- Current package -->
  <div class="card mb-4">
    <div class="card-header px-4 py-3">Your Current Package</div>
    <div class="card-body px-4">
      <?php if ($customer['package_name']): ?>
      <div class="d-flex align-items-center gap-3">
        <div style="background:#e8f4ff;border-radius:10px;padding:14px;font-size:24px;color:#1a6cf5;"><i class="bi bi-box-seam"></i></div>
        <div>
          <div class="fw-bold fs-5"><?= htmlspecialchars($customer['package_name']) ?></div>
          <div class="text-muted" style="font-size:13px;"><?= $customer['data_gb'] ?> GB · <?= number_format($customer['calls_minutes']) ?> mins · <?= number_format($customer['sms_count']) ?> SMS</div>
        </div>
      </div>
      <?php else: ?>
        <p class="text-muted mb-0">No package currently assigned.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Request form -->
  <div class="card">
    <div class="card-header px-4 py-3">Request Package Change</div>
    <div class="card-body px-4 py-4">
      <form method="POST">
        <div class="mb-4">
          <label class="form-label fw-semibold">Select New Package *</label>
          <div class="row g-3">
            <?php while ($p = $packages->fetch_assoc()): ?>
            <div class="col-md-6">
              <label style="cursor:pointer;display:block;">
                <input type="radio" name="requested_package" value="<?= htmlspecialchars($p['name']) ?>" class="d-none pkg-radio" required/>
                <div class="pkg-card p-3 border rounded" style="transition:all .15s;">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="fw-bold"><?= htmlspecialchars($p['name']) ?></span>
                    <?= statusBadge($p['type']) ?>
                  </div>
                  <div class="fw-bold text-primary mb-1"><?= formatPKR($p['price']) ?>/month</div>
                  <div style="font-size:12px;color:#64748b;">
                    <?= $p['data_gb'] ?> GB · <?= number_format($p['calls_minutes']) ?> mins · <?= number_format($p['sms_count']) ?> SMS
                  </div>
                </div>
              </label>
            </div>
            <?php endwhile; ?>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label fw-semibold">Reason for Change</label>
          <textarea name="reason" class="form-control" rows="3" placeholder="Why do you want to change your package?"></textarea>
        </div>
        <button type="submit" class="btn btn-primary text-white px-4">Submit Request</button>
        <a href="dashboard.php" class="btn btn-outline-secondary ms-2 px-4">Cancel</a>
      </form>
    </div>
  </div>
</div>
</div>

<style>
.pkg-radio:checked + .pkg-card {
  border-color: #1a6cf5 !important;
  background: #f0f7ff;
}
.pkg-card:hover { border-color: #93c5fd !important; }
</style>
<script>
document.querySelectorAll('.pkg-radio').forEach(r => {
  r.addEventListener('change', () => {
    document.querySelectorAll('.pkg-card').forEach(c => c.style.borderColor = '');
    if (r.checked) r.nextElementSibling.style.borderColor = '#1a6cf5';
  });
});
</script>

</div></body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>

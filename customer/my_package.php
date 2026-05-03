<?php
$pageTitle = 'My Package';
require_once 'header.php';

$packages = $conn->query("SELECT * FROM packages WHERE status='active' ORDER BY type, price");
?>

<div class="row g-4">
  <!-- Current package -->
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header px-4 py-3">Current Package</div>
      <div class="card-body px-4 py-4">
        <?php if ($customer['package_name']): ?>
        <h5 class="fw-bold mb-3"><?= htmlspecialchars($customer['package_name']) ?></h5>
        <div class="row g-3">
          <?php foreach([
            ['bi-wifi','Data', $customer['data_gb'].' GB','#e8f4ff','#1a6cf5'],
            ['bi-telephone','Calls', number_format($customer['calls_minutes']).' mins','#e8fff0','#22c55e'],
            ['bi-chat','SMS', number_format($customer['sms_count']),'#fff5e5','#f59e0b'],
            ['bi-phone','Type', ucfirst($customer['account_type']),'#f5e8ff','#9333ea'],
          ] as [$icon,$label,$val,$bg,$color]): ?>
          <div class="col-6">
            <div style="background:<?= $bg ?>;border-radius:10px;padding:14px;text-align:center;">
              <i class="bi <?= $icon ?>" style="font-size:22px;color:<?= $color ?>;"></i>
              <div style="font-size:11px;color:#64748b;margin-top:6px;"><?= $label ?></div>
              <div style="font-size:16px;font-weight:700;color:#0d1b2a;"><?= $val ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="text-muted">No package currently assigned. Please contact support.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Available packages -->
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header px-4 py-3">Available Packages</div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>Package</th><th>Type</th><th>Price</th><th>Data</th><th>Calls</th><th>SMS</th></tr>
          </thead>
          <tbody>
          <?php while ($p = $packages->fetch_assoc()): ?>
          <tr class="<?= ($p['id'] == $customer['package_id']) ? 'table-primary' : '' ?>">
            <td>
              <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
              <?php if ($p['id'] == $customer['package_id']): ?>
                <span class="badge bg-primary" style="font-size:10px;">Current</span>
              <?php endif; ?>
            </td>
            <td><?= statusBadge($p['type']) ?></td>
            <td class="fw-bold"><?= formatPKR($p['price']) ?></td>
            <td><?= $p['data_gb'] ?> GB</td>
            <td><?= number_format($p['calls_minutes']) ?></td>
            <td><?= number_format($p['sms_count']) ?></td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <div class="card-body px-4 py-3">
        <small class="text-muted"><i class="bi bi-info-circle me-1"></i>To change your package, please contact our support team or submit a complaint.</small>
      </div>
    </div>
  </div>
</div>

</div></body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>

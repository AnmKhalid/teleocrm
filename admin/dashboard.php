<?php
$pageTitle = 'Dashboard';
require_once 'header.php';

// Stats
$totalCustomers  = $conn->query("SELECT COUNT(*) as c FROM customers")->fetch_assoc()['c'];
$activeCustomers = $conn->query("SELECT COUNT(*) as c FROM customers WHERE account_status='active'")->fetch_assoc()['c'];
$openComplaints  = $conn->query("SELECT COUNT(*) as c FROM complaints WHERE status='open'")->fetch_assoc()['c'];
$unpaidBills     = $conn->query("SELECT COUNT(*) as c FROM billing WHERE status='unpaid'")->fetch_assoc()['c'];
$totalRevenue    = $conn->query("SELECT SUM(amount) as s FROM billing WHERE status='paid'")->fetch_assoc()['s'] ?? 0;

// Recent customers
$recentCustomers = $conn->query("
    SELECT c.*, p.name as package_name
    FROM customers c
    LEFT JOIN packages p ON c.package_id = p.id
    ORDER BY c.created_at DESC LIMIT 5
");

// Recent complaints
$recentComplaints = $conn->query("
    SELECT cp.*, c.full_name
    FROM complaints cp
    JOIN customers c ON cp.customer_id = c.id
    ORDER BY cp.created_at DESC LIMIT 5
");
?>

<!-- Stat cards -->
<div class="row g-3 mb-4">
  <?php
  $stats = [
    ['Total Customers',  $totalCustomers,  'bi-people-fill',      'bg-primary bg-opacity-10 text-primary'],
    ['Active Accounts',  $activeCustomers, 'bi-check-circle-fill','bg-success bg-opacity-10 text-success'],
    ['Open Complaints',  $openComplaints,  'bi-exclamation-circle-fill','bg-danger bg-opacity-10 text-danger'],
    ['Unpaid Bills',     $unpaidBills,     'bi-receipt',          'bg-warning bg-opacity-10 text-warning'],
    ['Total Revenue',    'PKR ' . number_format($totalRevenue,0), 'bi-cash-stack', 'bg-info bg-opacity-10 text-info'],
  ];
  foreach ($stats as [$label, $value, $icon, $iconClass]): ?>
  <div class="col-md-4 col-xl">
    <div class="stat-card">
      <div class="d-flex align-items-center gap-3">
        <div class="icon <?= $iconClass ?>"><i class="bi <?= $icon ?>"></i></div>
        <div>
          <div style="font-size:12px;color:#64748b;"><?= $label ?></div>
          <div style="font-size:22px;font-weight:700;color:#0d1b2a;"><?= $value ?></div>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Recent customers + complaints -->
<div class="row g-3">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <span>Recent Customers</span>
        <a href="<?= BASE_URL ?>/admin/customers.php" class="btn btn-sm btn-primary text-white">View All</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light"><tr>
            <th>Name</th><th>Phone</th><th>Package</th><th>Status</th><th>Joined</th>
          </tr></thead>
          <tbody>
          <?php while ($c = $recentCustomers->fetch_assoc()): ?>
          <tr>
            <td>
              <a href="<?= BASE_URL ?>/admin/view_customer.php?id=<?= $c['id'] ?>" class="text-decoration-none fw-semibold">
                <?= htmlspecialchars($c['full_name']) ?>
              </a>
            </td>
            <td><?= htmlspecialchars($c['phone']) ?></td>
            <td><small><?= htmlspecialchars($c['package_name'] ?? 'No Package') ?></small></td>
            <td><?= statusBadge($c['account_status']) ?></td>
            <td><small class="text-muted"><?= date('d M Y', strtotime($c['joining_date'])) ?></small></td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <span>Recent Complaints</span>
        <a href="<?= BASE_URL ?>/admin/complaints.php" class="btn btn-sm btn-danger text-white">View All</a>
      </div>
      <div class="list-group list-group-flush">
        <?php while ($cp = $recentComplaints->fetch_assoc()): ?>
        <a href="<?= BASE_URL ?>/admin/view_complaint.php?id=<?= $cp['id'] ?>"
           class="list-group-item list-group-item-action px-4 py-3">
          <div class="d-flex justify-content-between">
            <span class="fw-semibold" style="font-size:13px;"><?= htmlspecialchars($cp['subject']) ?></span>
            <?= statusBadge($cp['status']) ?>
          </div>
          <small class="text-muted"><?= htmlspecialchars($cp['full_name']) ?> · <?= timeAgo($cp['created_at']) ?></small>
        </a>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once 'footer.php'; ?>

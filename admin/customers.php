<?php
$pageTitle = 'Customers';
require_once 'header.php';

// Search + filter
$search = sanitize($conn, $_GET['search'] ?? '');
$status = sanitize($conn, $_GET['status'] ?? '');
$type   = sanitize($conn, $_GET['type'] ?? '');

$where = "WHERE 1=1";
if ($search) $where .= " AND (c.full_name LIKE '%$search%' OR c.phone LIKE '%$search%' OR c.cnic LIKE '%$search%' OR c.email LIKE '%$search%')";
if ($status) $where .= " AND c.account_status = '$status'";
if ($type)   $where .= " AND c.account_type = '$type'";

$customers = $conn->query("
    SELECT c.*, p.name as package_name
    FROM customers c
    LEFT JOIN packages p ON c.package_id = p.id
    $where
    ORDER BY c.created_at DESC
");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div></div>
  <a href="<?= BASE_URL ?>/admin/add_customer.php" class="btn btn-primary text-white">
    <i class="bi bi-person-plus me-1"></i> Add Customer
  </a>
</div>

<!-- Filters -->
<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Search name, phone, CNIC, email..." value="<?= htmlspecialchars($search) ?>"/>
      </div>
      <div class="col-md-2">
        <select name="status" class="form-select">
          <option value="">All Status</option>
          <option value="active" <?= $status=='active'?'selected':'' ?>>Active</option>
          <option value="suspended" <?= $status=='suspended'?'selected':'' ?>>Suspended</option>
          <option value="terminated" <?= $status=='terminated'?'selected':'' ?>>Terminated</option>
        </select>
      </div>
      <div class="col-md-2">
        <select name="type" class="form-select">
          <option value="">All Types</option>
          <option value="prepaid" <?= $type=='prepaid'?'selected':'' ?>>Prepaid</option>
          <option value="postpaid" <?= $type=='postpaid'?'selected':'' ?>>Postpaid</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary text-white flex-fill">Filter</button>
        <a href="customers.php" class="btn btn-outline-secondary flex-fill">Clear</a>
      </div>
    </form>
  </div>
</div>

<!-- Table -->
<div class="card">
  <div class="card-header px-4 py-3">
    All Customers (<?= $customers->num_rows ?>)
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th><th>Name</th><th>CNIC</th><th>Phone</th>
          <th>Package</th><th>Type</th><th>Balance</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($customers->num_rows === 0): ?>
        <tr><td colspan="9" class="text-center py-4 text-muted">No customers found</td></tr>
      <?php else: while ($c = $customers->fetch_assoc()): ?>
      <tr>
        <td class="text-muted" style="font-size:12px;"><?= $c['id'] ?></td>
        <td>
          <div class="fw-semibold"><?= htmlspecialchars($c['full_name']) ?></div>
          <small class="text-muted"><?= htmlspecialchars($c['email']) ?></small>
        </td>
        <td style="font-size:12px;font-family:monospace;"><?= htmlspecialchars($c['cnic']) ?></td>
        <td><?= htmlspecialchars($c['phone']) ?></td>
        <td><small><?= htmlspecialchars($c['package_name'] ?? '—') ?></small></td>
        <td><?= statusBadge($c['account_type']) ?></td>
        <td class="fw-semibold"><?= formatPKR($c['balance']) ?></td>
        <td><?= statusBadge($c['account_status']) ?></td>
        <td>
          <div class="d-flex gap-1">
            <a href="view_customer.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary" title="View"><i class="bi bi-eye"></i></a>
            <a href="edit_customer.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
            <a href="delete_customer.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete"
               onclick="return confirm('Delete this customer?')"><i class="bi bi-trash"></i></a>
          </div>
        </td>
      </tr>
      <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'footer.php'; ?>

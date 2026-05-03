<?php
$pageTitle = 'Complaints';
require_once 'header.php';

$status   = sanitize($conn, $_GET['status'] ?? '');
$category = sanitize($conn, $_GET['category'] ?? '');
$where = "WHERE 1=1";
if ($status)   $where .= " AND cp.status='$status'";
if ($category) $where .= " AND cp.category='$category'";

$complaints = $conn->query("
    SELECT cp.*, c.full_name, c.phone
    FROM complaints cp
    JOIN customers c ON cp.customer_id = c.id
    $where
    ORDER BY cp.created_at DESC
");
?>

<div class="card mb-4">
  <div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-md-3">
        <select name="status" class="form-select">
          <option value="">All Status</option>
          <option value="open" <?= $status=='open'?'selected':'' ?>>Open</option>
          <option value="in_progress" <?= $status=='in_progress'?'selected':'' ?>>In Progress</option>
          <option value="resolved" <?= $status=='resolved'?'selected':'' ?>>Resolved</option>
          <option value="closed" <?= $status=='closed'?'selected':'' ?>>Closed</option>
        </select>
      </div>
      <div class="col-md-3">
        <select name="category" class="form-select">
          <option value="">All Categories</option>
          <?php foreach(['billing','network','sim','package','other'] as $cat): ?>
            <option value="<?= $cat ?>" <?= $category==$cat?'selected':'' ?>><?= ucfirst($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary text-white flex-fill">Filter</button>
        <a href="complaints.php" class="btn btn-outline-secondary flex-fill">Clear</a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header px-4 py-3">All Complaints (<?= $complaints->num_rows ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr><th>#</th><th>Customer</th><th>Subject</th><th>Category</th><th>Priority</th><th>Status</th><th>Date</th><th>Action</th></tr>
      </thead>
      <tbody>
      <?php if ($complaints->num_rows === 0): ?>
        <tr><td colspan="8" class="text-center py-4 text-muted">No complaints found</td></tr>
      <?php else: while ($cp = $complaints->fetch_assoc()): ?>
      <tr>
        <td class="text-muted" style="font-size:12px;">#<?= $cp['id'] ?></td>
        <td>
          <div class="fw-semibold" style="font-size:13px;"><?= htmlspecialchars($cp['full_name']) ?></div>
          <small class="text-muted"><?= htmlspecialchars($cp['phone']) ?></small>
        </td>
        <td style="font-size:13px;"><?= htmlspecialchars($cp['subject']) ?></td>
        <td><span class="badge bg-secondary"><?= ucfirst($cp['category']) ?></span></td>
        <td>
          <?php
          $pc = ['low'=>'success','medium'=>'warning','high'=>'danger'];
          echo "<span class='badge bg-{$pc[$cp['priority']]}'>" . ucfirst($cp['priority']) . "</span>";
          ?>
        </td>
        <td><?= statusBadge($cp['status']) ?></td>
        <td><small class="text-muted"><?= timeAgo($cp['created_at']) ?></small></td>
        <td><a href="view_complaint.php?id=<?= $cp['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
      </tr>
      <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once 'footer.php'; ?>

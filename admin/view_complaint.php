<?php
$pageTitle = 'View Complaint';
require_once 'header.php';

$id = (int)($_GET['id'] ?? 0);
$cp = $conn->query("SELECT cp.*, c.full_name, c.phone, c.email FROM complaints cp JOIN customers c ON cp.customer_id = c.id WHERE cp.id=$id")->fetch_assoc();
if (!$cp) { echo '<div class="alert alert-danger">Complaint not found.</div>'; require_once 'footer.php'; exit; }

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = sanitize($conn, $_POST['status']);
    $note   = sanitize($conn, $_POST['admin_note']);
    $conn->query("UPDATE complaints SET status='$status', admin_note='$note' WHERE id=$id");
    $success = 'Complaint updated.';
    $cp['status'] = $status;
    $cp['admin_note'] = $note;
}
?>

<div class="row">
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
        <span>Complaint #<?= $id ?></span>
        <?= statusBadge($cp['status']) ?>
      </div>
      <div class="card-body px-4 py-4">
        <?php if ($success): ?><div class="alert alert-success py-2"><?= $success ?></div><?php endif; ?>
        <h6 class="fw-bold mb-1"><?= htmlspecialchars($cp['subject']) ?></h6>
        <p class="text-muted" style="font-size:13px;"><?= nl2br(htmlspecialchars($cp['description'])) ?></p>
        <hr/>
        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Update Status</label>
              <select name="status" class="form-select">
                <?php foreach(['open','in_progress','resolved','closed'] as $s): ?>
                  <option value="<?= $s ?>" <?= $cp['status']==$s?'selected':'' ?>><?= ucfirst(str_replace('_',' ',$s)) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Admin Note / Response</label>
              <textarea name="admin_note" class="form-control" rows="4"><?= htmlspecialchars($cp['admin_note'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-primary text-white">Update Complaint</button>
              <a href="complaints.php" class="btn btn-outline-secondary ms-2">Back</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header px-4 py-3">Customer Info</div>
      <div class="card-body px-4">
        <div class="mb-2"><small class="text-muted">Name</small><div class="fw-semibold"><?= htmlspecialchars($cp['full_name']) ?></div></div>
        <div class="mb-2"><small class="text-muted">Phone</small><div><?= htmlspecialchars($cp['phone']) ?></div></div>
        <div class="mb-2"><small class="text-muted">Email</small><div><?= htmlspecialchars($cp['email']) ?></div></div>
        <div class="mb-2"><small class="text-muted">Category</small><div><?= ucfirst($cp['category']) ?></div></div>
        <div class="mb-2"><small class="text-muted">Priority</small><div><?= ucfirst($cp['priority']) ?></div></div>
        <div class="mb-2"><small class="text-muted">Submitted</small><div><?= date('d M Y, H:i', strtotime($cp['created_at'])) ?></div></div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'footer.php'; ?>

<?php
$pageTitle = 'My Complaints';
require_once 'header.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject  = sanitize($conn, $_POST['subject']);
    $category = sanitize($conn, $_POST['category']);
    $priority = sanitize($conn, $_POST['priority']);
    $desc     = sanitize($conn, $_POST['description']);

    $stmt = $conn->prepare("INSERT INTO complaints (customer_id,subject,category,priority,description) VALUES (?,?,?,?,?)");
    $stmt->bind_param("issss", $cid, $subject, $category, $priority, $desc);
    $stmt->execute();
    $success = 'Complaint submitted successfully! We will get back to you soon.';
}

$complaints = $conn->query("SELECT * FROM complaints WHERE customer_id=$cid ORDER BY created_at DESC");
?>

<?php if ($success): ?>
<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= $success ?></div>
<?php endif; ?>

<div class="row g-4">
  <!-- Submit form -->
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header px-4 py-3">Submit New Complaint</div>
      <div class="card-body px-4 py-4">
        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold">Subject *</label>
            <input type="text" name="subject" class="form-control" placeholder="Brief description of your issue" required/>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Category *</label>
            <select name="category" class="form-select" required>
              <option value="">Select category</option>
              <option value="billing">Billing Issue</option>
              <option value="network">Network Problem</option>
              <option value="sim">SIM Issue</option>
              <option value="package">Package Issue</option>
              <option value="other">Other</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Priority</label>
            <select name="priority" class="form-select">
              <option value="low">Low</option>
              <option value="medium" selected>Medium</option>
              <option value="high">High</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Description *</label>
            <textarea name="description" class="form-control" rows="5" placeholder="Please describe your issue in detail..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary text-white w-100">Submit Complaint</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Complaint history -->
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header px-4 py-3">My Complaints (<?= $complaints->num_rows ?>)</div>
      <div class="list-group list-group-flush">
        <?php if ($complaints->num_rows === 0): ?>
          <div class="list-group-item px-4 py-4 text-center text-muted">No complaints submitted yet</div>
        <?php else: while ($cp = $complaints->fetch_assoc()): ?>
        <div class="list-group-item px-4 py-3">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="fw-semibold" style="font-size:13px;"><?= htmlspecialchars($cp['subject']) ?></div>
              <small class="text-muted"><?= ucfirst($cp['category']) ?> · <?= date('d M Y', strtotime($cp['created_at'])) ?></small>
            </div>
            <?= statusBadge($cp['status']) ?>
          </div>
          <?php if ($cp['admin_note']): ?>
          <div class="mt-2 p-2 rounded" style="background:#f0f9f4;border-left:3px solid #22c55e;font-size:12px;">
            <strong>Support response:</strong> <?= htmlspecialchars($cp['admin_note']) ?>
          </div>
          <?php endif; ?>
        </div>
        <?php endwhile; endif; ?>
      </div>
    </div>
  </div>
</div>

</div></body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>

<?php
$pageTitle = 'Delete Customer';
require_once 'header.php';

$id = (int)($_GET['id'] ?? 0);
$customer = $conn->query("SELECT * FROM customers WHERE id=$id")->fetch_assoc();
if (!$customer) { echo '<div class="alert alert-danger">Customer not found.</div>'; require_once 'footer.php'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $conn->query("DELETE FROM customers WHERE id=$id");
    redirect(BASE_URL . '/admin/customers.php');
}
?>

<div class="row justify-content-center">
<div class="col-lg-6">
  <div class="card border-danger">
    <div class="card-header px-4 py-3 bg-danger text-white">
      <i class="bi bi-exclamation-triangle me-2"></i> Confirm Delete
    </div>
    <div class="card-body px-4 py-4 text-center">
      <div style="font-size:48px;color:#ef4444;margin-bottom:16px;"><i class="bi bi-person-x"></i></div>
      <h5 class="fw-bold">Are you sure?</h5>
      <p class="text-muted mb-1">You are about to permanently delete:</p>
      <p class="fw-bold fs-5"><?= htmlspecialchars($customer['full_name']) ?></p>
      <p class="text-muted" style="font-size:13px;">
        CNIC: <?= htmlspecialchars($customer['cnic']) ?> &nbsp;|&nbsp;
        Phone: <?= htmlspecialchars($customer['phone']) ?>
      </p>
      <div class="alert alert-warning py-2 mt-3" style="font-size:13px;">
        <i class="bi bi-info-circle me-1"></i>
        This will also delete all their bills and complaints. This cannot be undone.
      </div>
      <div class="d-flex gap-3 justify-content-center mt-4">
        <form method="POST">
          <button type="submit" name="confirm_delete" class="btn btn-danger px-4">
            Yes, Delete Permanently
          </button>
        </form>
        <a href="customers.php" class="btn btn-outline-secondary px-4">Cancel</a>
      </div>
    </div>
  </div>
</div>
</div>

<?php require_once 'footer.php'; ?>

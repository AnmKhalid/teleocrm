<?php
$pageTitle = 'Generate Bill';
require_once 'header.php';

$success = $error = '';

// Pre-select customer if coming from view page
$preselect = (int)($_GET['customer_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int)$_POST['customer_id'];
    $amount      = (float)$_POST['amount'];
    $due_date    = sanitize($conn, $_POST['due_date']);
    $description = sanitize($conn, $_POST['description']);

    if (!$customer_id) $error = 'Please select a customer';
    elseif ($amount <= 0) $error = 'Amount must be greater than 0';
    elseif (!$due_date) $error = 'Due date is required';
    else {
        $stmt = $conn->prepare("INSERT INTO billing (customer_id, amount, due_date, description, status) VALUES (?,?,?,?,'unpaid')");
        $stmt->bind_param("idss", $customer_id, $amount, $due_date, $description);
        $stmt->execute() ? $success = 'Bill generated successfully!' : $error = $conn->error;
    }
}

$customers = $conn->query("SELECT id, full_name, phone, account_type FROM customers WHERE account_status='active' ORDER BY full_name");
?>

<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
  <div class="card-header px-4 py-3">Generate New Bill</div>
  <div class="card-body px-4 py-4">

    <?php if ($success): ?><div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= $success ?> <a href="<?= BASE_URL ?>/admin/billing.php">View all bills</a></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
      <div class="row g-3">
        <div class="col-12">
          <label class="form-label fw-semibold">Select Customer *</label>
          <select name="customer_id" class="form-select" required>
            <option value="">-- Select Customer --</option>
            <?php while ($c = $customers->fetch_assoc()): ?>
              <option value="<?= $c['id'] ?>" <?= $preselect==$c['id']?'selected':'' ?>>
                <?= htmlspecialchars($c['full_name']) ?> — <?= htmlspecialchars($c['phone']) ?> (<?= $c['account_type'] ?>)
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Amount (PKR) *</label>
          <input type="number" name="amount" class="form-control" step="0.01" min="1" placeholder="e.g. 599" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Due Date *</label>
          <input type="date" name="due_date" class="form-control"
            value="<?= date('Y-m-d', strtotime('+15 days')) ?>" required/>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Description</label>
          <input type="text" name="description" class="form-control" placeholder="e.g. Monthly bill - May 2025, Package upgrade fee"/>
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
          <button type="submit" class="btn btn-primary text-white px-4">
            <i class="bi bi-receipt me-1"></i> Generate Bill
          </button>
          <a href="billing.php" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>
</div>
</div>

<?php require_once 'footer.php'; ?>

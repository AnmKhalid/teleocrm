<?php
$pageTitle = 'Packages';
require_once 'header.php';

$success = $error = '';

// Add package
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_package'])) {
    $name     = sanitize($conn, $_POST['name']);
    $type     = sanitize($conn, $_POST['type']);
    $price    = (float)$_POST['price'];
    $data     = (int)$_POST['data_gb'];
    $calls    = (int)$_POST['calls_minutes'];
    $sms      = (int)$_POST['sms_count'];
    $validity = (int)$_POST['validity_days'];
    $desc     = sanitize($conn, $_POST['description']);

    $stmt = $conn->prepare("INSERT INTO packages (name,type,price,data_gb,calls_minutes,sms_count,validity_days,description) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssdiiiis", $name,$type,$price,$data,$calls,$sms,$validity,$desc);
    $stmt->execute() ? $success = 'Package added!' : $error = $conn->error;
}

// Toggle status
if (isset($_GET['toggle'])) {
    $pid = (int)$_GET['toggle'];
    $conn->query("UPDATE packages SET status = IF(status='active','inactive','active') WHERE id=$pid");
    redirect(BASE_URL . '/admin/packages.php');
}

$packages = $conn->query("SELECT * FROM packages ORDER BY type, price");
?>

<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="row g-4">
  <!-- Add form -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header px-4 py-3">Add New Package</div>
      <div class="card-body px-4">
        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold">Package Name</label>
            <input type="text" name="name" class="form-control" required/>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Type</label>
            <select name="type" class="form-select">
              <option value="prepaid">Prepaid</option>
              <option value="postpaid">Postpaid</option>
            </select>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6"><label class="form-label fw-semibold">Price (PKR)</label>
              <input type="number" name="price" class="form-control" step="0.01" required/></div>
            <div class="col-6"><label class="form-label fw-semibold">Data (GB)</label>
              <input type="number" name="data_gb" class="form-control" required/></div>
            <div class="col-6"><label class="form-label fw-semibold">Calls (mins)</label>
              <input type="number" name="calls_minutes" class="form-control" required/></div>
            <div class="col-6"><label class="form-label fw-semibold">SMS</label>
              <input type="number" name="sms_count" class="form-control" required/></div>
            <div class="col-12"><label class="form-label fw-semibold">Validity (days)</label>
              <input type="number" name="validity_days" class="form-control" value="30" required/></div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="2"></textarea>
          </div>
          <button type="submit" name="add_package" class="btn btn-primary text-white w-100">Add Package</button>
        </form>
      </div>
    </div>
  </div>

  <!-- List -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header px-4 py-3">All Packages (<?= $packages->num_rows ?>)</div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr><th>Name</th><th>Type</th><th>Price</th><th>Data</th><th>Calls</th><th>SMS</th><th>Status</th><th>Toggle</th></tr>
          </thead>
          <tbody>
          <?php while ($p = $packages->fetch_assoc()): ?>
          <tr>
            <td class="fw-semibold"><?= htmlspecialchars($p['name']) ?></td>
            <td><?= statusBadge($p['type']) ?></td>
            <td><?= formatPKR($p['price']) ?></td>
            <td><?= $p['data_gb'] ?> GB</td>
            <td><?= number_format($p['calls_minutes']) ?></td>
            <td><?= number_format($p['sms_count']) ?></td>
            <td><?= statusBadge($p['status']) ?></td>
            <td>
              <a href="packages.php?toggle=<?= $p['id'] ?>"
                 class="btn btn-sm <?= $p['status']=='active'?'btn-outline-danger':'btn-outline-success' ?>">
                <?= $p['status']=='active'?'Disable':'Enable' ?>
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once 'footer.php'; ?>

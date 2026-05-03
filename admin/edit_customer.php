<?php
$pageTitle = 'Edit Customer';
require_once 'header.php';

$id = (int)($_GET['id'] ?? 0);
$customer = $conn->query("SELECT * FROM customers WHERE id=$id")->fetch_assoc();
if (!$customer) { echo '<div class="alert alert-danger">Customer not found.</div>'; require_once 'footer.php'; exit; }

$packages = $conn->query("SELECT * FROM packages WHERE status='active' ORDER BY type, price");
$errors = []; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($conn, $_POST['full_name']);
    $cnic    = sanitize($conn, $_POST['cnic']);
    $email   = sanitize($conn, $_POST['email']);
    $phone   = sanitize($conn, $_POST['phone']);
    $address = sanitize($conn, $_POST['address']);
    $city    = sanitize($conn, $_POST['city']);
    $pkg     = (int)$_POST['package_id'];
    $type    = sanitize($conn, $_POST['account_type']);
    $status  = sanitize($conn, $_POST['account_status']);
    $balance = (float)$_POST['balance'];

    if (!$name)  $errors[] = 'Full name required';
    if (!$cnic)  $errors[] = 'CNIC required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';

    // Update password only if filled
    $passwordSQL = '';
    if (!empty($_POST['password'])) {
        if (strlen($_POST['password']) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        } else {
            $newPass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $passwordSQL = ", password='$newPass'";
        }
    }

    if (empty($errors)) {
        $conn->query("UPDATE customers SET
            full_name='$name', cnic='$cnic', email='$email', phone='$phone',
            address='$address', city='$city', package_id=$pkg,
            account_type='$type', account_status='$status', balance=$balance
            $passwordSQL
            WHERE id=$id");
        $success = 'Customer updated successfully!';
        $customer = $conn->query("SELECT * FROM customers WHERE id=$id")->fetch_assoc();
    }
}
?>

<div class="row justify-content-center">
<div class="col-lg-9">
<div class="card">
  <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
    <span>Edit Customer — <?= htmlspecialchars($customer['full_name']) ?></span>
    <a href="customers.php" class="btn btn-sm btn-outline-secondary">← Back</a>
  </div>
  <div class="card-body px-4 py-4">

    <?php if ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php foreach ($errors as $e): ?>
      <div class="alert alert-danger py-2"><?= $e ?></div>
    <?php endforeach; ?>

    <form method="POST">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Full Name *</label>
          <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($customer['full_name']) ?>" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">CNIC *</label>
          <input type="text" name="cnic" class="form-control" value="<?= htmlspecialchars($customer['cnic']) ?>" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Email *</label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($customer['email']) ?>" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Phone *</label>
          <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($customer['phone']) ?>"/>
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold">Address</label>
          <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($customer['address'] ?? '') ?>"/>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">City</label>
          <select name="city" class="form-select">
            <?php foreach(['Karachi','Lahore','Islamabad','Peshawar','Quetta','Multan','Faisalabad','Rawalpindi','Sukkur','Hyderabad'] as $city): ?>
              <option <?= $customer['city']==$city?'selected':'' ?>><?= $city ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Account Type</label>
          <select name="account_type" class="form-select">
            <option value="prepaid"  <?= $customer['account_type']=='prepaid'?'selected':'' ?>>Prepaid</option>
            <option value="postpaid" <?= $customer['account_type']=='postpaid'?'selected':'' ?>>Postpaid</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Account Status</label>
          <select name="account_status" class="form-select">
            <option value="active"     <?= $customer['account_status']=='active'?'selected':'' ?>>Active</option>
            <option value="suspended"  <?= $customer['account_status']=='suspended'?'selected':'' ?>>Suspended</option>
            <option value="terminated" <?= $customer['account_status']=='terminated'?'selected':'' ?>>Terminated</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Balance (PKR)</label>
          <input type="number" name="balance" class="form-control" value="<?= $customer['balance'] ?>" step="0.01"/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Package</label>
          <select name="package_id" class="form-select">
            <option value="">No Package</option>
            <?php while($p = $packages->fetch_assoc()): ?>
              <option value="<?= $p['id'] ?>" <?= $customer['package_id']==$p['id']?'selected':'' ?>>
                <?= htmlspecialchars($p['name']) ?> — PKR <?= number_format($p['price'],0) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">New Password <small class="text-muted">(leave blank to keep current)</small></label>
          <input type="password" name="password" class="form-control" placeholder="Min 6 characters"/>
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
          <button type="submit" class="btn btn-primary text-white px-4">Save Changes</button>
          <a href="customers.php" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>
</div>
</div>

<?php require_once 'footer.php'; ?>

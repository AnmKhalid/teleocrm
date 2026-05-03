<?php
$pageTitle = 'Edit Profile';
require_once 'header.php';

$success = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone   = sanitize($conn, $_POST['phone']);
    $address = sanitize($conn, $_POST['address']);
    $city    = sanitize($conn, $_POST['city']);

    // Password change
    $passwordSQL = '';
    if (!empty($_POST['new_password'])) {
        if (!password_verify($_POST['current_password'], $customer['password'])) {
            $errors[] = 'Current password is incorrect';
        } elseif (strlen($_POST['new_password']) < 6) {
            $errors[] = 'New password must be at least 6 characters';
        } elseif ($_POST['new_password'] !== $_POST['confirm_password']) {
            $errors[] = 'New passwords do not match';
        } else {
            $newPass     = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $passwordSQL = ", password='$newPass'";
        }
    }

    if (empty($errors)) {
        $conn->query("UPDATE customers SET phone='$phone', address='$address', city='$city' $passwordSQL WHERE id=$cid");
        $success  = 'Profile updated successfully!';
        $customer = $conn->query("SELECT c.*, p.name as package_name, p.data_gb, p.calls_minutes, p.sms_count FROM customers c LEFT JOIN packages p ON c.package_id=p.id WHERE c.id=$cid")->fetch_assoc();
    }
}
?>

<div class="row g-4">
  <!-- Profile info -->
  <div class="col-lg-4">
    <div class="card text-center">
      <div class="card-body py-4">
        <div style="width:80px;height:80px;background:#1a6cf5;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:32px;color:#fff;font-weight:700;margin:0 auto 16px;">
          <?= strtoupper(substr($customer['full_name'],0,1)) ?>
        </div>
        <h5 class="fw-bold"><?= htmlspecialchars($customer['full_name']) ?></h5>
        <p class="text-muted mb-1" style="font-size:13px;"><?= htmlspecialchars($customer['email']) ?></p>
        <p class="text-muted mb-2" style="font-size:13px;">CNIC: <?= htmlspecialchars($customer['cnic']) ?></p>
        <?= statusBadge($customer['account_status']) ?>
        <?= statusBadge($customer['account_type']) ?>
        <hr/>
        <div class="text-start" style="font-size:13px;">
          <div class="mb-2"><span class="text-muted">Package:</span> <strong><?= htmlspecialchars($customer['package_name'] ?? 'None') ?></strong></div>
          <div class="mb-2"><span class="text-muted">Balance:</span> <strong><?= formatPKR($customer['balance']) ?></strong></div>
          <div><span class="text-muted">Member since:</span> <strong><?= date('d M Y', strtotime($customer['joining_date'])) ?></strong></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit forms -->
  <div class="col-lg-8">
    <?php if ($success): ?><div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= $success ?></div><?php endif; ?>
    <?php foreach ($errors as $e): ?><div class="alert alert-danger py-2"><?= $e ?></div><?php endforeach; ?>

    <!-- Contact info -->
    <div class="card mb-4">
      <div class="card-header px-4 py-3">Update Contact Info</div>
      <div class="card-body px-4 py-4">
        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Phone Number</label>
              <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($customer['phone']) ?>"/>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">City</label>
              <select name="city" class="form-select">
                <?php foreach(['Karachi','Lahore','Islamabad','Peshawar','Quetta','Multan','Faisalabad','Rawalpindi','Sukkur','Hyderabad'] as $city): ?>
                  <option <?= $customer['city']==$city?'selected':'' ?>><?= $city ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold">Address</label>
              <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($customer['address'] ?? '') ?>"/>
            </div>
            <!-- Hidden password fields so form doesn't trigger password change -->
            <input type="hidden" name="current_password" value=""/>
            <input type="hidden" name="new_password" value=""/>
            <input type="hidden" name="confirm_password" value=""/>
            <div class="col-12">
              <button type="submit" class="btn btn-primary text-white px-4">Save Contact Info</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Change password -->
    <div class="card">
      <div class="card-header px-4 py-3">Change Password</div>
      <div class="card-body px-4 py-4">
        <form method="POST">
          <input type="hidden" name="phone"   value="<?= htmlspecialchars($customer['phone']) ?>"/>
          <input type="hidden" name="address" value="<?= htmlspecialchars($customer['address'] ?? '') ?>"/>
          <input type="hidden" name="city"    value="<?= htmlspecialchars($customer['city'] ?? '') ?>"/>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label fw-semibold">Current Password</label>
              <input type="password" name="current_password" class="form-control" required/>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">New Password</label>
              <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters" required/>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Confirm New Password</label>
              <input type="password" name="confirm_password" class="form-control" required/>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-warning text-white px-4">Change Password</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

</div></body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>

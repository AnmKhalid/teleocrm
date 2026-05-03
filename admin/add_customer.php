<?php
$pageTitle = 'Add Customer';
require_once 'header.php';

$packages = $conn->query("SELECT * FROM packages WHERE status='active' ORDER BY type, price");
$errors = []; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = sanitize($conn, $_POST['full_name']);
    $cnic       = sanitize($conn, $_POST['cnic']);
    $email      = sanitize($conn, $_POST['email']);
    $phone      = sanitize($conn, $_POST['phone']);
    $address    = sanitize($conn, $_POST['address']);
    $city       = sanitize($conn, $_POST['city']);
    $pkg        = (int)$_POST['package_id'];
    $type       = sanitize($conn, $_POST['account_type']);
    $balance    = (float)$_POST['balance'];
    $joining    = sanitize($conn, $_POST['joining_date']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if (!$name)  $errors[] = 'Full name is required';
    if (!$cnic)  $errors[] = 'CNIC is required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if (!$phone) $errors[] = 'Phone is required';
    if (strlen($_POST['password']) < 6) $errors[] = 'Password must be at least 6 characters';

    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO customers (full_name,cnic,email,password,phone,address,city,package_id,account_type,balance,joining_date)
            VALUES (?,?,?,?,?,?,?,?,?,?,?)
        ");
        $stmt->bind_param("sssssssisds", $name,$cnic,$email,$password,$phone,$address,$city,$pkg,$type,$balance,$joining);
        if ($stmt->execute()) {
            $success = 'Customer added successfully!';
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}
?>

<div class="row justify-content-center">
<div class="col-lg-9">
<div class="card">
  <div class="card-header px-4 py-3">Add New Customer</div>
  <div class="card-body px-4 py-4">

    <?php if ($success): ?>
      <div class="alert alert-success"><?= $success ?> <a href="customers.php">View all customers</a></div>
    <?php endif; ?>
    <?php foreach ($errors as $e): ?>
      <div class="alert alert-danger py-2"><?= $e ?></div>
    <?php endforeach; ?>

    <form method="POST">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Full Name *</label>
          <input type="text" name="full_name" class="form-control" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">CNIC *</label>
          <input type="text" name="cnic" class="form-control" placeholder="42101-1234567-1" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Email *</label>
          <input type="email" name="email" class="form-control" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Phone *</label>
          <input type="text" name="phone" class="form-control" placeholder="0300-1234567" required/>
        </div>
        <div class="col-md-8">
          <label class="form-label fw-semibold">Address</label>
          <input type="text" name="address" class="form-control"/>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">City</label>
          <select name="city" class="form-select">
            <?php foreach(['Karachi','Lahore','Islamabad','Peshawar','Quetta','Multan','Faisalabad','Rawalpindi','Sukkur','Hyderabad'] as $city): ?>
              <option><?= $city ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Account Type</label>
          <select name="account_type" class="form-select">
            <option value="prepaid">Prepaid</option>
            <option value="postpaid">Postpaid</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Package</label>
          <select name="package_id" class="form-select">
            <option value="">No Package</option>
            <?php while($p = $packages->fetch_assoc()): ?>
              <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> — PKR <?= number_format($p['price'],0) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Opening Balance (PKR)</label>
          <input type="number" name="balance" class="form-control" value="0" step="0.01"/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Joining Date *</label>
          <input type="date" name="joining_date" class="form-control" value="<?= date('Y-m-d') ?>" required/>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Password *</label>
          <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required/>
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
          <button type="submit" class="btn btn-primary text-white px-4">Add Customer</button>
          <a href="customers.php" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>
</div>
</div>

<?php require_once 'footer.php'; ?>

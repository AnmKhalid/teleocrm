<?php
function sanitize($conn, $data) {
    return $conn->real_escape_string(htmlspecialchars(strip_tags(trim($data))));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function isCustomerLoggedIn() {
    return isset($_SESSION['customer_id']);
}

function requireAdmin() {
    if (!isAdminLoggedIn()) redirect(BASE_URL . '/admin/login.php');
}

function requireCustomer() {
    if (!isCustomerLoggedIn()) redirect(BASE_URL . '/customer/login.php');
}

function statusBadge($status) {
    $map = [
        'active'      => 'success',
        'suspended'   => 'warning',
        'terminated'  => 'danger',
        'open'        => 'danger',
        'in_progress' => 'warning',
        'resolved'    => 'success',
        'closed'      => 'secondary',
        'paid'        => 'success',
        'unpaid'      => 'danger',
        'overdue'     => 'dark',
        'prepaid'     => 'info',
        'postpaid'    => 'primary',
    ];
    $class = $map[$status] ?? 'secondary';
    return "<span class='badge bg-{$class}'>" . ucfirst(str_replace('_', ' ', $status)) . "</span>";
}

function timeAgo($datetime) {
    $now  = new DateTime();
    $ago  = new DateTime($datetime);
    $diff = $now->diff($ago);
    if ($diff->d == 0) return "Today";
    if ($diff->d == 1) return "Yesterday";
    if ($diff->d < 7)  return $diff->d . " days ago";
    return $ago->format('d M Y');
}

function formatPKR($amount) {
    return 'PKR ' . number_format($amount, 2);
}

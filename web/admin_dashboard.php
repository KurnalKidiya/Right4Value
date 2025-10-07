<?php
session_start();
require_once 'config.php';

// ✅ OPTIONAL: Admin login check (you can expand it)
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // Uncomment if you want login-based admin protection
    // header("Location: admin_login.php");
    // exit();
}

// Handle actions
$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);

// --- DELETE contact message ---
if ($action === 'delete_contact' && $id > 0) {
    $conn->query("DELETE FROM contacts WHERE id=$id");
}

// --- DELETE car ---
if ($action === 'delete_car' && $id > 0) {
    $conn->query("DELETE FROM cars WHERE id=$id");
}

// --- DELETE user ---
if ($action === 'delete_user' && $id > 0) {
    $conn->query("DELETE FROM users WHERE id=$id");
}

// --- UPDATE purchase status ---
if ($action === 'update_purchase' && $id > 0 && isset($_GET['status'])) {
    $status = $_GET['status'];
    $allowed = ['approved', 'rejected', 'cancelled'];
    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare("UPDATE purchases SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch data for dashboard sections
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
$cars = $conn->query("SELECT * FROM cars ORDER BY id DESC");
$purchases = $conn->query("
    SELECT p.*, u.fullname, c.model, c.year 
    FROM purchases p
    JOIN users u ON p.user_id = u.id
    JOIN cars c ON p.car_id = c.id
    ORDER BY p.purchase_date DESC
");
$contacts = $conn->query("SELECT * FROM contacts ORDER BY submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Right4Value Cars</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {font-family: 'Segoe UI', sans-serif; background: #f4f6f8; margin: 0;}
    nav {background: #2c3e50; color: white; padding: 15px; text-align: center;}
    nav a {color: white; margin: 0 10px; text-decoration: none; font-weight: 500;}
    nav a:hover {text-decoration: underline;}
    h1 {text-align: center; color: #2c3e50; margin: 20px 0;}
    .tabs {display: flex; justify-content: center; gap: 10px; margin-bottom: 20px;}
    .tab {padding: 10px 20px; border-radius: 5px; background: #3498db; color: #fff; cursor: pointer;}
    .tab.active {background: #2c3e50;}
    .section {display: none;}
    .section.active {display: block;}
    table {width: 100%; border-collapse: collapse; margin-bottom: 30px;}
    th, td {padding: 10px; border: 1px solid #ccc; text-align: left;}
    th {background: #3498db; color: white;}
    tr:nth-child(even) {background: #f9f9f9;}
    .btn {padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none;}
    .approve {background: #28a745; color: white;}
    .reject {background: #dc3545; color: white;}
    .cancel {background: #6c757d; color: white;}
    .delete {background: #e74c3c; color: white;}
    .view {background: #17a2b8; color: white;}
    .add-form {background: #fff; padding: 15px; border-radius: 6px; margin-bottom: 20px;}
  </style>
</head>
<body>

<nav>
  <a href="index.php">Home</a>
  <a href="admin_dashboard.php">Dashboard</a>
  <a href="logout.php">Logout</a>
</nav>

<h1>Admin Dashboard</h1>

<div class="tabs">
  <div class="tab active" onclick="showSection('users')">Users</div>
  <div class="tab" onclick="showSection('cars')">Cars</div>
  <div class="tab" onclick="showSection('purchases')">Purchases</div>
  <div class="tab" onclick="showSection('contacts')">Contacts</div>
</div>

<div class="container" style="max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">

  <!-- USERS -->
  <div id="users" class="section active">
    <h2>Registered Users</h2>
    <table>
      <tr><th>ID</th><th>Full Name</th><th>Email</th><th>Reg Date</th><th>Action</th></tr>
      <?php while ($u = $users->fetch_assoc()): ?>
        <tr>
          <td><?php echo $u['id']; ?></td>
          <td><?php echo htmlspecialchars($u['fullname']); ?></td>
          <td><?php echo htmlspecialchars($u['email']); ?></td>
          <td><?php echo $u['reg_date']; ?></td>
          <td><a href="?action=delete_user&id=<?php echo $u['id']; ?>" class="btn delete" onclick="return confirm('Delete this user?')">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- CARS -->
  <div id="cars" class="section">
    <h2>Cars Inventory</h2>
    <table>
      <tr><th>ID</th><th>Year</th><th>Model</th><th>Type</th><th>Price</th><th>Status</th><th>Action</th></tr>
      <?php while ($c = $cars->fetch_assoc()): ?>
        <tr>
          <td><?php echo $c['id']; ?></td>
          <td><?php echo $c['year']; ?></td>
          <td><?php echo htmlspecialchars($c['model']); ?></td>
          <td><?php echo $c['type']; ?></td>
          <td>₹<?php echo number_format($c['price'], 2); ?></td>
          <td><?php echo $c['status']; ?></td>
          <td><a href="?action=delete_car&id=<?php echo $c['id']; ?>" class="btn delete" onclick="return confirm('Delete this car?')">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- PURCHASES -->
  <div id="purchases" class="section">
    <h2>Purchases Management</h2>
    <table>
      <tr><th>ID</th><th>User</th><th>Car</th><th>Payment Method</th><th>Amount</th><th>Status</th><th>Action</th></tr>
      <?php while ($p = $purchases->fetch_assoc()): ?>
        <tr>
          <td><?php echo $p['id']; ?></td>
          <td><?php echo htmlspecialchars($p['fullname']); ?></td>
          <td><?php echo htmlspecialchars($p['year'].' '.$p['model']); ?></td>
          <td><?php echo str_replace('_', ' ', $p['payment_method']); ?></td>
          <td>₹<?php echo number_format($p['total_amount'], 2); ?></td>
          <td><strong><?php echo ucfirst($p['status']); ?></strong></td>
          <td>
            <a href="?action=update_purchase&id=<?php echo $p['id']; ?>&status=approved" class="btn approve">Approve</a>
            <a href="?action=update_purchase&id=<?php echo $p['id']; ?>&status=rejected" class="btn reject">Reject</a>
            <a href="?action=update_purchase&id=<?php echo $p['id']; ?>&status=cancelled" class="btn cancel">Cancel</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- CONTACTS -->
  <div id="contacts" class="section">
    <h2>Contact Messages</h2>
    <table>
      <tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Action</th></tr>
      <?php while ($m = $contacts->fetch_assoc()): ?>
        <tr>
          <td><?php echo $m['id']; ?></td>
          <td><?php echo htmlspecialchars($m['name']); ?></td>
          <td><?php echo htmlspecialchars($m['email']); ?></td>
          <td><?php echo htmlspecialchars($m['subject']); ?></td>
          <td><?php echo htmlspecialchars($m['message']); ?></td>
          <td><?php echo $m['submitted_at']; ?></td>
          <td><a href="?action=delete_contact&id=<?php echo $m['id']; ?>" class="btn delete" onclick="return confirm('Delete this message?')">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>

<script>
function showSection(id) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
  document.getElementById(id).classList.add('active');
  event.target.classList.add('active');
}
</script>

</body>
</html>

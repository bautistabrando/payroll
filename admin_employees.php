<?php
session_start();
include 'db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Approve employee
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE employees SET status='approved' WHERE id=$id");
    header("Location: admin_employees.php");
    exit();
}

// Delete employee
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM employees WHERE id=$id");
    header("Location: admin_employees.php");
    exit();
}

$employees = $conn->query("SELECT * FROM employees");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Employees</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  
  <style>
    body { 
      font-family: Poppins, sans-serif; 
      background:#f6f8fa; 
    }
    .content-with-sidebar {
      display: flex;
      min-height: 100vh;
    }
    .sidebar {
      width: 250px;
      background:#343a40;
      color:#fff;
      padding-top:20px;
      flex-shrink: 0;
    }
    .sidebar h4 { font-weight: 600; }
    .sidebar a {
      color:#fff; 
      display:block; 
      padding:10px 16px; 
      text-decoration:none;
      border-radius:6px;
    }
    .sidebar a:hover { background:#495057; }
    .content {
      flex-grow: 1;
      padding:30px;
    }
    .table th, .table td { vertical-align: middle; }
  </style>
</head>
<body>

<div class="content-with-sidebar">
  <!-- Sidebar -->
  <div class="sidebar">
      <h4 class="text-center mb-4">Admin Panel</h4>
      <div class="px-2">
        <a href="admin_dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
        <a href="admin_employees.php"><i class="fa fa-users"></i> Manage Employees</a>
        <a href="admin_payroll.php"><i class="fa fa-money-bill"></i> Manage Payroll</a>
        <a href="logout.php" onclick="return confirm('Are you sure you want to log out?');">Logout</a>
      </div>
  </div>

  <!-- Content -->
  <div class="content">
    <h2 class="mb-4">Manage Employees</h2>
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3">
      <i class="fa fa-arrow-left"></i> Back
    </a>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Username</th>
            <th>Status</th>
            <th style="width: 180px;">Action</th>
          </tr>
        </thead>
        <tbody>
        <?php while($row = $employees->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td>
              <?php if ($row['status'] == 'approved'): ?>
                <span class="badge bg-success">Approved</span>
              <?php else: ?>
                <span class="badge bg-warning text-dark">Pending</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($row['status'] == 'pending'): ?>
                <a href="?approve=<?= $row['id'] ?>" 
                   class="btn btn-success btn-sm"
                   onclick="return confirm('Approve this employee?');">
                   <i class="fa fa-check"></i> Approve
                </a>
              <?php endif; ?>
              <a href="?delete=<?= $row['id'] ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Are you sure you want to delete this employee?');">
                 <i class="fa fa-trash"></i> Delete
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>

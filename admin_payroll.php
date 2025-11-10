<?php
session_start();
include 'db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Handle Add Payroll
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_id = $_POST['employee_id'];
    $month = $_POST['month'];
    $days_worked = $_POST['days_worked'];
    $daily_wage = $_POST['daily_wage'];

    $income = $days_worked * $daily_wage;
    $tax = $income * 0.10;
    $sss = $income * 0.02;
    $philhealth = 250;
    $pagibig = 200;
    $total = $income - ($tax + $sss + $philhealth + $pagibig);

    $sql = "INSERT INTO payroll (employee_id, month, days_worked, daily_wage, income, tax, sss, philhealth, pagibig, total) 
            VALUES ('$employee_id','$month','$days_worked','$daily_wage','$income','$tax','$sss','$philhealth','$pagibig','$total')";
    $conn->query($sql);
    header("Location: admin_payroll.php");
}

// Delete payroll
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM payroll WHERE id=$id");
    header("Location: admin_payroll.php");
}

$employees = $conn->query("SELECT * FROM employees WHERE status='approved'");
$payrolls = $conn->query("SELECT payroll.*, employees.name 
                          FROM payroll JOIN employees ON payroll.employee_id=employees.id");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Payroll</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script defer src="assets/js/theme.js"></script>

  <style>
    body { font-family: Poppins, sans-serif; background:#f6f8fa; margin:0; }
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 240px;
      height: 100vh;
      background:#343a40;
      color:#fff;
      padding-top:20px;
    }
    .sidebar h4 { font-size: 1.2rem; }
    .sidebar a {
      color:#fff;
      display:block;
      padding:10px 16px;
      text-decoration:none;
      border-radius: 4px;
    }
    .sidebar a:hover { background:#495057; }
    .content {
      margin-left: 240px; /* same as sidebar width */
      padding:20px;
    }
    @media (max-width: 768px) {
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
      }
      .content {
        margin-left: 0;
      }
    }
  </style>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center">Admin Panel</h4>
    <div class="px-2">
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="admin_employees.php">Manage Employees</a>
      <a href="admin_payroll.php">Manage Payroll</a>
      <a href="logout.php" onclick="return confirm('Are you sure you want to log out?');">Logout</a>
      </div>
  </div>

  <!-- Main Content -->
  <div class="content">
    <h2>Manage Payroll</h2>

    <h4>Add Payroll Record</h4>
    <form method="post" class="row g-3 mb-4">
      <div class="col-md-3">
        <label>Employee</label>
        <select name="employee_id" class="form-control" required>
          <?php while($emp = $employees->fetch_assoc()): ?>
            <option value="<?= $emp['id'] ?>"><?= $emp['name'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label>Month</label>
        <input type="text" name="month" class="form-control" placeholder="September 2025" required>
      </div>
      <div class="col-md-2">
        <label>Days Worked</label>
        <input type="number" name="days_worked" class="form-control" required>
      </div>
      <div class="col-md-2">
        <label>Daily Wage</label>
        <input type="number" step="0.01" name="daily_wage" class="form-control" required>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Add</button>
      </div>
    </form>

    <h4>Payroll Records</h4>
    <table class="table table-bordered">
      <tr>
        <th>ID</th><th>Employee</th><th>Month</th><th>Income</th>
        <th>Tax</th><th>SSS</th><th>PhilHealth</th><th>Pag-ibig</th><th>Total</th><th>Action</th>
      </tr>
      <?php while($row = $payrolls->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['month'] ?></td>
        <td><?= number_format($row['income'],2) ?></td>
        <td><?= number_format($row['tax'],2) ?></td>
        <td><?= number_format($row['sss'],2) ?></td>
        <td><?= number_format($row['philhealth'],2) ?></td>
        <td><?= number_format($row['pagibig'],2) ?></td>
        <td><b><?= number_format($row['total'],2) ?></b></td>
        <td><a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Delete</a></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <script src="assets/js/dashboard.js"></script>
  <script src="assets/js/table-rows.js"></script>
</body>
</html>

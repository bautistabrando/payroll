<?php
include 'db.php';
session_start();

// require login
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Helper
function safeQuery($conn, $sql) {
    $res = $conn->query($sql);
    if (!$res) {
        die("<b>SQL Error:</b> " . $conn->error . "<br><b>Query:</b> " . htmlspecialchars($sql));
    }
    return $res;
}

/* --- Summary stats --- */
$res1 = safeQuery($conn, "SELECT COUNT(*) as cnt FROM employees");
$total_employees = (int)$res1->fetch_assoc()['cnt'];

$res2 = safeQuery($conn, "SELECT IFNULL(SUM(total),0) as total FROM payroll");
$total_payroll = (float)$res2->fetch_assoc()['total'];

$res3 = safeQuery($conn, "SELECT IFNULL(AVG(total),0) as avg FROM payroll");
$avg_salary = (float)$res3->fetch_assoc()['avg'];

/* --- Salary distribution --- */
$salData = safeQuery($conn, "
    SELECT e.username, p.total 
    FROM employees e
    JOIN payroll p ON e.id = p.employee_id
    WHERE p.id IN (
      SELECT MAX(id) FROM payroll GROUP BY employee_id
    )
    ORDER BY e.username
");
$emp_names = [];
$emp_salaries = [];
while ($r = $salData->fetch_assoc()) {
    $emp_names[] = $r['username'];
    $emp_salaries[] = (float)$r['total'];
}

/* --- Monthly payroll totals --- */
$months = [];
$month_totals = [];
$resm = safeQuery($conn, "SELECT month, IFNULL(SUM(total),0) as total FROM payroll GROUP BY month ORDER BY month");
while ($r = $resm->fetch_assoc()) {
    $months[] = $r['month'];
    $month_totals[] = (float)$r['total'];
}

/* --- Employees by status --- */
$status_labels = [];
$status_counts = [];
$resp = safeQuery($conn, "SELECT status, COUNT(*) as cnt FROM employees GROUP BY status");
while ($r = $resp->fetch_assoc()) {
    $status_labels[] = ucfirst($r['status']);
    $status_counts[] = (int)$r['cnt'];
}

/* admin username */
$admin_display = isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { font-family: Poppins, sans-serif; background:#f6f8fa; margin:0; }
    .sidebar {
      position: fixed;
      top: 0; left: 0;
      width: 250px;
      height: 100vh;
      background:#343a40;
      color:#fff;
      padding-top:20px;
    }
    .sidebar h4 { font-weight: 600; text-align:center; margin-bottom:20px; }
    .sidebar a {
      color:#fff; 
      display:block; 
      padding:10px 16px; 
      text-decoration:none;
      border-radius:6px;
      margin:4px 8px;
    }
    .sidebar a:hover { background:#495057; }
    .content {
      margin-left: 250px; /* space for sidebar */
      padding:30px;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
      <h4>Admin Panel</h4>
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="admin_employees.php">Manage Employees</a>
      <a href="admin_payroll.php">Manage Payroll</a>
      <a href="logout.php" onclick="return confirm('Are you sure you want to log out?');">Logout</a>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">Admin Dashboard</h2>
      <div>Welcome, <strong><?php echo $admin_display; ?></strong></div>
    </div>

    <!-- Summary cards -->
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <small>Total Employees</small>
            <h3 class="mt-2"><?php echo $total_employees; ?></h3>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <small>Total Payroll</small>
            <h3 class="mt-2">₱ <?php echo number_format($total_payroll,2); ?></h3>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <small>Average Payroll</small>
            <h3 class="mt-2">₱ <?php echo number_format($avg_salary,2); ?></h3>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts row -->
    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <h6>Salary Distribution (latest)</h6>
            <canvas id="salaryChart"></canvas>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <h6>Monthly Payroll</h6>
            <canvas id="payrollChart"></canvas>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <h6>Employees by Status</h6>
            <canvas id="statusChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

<script>
const empNames = <?php echo json_encode($emp_names); ?>;
const empSalaries = <?php echo json_encode($emp_salaries); ?>;
const monthLabels = <?php echo json_encode($months); ?>;
const monthTotals = <?php echo json_encode($month_totals); ?>;
const statusLabels = <?php echo json_encode($status_labels); ?>;
const statusCounts = <?php echo json_encode($status_counts); ?>;

new Chart(document.getElementById('salaryChart'), {
  type: 'bar',
  data: { labels: empNames, datasets: [{ label: 'Amount (₱)', data: empSalaries, backgroundColor: 'rgba(54,162,235,0.7)' }] },
  options: { responsive:true, scales:{ x:{ ticks:{maxRotation:45, minRotation:0} } } }
});

new Chart(document.getElementById('payrollChart'), {
  type: 'line',
  data: { labels: monthLabels, datasets: [{ label: 'Total (₱)', data: monthTotals, borderColor:'rgba(255,99,132,0.9)', tension:0.3 }] },
  options: { responsive:true }
});

new Chart(document.getElementById('statusChart'), {
  type: 'pie',
  data: { labels: statusLabels, datasets: [{ data: statusCounts, backgroundColor:['#007bff','#28a745','#ffc107','#dc3545'] }] },
  options: { responsive:true }
});
</script>
</body>
</html>

<?php
session_start();
include 'db.php';
if (!isset($_SESSION['employee'])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION['employee'];
$payrolls = $conn->query("SELECT * FROM payroll WHERE employee_id=$id");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Employee Dashboard</title>
  <!-- CDN Bootstrap (kept) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script defer src="assets/js/theme.js"></script>
  <style>/* tiny helper to ensure body padding doesn't conflict */</style>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<div class="container">
  <h2>Welcome <?= $_SESSION['employee_name'] ?></h2>
  <a href="logout.php" class="btn btn-danger mb-3"><i class="fa fa-sign-out-alt"></i> Logout</a>
  <h4>Your Payslips</h4>
  <table class="table table-bordered">
    <tr>
      <th>Month</th><th>Income</th><th>Tax</th><th>SSS</th><th>PhilHealth</th><th>Pag-ibig</th><th>Total</th><th>Action</th>
    </tr>
    <?php while($row = $payrolls->fetch_assoc()): ?>
    <tr>
      <td><?= $row['month'] ?></td>
      <td><?= number_format($row['income'],2) ?></td>
      <td><?= number_format($row['tax'],2) ?></td>
      <td><?= number_format($row['sss'],2) ?></td>
      <td><?= number_format($row['philhealth'],2) ?></td>
      <td><?= number_format($row['pagibig'],2) ?></td>
      <td><b><?= number_format($row['total'],2) ?></b></td>
      <td><a href="print_payslip.php?id=<?= $row['id'] ?>" class="btn btn-secondary btn-sm"><i class="fa fa-print"></i> Print</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
</body>
</html>

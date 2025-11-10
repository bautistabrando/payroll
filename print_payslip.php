<?php
include 'db.php';
session_start();
if (!isset($_SESSION['employee'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$res = $conn->query("SELECT payroll.*, employees.name 
                     FROM payroll JOIN employees ON payroll.employee_id=employees.id
                     WHERE payroll.id=$id");
$row = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Payslip</title>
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
  <h2 class="text-center">Payslip</h2>
  <h4 class="text-center"><?= $row['month'] ?></h4>
  <p><b>Name of Employee:</b> <?= $row['name'] ?></p>
  <hr>
  <p>Income: <?= number_format($row['income'],2) ?></p>
  <p>Tax: <?= number_format($row['tax'],2) ?></p>
  <p>SSS: <?= number_format($row['sss'],2) ?></p>
  <p>PhilHealth: <?= number_format($row['philhealth'],2) ?></p>
  <p>Pag-ibig: <?= number_format($row['pagibig'],2) ?></p>
  <hr>
  <h4>Total: <?= number_format($row['total'],2) ?></h4>
</div>
</body>
</html>

<?php
include 'db.php';

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // check if username already exists
    $check = $conn->query("SELECT * FROM admins WHERE username='$username'");
    if ($check->num_rows > 0) {
        $msg = "<div class='alert alert-danger'>Username already taken.</div>";
    } else {
        $sql = "INSERT INTO admins (name, username, password) VALUES ('$name', '$username', '$password')";
        if ($conn->query($sql)) {
            $msg = "<div class='alert alert-success'>Admin account created! You can now login.</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Sign Up</title>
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
  <h2>Admin Sign Up</h2>
  <?= $msg ?>
  <form method="post">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Sign Up</button>
    <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back</a>
  </form>
</div>
</body>
</html>

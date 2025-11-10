<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $role = $_POST['role'];
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $check = $conn->query("SELECT * FROM employees WHERE username='$username'");
    if ($check->num_rows > 0) {
        $error = "Username already taken.";
    } else {
        $sql = "INSERT INTO employees (role, name, username, password, status) 
                VALUES ('$role', '$name', '$username', '$password', 'pending')";
        if ($conn->query($sql)) {
            echo "
            <div style='
                display:flex;
                align-items:center;
                justify-content:center;
                height:100vh;
                font-family: Arial, sans-serif;
                background: linear-gradient(135deg, #0b5ed7, #6610f2);
                color:white;
                text-align:center;
            '>
              <div>
                <h2>✅ Account created!</h2>
                <p>Wait for admin approval before login.</p>
                <p>Redirecting to login...</p>
              </div>
            </div>
            <script>
              setTimeout(function(){
                window.location.href = 'index.php';
              }, 3000);
            </script>
            ";
            exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Payroll System - Sign Up</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0b5ed7, #6610f2);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card-glass {
      background: rgba(255,255,255,0.15);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.15);
      padding: 2rem;
      width: 100%;
      max-width: 420px;
      color: #fff;
    }
    .form-control, .form-select {
      border-radius: 12px;
      padding: .75rem;
    }
    .btn-custom {
      border-radius: 12px;
      padding: .75rem;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-custom:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.25);
    }
  </style>
</head>
<body>

  <div class="card-glass">
    <h2 class="mb-3 text-center"><i class="fa fa-user-plus"></i> Sign Up</h2>

    <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label class="form-label">Register as:</label>
        <select name="role" class="form-select" required>
          <option value="">-- Select Role --</option>
          <option value="employee">Employee</option>
        </select>
      </div>
      <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
      </div>
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <button type="submit" class="btn btn-success w-100 btn-custom">
        <i class="fa fa-user-plus"></i> Create Account
      </button>
    </form>

    <div class="text-center mt-3">
      <p>Already have an account? <a href="index.php" class="text-warning">Login</a></p>
    </div>
  </div>
</body>
</html>

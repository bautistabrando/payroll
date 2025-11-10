<!DOCTYPE html>
<html>
<head>
  <title>Payroll System - Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
    <h2 class="mb-3 text-center"><i class="fa fa-briefcase"></i> Payroll System</h2>

    <!-- Login Form -->
    <form method="POST" action="login.php">
      <div class="mb-3">
        <label class="form-label">I am a:</label>
        <select name="role" class="form-select" required>
          <option value="">-- Select Role --</option>
          <option value="admin">Admin (Bookkeeper)</option>
          <option value="employee">Employee</option>
        </select>
      </div>
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <button type="submit" class="btn btn-primary w-100 btn-custom">
        <i class="fa fa-sign-in-alt"></i> Login
      </button>
    </form>

    <!-- Link to Sign Up -->
    <div class="text-center mt-3">
      <p>Don't have an account? <a href="signup.php" class="text-warning">Sign Up</a></p>
    </div>
  </div>
</body>
</html>

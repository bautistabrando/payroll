<?php
session_start();
include 'db.php';

$role = isset($_GET['role']) ? $_GET['role'] : '';
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($role == "admin") {
        $res = $conn->query("SELECT * FROM admins WHERE username='$username' AND password='$password'");
        if ($res->num_rows > 0) {
            $_SESSION['admin'] = true;
            $_SESSION['admin_username'] = $username;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $msg = "<div class='alert alert-danger'>Invalid admin login.</div>";
        }
    } elseif ($role == "employee") {
        $res = $conn->query("SELECT * FROM employees WHERE username='$username' AND password='$password' AND status='approved'");
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $_SESSION['employee'] = $row['id'];
            $_SESSION['employee_name'] = $row['name'];
            header("Location: employee_dashboard.php");
            exit();
        } else {
            $msg = "<div class='alert alert-danger'>Invalid or unapproved employee login.</div>";
        }
    }
}
?>

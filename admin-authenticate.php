<!-- admin-authenticate.php -->
<?php
session_start();

// Sample credentials
$admin_username = 'admin';
$admin_password = 'password';

// Retrieve credentials from form
$username = $_POST['username'];
$password = $_POST['password'];

// Authenticate
if ($username === $admin_username && $password === $admin_password) {
    $_SESSION['logged_in'] = true;
    header("Location: admin-dashboard.php");
    exit();
} else {
    echo "Invalid credentials. Please try again.";
}
?>

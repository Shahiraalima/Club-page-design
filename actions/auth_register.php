<?php

include __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: ../index.php");
  exit;
}

$username = trim($_POST['username'] ?? '');
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

$pass_hash = password_hash($password, PASSWORD_DEFAULT);

if(isset($_POST['register-btn'])):

if (!preg_match('/^[A-Za-z0-9._%+-]+@stud\.kuet\.ac\.bd$/', $email)) {
  echo "
    <script>
        alert('Please use your KUET academic email address.');
        window.location.href = '../index.php';
    </script>
    ";
    exit;
}

$stmt = $connection->prepare("SELECT user_id FROM users WHERE email = ? OR username = ?");
$stmt->bind_param('ss', $email, $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
  echo "
    <script>
        alert('Email or username already in use.');
        window.location.href = '../index.php';
    </script>
    ";
  exit;
}
$stmt->close();

$stmt = $connection->prepare("INSERT INTO users (username, fullname, email, password_hash, role, is_approved) VALUES (?, ?, ?, ?, 'Member', 0)");
$stmt->bind_param('ssss', $username, $fullname, $email, $pass_hash);

if ($stmt->execute()) {
  echo "
    <script>
        alert('Registration successful. Your account is pending admin approval.');
        window.location.href = '../index.php';
    </script>
    ";
  exit;
} else {
  echo "<script> alert('Registration failed. Try again.'); </script>";
}
$stmt->close();
$connection->close();

endif;
?>
<?php
session_start();
include __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: ../index.php");
  exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

$stmt = mysqli_prepare($connection, "SELECT user_id, username, password_hash, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password_hash'])) {
  $_SESSION['user_id'] = $user['user_id'];
  $_SESSION['username'] = $user['username'];
  $_SESSION['role'] = $user['role'];

  echo "
    <script>
        window.location.href = '../index.php';
    </script>
    ";
  exit;
} else {
  echo "
    <script>
        alert('Invalid email or password');
        window.location.href = '../index.php';
    </script>
    ";
  exit;
}

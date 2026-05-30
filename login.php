<?php

include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: index.php");
  exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

$stmt = $connection->prepare("SELECT user_id, password_hash FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password_hash'])) {
  echo "
    <script>
        window.location.href = 'index.php';
    </script>
    ";
  exit;
} else {
  echo "
    <script>
        alert('Invalid email or password');
        window.location.href = 'index.php';
    </script>
    ";
  exit;
}

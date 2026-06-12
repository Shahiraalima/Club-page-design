<?php
include __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: ../index.php");
  exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');


$stmt = $connection->prepare("INSERT INTO contact (name, email, subject, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $name, $email, $subject, $message);

if ($stmt->execute()) {
  echo "
    <script>
        alert('Message submitted successfully.');
        window.location.href = '../index.php';
    </script>
    ";
  exit;
} else {
  echo "<script> alert('Message submission failed. Try again.'); </script>";
}
$stmt->close();
$connection->close();
?>


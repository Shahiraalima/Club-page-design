<?php
include_once BASE_PATH . 'config/database.php';

// Handle registration request  
if (isset($_POST['accept-btn'])) {
  $id = $_POST['user_id'];
  $sql = "UPDATE users set is_approved = 1 where user_id = $id";
  mysqli_query($connection, $sql);

  echo "<script>alert(<?php echo 'User accepted successfully' ?>) </script>";
  header("Location: /Club page design/admin_dashboard.php?tab=users");
  exit;
}

// Handle user request rejection and delete operation
if (isset($_POST['reject-btn']) || isset($_POST['delete-btn'])) {
  $id = $_POST['user_id'];
  $sql = "DELETE FROM users where user_id = $id";
  mysqli_query($connection, $sql);

  if (isset($_POST['reject-btn'])) {
    echo "<script>alert(<?php echo 'User rejected successfully' ?>); </script>";
  } else {
    echo "<script>alert(<?php echo 'User deleted successfully' ?>); </script>";
  }
  header("Location: /Club page design/admin_dashboard.php?tab=users");
  exit;
}

// Handle admin user update entry
if (isset($_POST['change_role'])) {
  $id = $_POST['user_id'];
  $role = $_POST['role'];
  $sql = "UPDATE users set role = '$role' where user_id = $id";
  echo $sql;
  mysqli_query($connection, $sql);

  echo "<script>alert(<?php echo 'User updated successfully' ?>); </script>";
  header("Location: /Club page design/admin_dashboard.php?tab=users");
  exit;
}

?>
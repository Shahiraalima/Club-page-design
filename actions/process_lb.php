<?php
include './config/database.php';

// Handle join leaderboard modal 
if (isset($_POST['join-btn'])) {
  $user_id = (int) $_SESSION['user_id'];
  $handle = trim($_POST['handle'] ?? '');
  $rating = (int) ($_POST['rating'] ?? 0);

  $checkQuery = "SELECT l_id FROM leaderboard WHERE user_id = $user_id";
  $checkResult = mysqli_query($connection, $checkQuery);

  if (mysqli_num_rows($checkResult) > 0) {
    $updateQuery = "UPDATE leaderboard SET handle = '$handle', rating = $rating, updated_at = NOW() WHERE user_id = $user_id";
    echo $updateQuery;

    mysqli_query($connection, $updateQuery);
  } else {
    $insertQuery = "INSERT INTO leaderboard (user_id, handle, rating, solved) VALUES ($user_id, $handle, $rating, 0)";

    mysqli_query($connection, $insertQuery);
  }

  header("Location: ../leaderboard.php");
  exit();
}

// Handle admin leaderboard delete operation
if (isset($_POST['delete-btn'])) {
  $id = $_POST['l_id'];
  $sql = "DELETE FROM leaderboard where l_id = $id";
  mysqli_query($connection, $sql);
}

// Handle admin leaderboard update operation
if (isset($_POST['update_entry'])) {
  $l_id = (int)$_POST['l_id'];
  $handle = mysqli_real_escape_string($connection, $_POST['handle'] ?? '');
  $rating = (int)($_POST['rating'] ?? 0);
  $solved = (int)($_POST['solved'] ?? 0);
  
  $sql = "UPDATE leaderboard SET handle = '$handle', rating = $rating, solved = $solved, updated_at = NOW() WHERE l_id = $l_id";
  mysqli_query($connection, $sql);
}

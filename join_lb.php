<?php
session_start();
include 'config/database.php';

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

header("Location: lb.php");
exit();
?>
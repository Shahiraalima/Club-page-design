<?php
include __DIR__ . '/../config/database.php';


// Handle admin contest creation
if (isset($_POST['create_contest'])) {
	$title = trim($_POST['title'] ?? '');
	$start_at = $_POST['start_at'] ?? '';
	$duration = (int)($_POST['duration'] ?? 0);
	$link = trim($_POST['registration_link'] ?? '');
	$description = trim($_POST['description'] ?? '');
	$status = $_POST['status'] ?? 'upcoming';

	$stmt = $connection->prepare("INSERT INTO contests (title, start_at, duration_minutes, registration_link, description, status) VALUES (?, ?, ?, ?, ?, ?)");
	$stmt->bind_param("ssisss", $title, $start_at, $duration, $link, $description, $status);
	$stmt->execute();
	$stmt->close();
  
  header("Location: /Club page design/admin_dashboard.php?tab=contests");
  exit;
}

// Handle admin contest update
if (isset($_POST['update_contest'])) {
	$contest_id = (int)($_POST['contest_id'] ?? 0);
	$title = trim($_POST['title'] ?? '');
	$start_at = $_POST['start_at'] ?? '';
	$duration = (int)($_POST['duration'] ?? 0);
	$link = trim($_POST['registration_link'] ?? '');
	$description = trim($_POST['description'] ?? '');
	$status = $_POST['status'] ?? 'upcoming';

	$stmt = $connection->prepare("UPDATE contests SET title = ?, start_at = ?, duration_minutes = ?, registration_link = ?, description = ?, status = ? WHERE contest_id = ?");
	$stmt->bind_param("ssisssi", $title, $start_at, $duration, $link, $description, $status, $contest_id);
	$stmt->execute();
	$stmt->close();

  header("Location: /Club page design/admin_dashboard.php?tab=contests");
  exit;
}

// Handle admin contest deletion
if (isset($_POST['delete_contest'])) {
	$contest_id = (int)($_POST['contest_id'] ?? 0);
	$stmt = $connection->prepare("DELETE FROM contests WHERE contest_id = ?");
	$stmt->bind_param("i", $contest_id);
	$stmt->execute();
	$stmt->close();
  
  header("Location: /Club page design/admin_dashboard.php?tab=contests");
  exit;
}
?>
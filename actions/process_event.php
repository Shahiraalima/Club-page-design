<?php
include __DIR__ . '/../config/database.php';

// Handle Creating a New Event
if (isset($_POST['create_event'])) {
	$title = trim($_POST['title']);
	$date = !empty($_POST['date']) ? $_POST['date'] : null;
	$type = trim($_POST['type']);
	$location = trim($_POST['location']);
	$duration = trim($_POST['duration_minutes']);
	$description = trim($_POST['description']);

	$stmt = $connection->prepare("INSERT INTO events (title, event_date, type, location, duration_minutes, description) VALUES (?, ?, ?, ?, ?, ?)");
	$stmt->bind_param("ssssss", $title, $date, $type, $location, $duration, $description);

	if ($stmt->execute()) {
		echo "<script>alert('Event created successfully!'); window.location.href='admin_dashboard.php?tab=events';</script>";
	} else {
		echo "<script>alert('Error creating event.');</script>";
	}
	$stmt->close();
	
  header("Location: /Club page design/admin_dashboard.php?tab=events");
  exit;
}

// Handle Updating an Existing Event
if (isset($_POST['update_event'])) {
	$event_id = (int)$_POST['event_id'];
	$title = trim($_POST['title']);
	$date = !empty($_POST['date']) ? $_POST['date'] : null;
	$type = trim($_POST['type']);
	$location = trim($_POST['location']);
	$duration = trim($_POST['duration_minutes']);
	$description = trim($_POST['description']);

	$stmt = $connection->prepare("UPDATE events SET title = ?, event_date = ?, type = ?, location = ?, duration_minutes = ?, description = ? WHERE event_id = ?");
	$stmt->bind_param("ssssssi", $title, $date, $type, $location, $duration, $description, $event_id);

	if ($stmt->execute()) {
		echo "<script>alert('Event updated successfully!'); window.location.href='admin_dashboard.php?tab=events';</script>";
	} else {
		echo "<script>alert('Error updating event.');</script>";
	}
	$stmt->close();
	
  header("Location: /Club page design/admin_dashboard.php?tab=events");
  exit;
}

// Handle Deleting an Event
if (isset($_POST['delete_event'])) {
	$event_id = (int)$_POST['event_id'];

	$stmt = $connection->prepare("DELETE FROM events WHERE event_id = ?");
	$stmt->bind_param("i", $event_id);

	if ($stmt->execute()) {
		echo "<script>alert('Event deleted successfully!'); window.location.href='admin_dashboard.php?tab=events';</script>";
	} else {
		echo "<script>alert('Error deleting event.');</script>";
	}
	$stmt->close();
	
  header("Location: /Club page design/admin_dashboard.php?tab=events");
  exit;
}
?>
<?php
session_start();

include 'config/database.php';


$tab = isset($_GET['tab']) ? $_GET['tab'] : '';

$stats = [];

// Total users
$result = mysqli_query($connection, "SELECT COUNT(*) AS count FROM users");
$row = mysqli_fetch_assoc($result);
$stats['total_users'] = $row['count'];

// Pending approvals
$result = mysqli_query($connection, "SELECT COUNT(*) AS count FROM users WHERE is_approved = 0");
$row = mysqli_fetch_assoc($result);
$stats['pending_approvals'] = $row['count'];

// Total contests
$result = mysqli_query($connection, "SELECT COUNT(*) AS count FROM contests");
$row = mysqli_fetch_assoc($result);
$stats['total_contests'] = $row['count'];

// Total events
$result = mysqli_query($connection, "SELECT COUNT(*) AS count FROM events");
$row = mysqli_fetch_assoc($result);
$stats['total_events'] = $row['count'];

// Contact submissions (unread)
$result = mysqli_query($connection, "SELECT COUNT(*) AS count FROM contact");
$row = mysqli_fetch_assoc($result);
$stats['total_contacts'] = $row['count'];

// Leaderboard entries
$result = mysqli_query($connection, "SELECT COUNT(*) AS count FROM leaderboard");
$row = mysqli_fetch_assoc($result);
$stats['leaderboard_entries'] = $row['count'];



?>

<?php
// Handle contest create/update/delete from dashboard tab
if (isset($_POST['create_contest'])) {
	$title = trim($_POST['title'] ?? '');
	$start_at = $_POST['start_at'] ?? '';
	$duration = (int)($_POST['duration_minutes'] ?? 0);
	$link = trim($_POST['registration_link'] ?? '');
	$description = trim($_POST['description'] ?? '');
	$status = $_POST['status'] ?? 'upcoming';

	$stmt = $connection->prepare("INSERT INTO contests (title, start_at, duration_minutes, registration_link, description, status) VALUES (?, ?, ?, ?, ?, ?)");
	$stmt->bind_param("ssisss", $title, $start_at, $duration, $link, $description, $status);
	$stmt->execute();
	$stmt->close();
	$success_msg = "Contest created successfully!";
}

if (isset($_POST['update_contest'])) {
	$contest_id = (int)($_POST['contest_id'] ?? 0);
	$title = trim($_POST['title'] ?? '');
	$start_at = $_POST['start_at'] ?? '';
	$duration = (int)($_POST['duration_minutes'] ?? 0);
	$link = trim($_POST['registration_link'] ?? '');
	$description = trim($_POST['description'] ?? '');
	$status = $_POST['status'] ?? 'upcoming';

	$stmt = $connection->prepare("UPDATE contests SET title = ?, start_at = ?, duration_minutes = ?, registration_link = ?, description = ?, status = ? WHERE contest_id = ?");
	$stmt->bind_param("ssisssi", $title, $start_at, $duration, $link, $description, $status, $contest_id);
	$stmt->execute();
	$stmt->close();
	$success_msg = "Contest updated successfully!";
}

if (isset($_POST['delete_contest'])) {
	$contest_id = (int)($_POST['contest_id'] ?? 0);
	$stmt = $connection->prepare("DELETE FROM contests WHERE contest_id = ?");
	$stmt->bind_param("i", $contest_id);
	$stmt->execute();
	$stmt->close();
	$success_msg = "Contest deleted successfully!";
}
?>

<?php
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
	exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Dashboard - SGIPC</title>

	<link rel="stylesheet" href="assets/css/main.css">
	<script src="https://kit.fontawesome.com/51da783424.js" crossorigin="anonymous"></script>
</head>

<body style="background-color:#030213;">
	<?php include 'nav.php'; ?>

	<main class="admin-container">
		<div class="admin-header">
			<a href="admin_dashboard.php?tab=users" style="text-decoration: none;">
				<h2><i class="fas fa-chart-line"></i> Admin Dashboard</h2>
			</a>
		</div>

		<!-- Admin Tabs -->
		<div class="admin-tabs">
			<a href="?tab=users" class="tab-link <?php echo $tab === 'users' ? 'active' : ''; ?>">
				<i class="fas fa-users"></i> All Users
			</a>
			<a href="?tab=pending" class="tab-link <?php echo $tab === 'pending' ? 'active' : ''; ?>">
				<i class="fas fa-hourglass-half"></i> Pending Approvals
			</a>
			<a href="?tab=contests" class="tab-link <?php echo $tab === 'contests' ? 'active' : ''; ?>">
				<i class="fas fa-trophy"></i> Contests
			</a>
			<a href="?tab=events" class="tab-link <?php echo $tab === 'events' ? 'active' : ''; ?>">
				<i class="fas fa-calendar"></i> Events
			</a>
			<a href="?tab=leaderboard" class="tab-link <?php echo $tab === 'leaderboard' ? 'active' : ''; ?>">
				<i class="fas fa-ranking-star"></i> Leaderboard
			</a>
			<a href="?tab=messages" class="tab-link <?php echo $tab === 'messages' ? 'active' : ''; ?>">
				<i class="fas fa-envelope"></i> Messages
			</a>
		</div>

		<?php if ($tab === 'users' || $tab === 'pending'): ?>
			<section class="tab-content">
				<?php include 'users.php'; ?>
			</section>
		<?php endif; ?>

		<?php if ($tab === 'contests'):
			include 'config/database.php';
			include 'modal.php';
			$contests_result = mysqli_query($connection, "SELECT * FROM contests ORDER BY start_at DESC");

			$page = max(1, (int)($_GET['page'] ?? 1));
			$perPage = 10;
			$offset = ($page - 1) * $perPage;

			$countQuery = "SELECT COUNT(*) AS total FROM contests";

			$totalResult = mysqli_query($connection, $countQuery);
			$totalRow = mysqli_fetch_assoc($totalResult);
			$total = (int)$totalRow['total'];

			$totalPages = ceil($total / $perPage);


		?>

			<section class="tab-content">
				<button type="button" class="btn-primary" onclick="openCreateContestModal()">
					<i class="fas fa-plus"></i> New Contest
				</button>
				<div class="table-container">
					<table class="container">
						<thead>
							<tr>
								<th>Title</th>
								<th>Start Date</th>
								<th>Duration (min)</th>
								<th>Status</th>
								<th>Contest Link</th>
								<th>Actions</th>
							</tr>
						</thead>

						<tbody>

							<?php if (mysqli_num_rows($contests_result) > 0): ?>

								<?php while ($row = mysqli_fetch_assoc($contests_result)): ?>

									<tr>

										<td><?php echo htmlspecialchars($row['title']); ?></td>
										<td><?php echo $row['start_at'] ? date('M d, Y H:i', strtotime($row['start_at'])) : 'N/A'; ?></td>
										<td><?php echo $row['duration_minutes']; ?></td>
										<td><?php echo htmlspecialchars($row['status']); ?></td>
										<td>
											<?php if ($row['registration_link']): ?>
												<a href="<?php echo htmlspecialchars($row['registration_link']); ?>" target="_blank"><?php echo htmlspecialchars($row['registration_link']); ?></a>
											<?php else: ?>
												<span class="text-muted">—</span>
											<?php endif; ?>
										</td>
										<td>
											<div class="action-buttons" style="display:flex; gap:5px; align-items:center;">

												<button type="button"
													onclick="openEditContestModal(
          '<?php echo $row['contest_id']; ?>', 
          '<?php echo addslashes($row['title']); ?>', 
          '<?php echo $row['start_at']; ?>', 
          '<?php echo $row['duration_minutes']; ?>', 
          '<?php echo addslashes($row['registration_link']); ?>'
        )"
													style="height: 20px;"
													title="Edit">
													<i class="fas fa-edit"></i>
												</button>

												<form method="POST" onsubmit="return confirm('Delete this contest?');">
													<input type="hidden" name="contest_id" value="<?php echo $row['contest_id']; ?>">
													<button type="submit" name="delete_contest" title="Delete">
														<i class="fas fa-trash"></i>
													</button>
												</form>
											</div>
										</td>
									</tr>

								<?php endwhile; ?>

							<?php else: ?>

								<tr>
									<td colspan="6">
										No contests yet.
									</td>
								</tr>

							<?php endif; ?>

						</tbody>
					</table>
				</div>

				<?php if ($totalPages > 1): ?>
					<div class="pagination">

						<?php if ($page > 1): ?>
							<a href="?tab=contests&page=<?php echo $page - 1; ?>">Previous</a>
						<?php endif; ?>

						<?php for ($p = 1; $p <= $totalPages; $p++): ?>
							<a class="<?php echo ($p == $page) ? 'active' : ''; ?>" href="?tab=contests&page=<?php echo $p; ?>"><?php echo $p; ?></a>
						<?php endfor; ?>

						<?php if ($page < $totalPages): ?>
							<a href="?tab=contests&page=<?php echo $page + 1; ?>">Next</a>
						<?php endif; ?>

					</div>
				<?php endif; ?>

				<!-- Create/Edit Contest Modal -->
				<div id="contestModal" class="modal" style="display:none;">
					<div class="modal-content modal-lg">
						<button class="close-btn" onclick="closeContestModal()">&times;</button>
						<h2 id="modalTitle">Create New Contest</h2>
						<form method="POST" id="contestForm" class="modal-form">
							<input type="hidden" name="contest_id" id="contestId">

							<div class="input-group">
								<label>Contest Title *</label>
								<input type="text" name="title" id="contestTitle" required>
							</div>

							<div class="form-row">
								<div class="input-group">
									<label>Start Date & Time</label>
									<input type="datetime-local" name="start_at" id="contestStart">
								</div>
								<div class="input-group">
									<label>Duration (minutes)</label>
									<input type="number" name="duration_minutes" id="contestDuration" min="0">
								</div>
							</div>

							<div class="input-group">
								<label>Status</label>
								<select name="status" id="contestStatus">
									<option value="upcoming">Upcoming</option>
									<option value="running">Running</option>
									<option value="past">Past</option>
								</select>
							</div>

							<div class="input-group">
								<label>Registration Link</label>
								<input type="url" name="registration_link" id="contestLink">
							</div>

							<div class="input-group">
								<label>Description</label>
								<textarea name="description" id="contestDescription" rows="4"></textarea>
							</div>

							<div class="form-actions">
								<button type="button" class="btn-secondary" onclick="closeContestModal()">Cancel</button>
								<button type="submit" id="contestSubmitBtn" name="create_contest" class="submit-btn">Create Contest</button>
							</div>
						</form>
					</div>
				</div>
			<?php endif; ?>

			<?php if ($tab === 'events'):
				include 'config/database.php';
				include 'modal.php';

				$page = max(1, (int)($_GET['page'] ?? 1));
				$perPage = 10;
				$offset = ($page - 1) * $perPage;

				$events_result = mysqli_query($connection, "SELECT * FROM events ORDER BY event_date DESC LIMIT $perPage OFFSET $offset");

				$countQuery = "SELECT COUNT(*) AS total FROM events";
				$totalResult = mysqli_query($connection, $countQuery);
				$totalRow = mysqli_fetch_assoc($totalResult);
				$total = (int)$totalRow['total'];

				$totalPages = ceil($total / $perPage);
			?>

				<section class="tab-content">
					<button type="button" class="btn-primary" onclick="openCreateEventModal()">
						<i class="fas fa-plus"></i> New Event
					</button>

					<div class="table-container">
						<table class="container">
							<thead>
								<tr>
									<th>Title</th>
									<th>Date & Time</th>
									<th>Type</th>
									<th>Location</th>
									<th>Duration</th>
									<th>Actions</th>
								</tr>
							</thead>

							<tbody>
								<?php if (mysqli_num_rows($events_result) > 0): ?>
									<?php while ($row = mysqli_fetch_assoc($events_result)): ?>
										<tr>
											<td><?php echo htmlspecialchars($row['title']); ?></td>
											<td><?php echo $row['event_date'] ? date('M d, Y H:i', strtotime($row['event_date'])) : 'N/A'; ?></td>
											<td><?php echo htmlspecialchars($row['type'] ?? 'N/A'); ?></td>
											<td><?php echo htmlspecialchars($row['location'] ?? 'N/A'); ?></td>
											<td><?php echo htmlspecialchars($row['duration_minutes'] ?? 'N/A'); ?></td>
											<td>
												<div class="action-buttons" style="display:flex; gap:5px; align-items:center;">
													<button type="button"
														onclick="openEditEventModal(
                        '<?php echo $row['event_id']; ?>', 
                        '<?php echo addslashes($row['title']); ?>', 
                        '<?php echo $row['event_date']; ?>', 
                        '<?php echo addslashes($row['type'] ?? ''); ?>', 
                        '<?php echo addslashes($row['location'] ?? ''); ?>',
                        '<?php echo addslashes($row['duration_minutes'] ?? ''); ?>',
                        '<?php echo addslashes($row['description'] ?? ''); ?>'
                      )"
														style="height: 20px;"
														title="Edit">
														<i class="fas fa-edit"></i>
													</button>

													<form method="POST" onsubmit="return confirm('Delete this event?');" style="display:inline;">
														<input type="hidden" name="event_id" value="<?php echo $row['event_id']; ?>">
														<button type="submit" name="delete_event" title="Delete">
															<i class="fas fa-trash"></i>
														</button>
													</form>
												</div>
											</td>
										</tr>
									<?php endwhile; ?>
								<?php else: ?>
									<tr>
										<td colspan="6">No events found.</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>

					<?php if ($totalPages > 1): ?>
						<div class="pagination">
							<?php if ($page > 1): ?>
								<a href="?tab=events&page=<?php echo $page - 1; ?>">Previous</a>
							<?php endif; ?>

							<?php for ($p = 1; $p <= $totalPages; $p++): ?>
								<a class="<?php echo ($p == $page) ? 'active' : ''; ?>" href="?tab=events&page=<?php echo $p; ?>"><?php echo $p; ?></a>
							<?php endfor; ?>

							<?php if ($page < $totalPages): ?>
								<a href="?tab=events&page=<?php echo $page + 1; ?>">Next</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<?php if ($tab === 'leaderboard'): ?>
				<?php include 'queries.php';
				include 'modal.php'; ?>
				
				<section class="tab-content">
					<div class="table-container">
						<table class="container">
							<thead>
								<tr>
									<th>Rank</th>
									<th>Name</th>
									<th>Handle</th>
									<th>Rating</th>
									<th>Solved</th>
									<th>Last updated</th>
									<th>Actions</th>
								</tr>
							</thead>

							<tbody>

								<?php if (mysqli_num_rows($table) > 0): ?>

									<?php while ($row = mysqli_fetch_assoc($table)): ?>

										<tr>
											<td><?php echo $row['rank']; ?></td>
											<td><?php echo htmlspecialchars($row['username']); ?></td>
											<td><?php echo htmlspecialchars($row['handle']); ?></td>
											<td><?php echo $row['rating']; ?></td>
											<td><?php echo $row['solved']; ?></td>
											<td><?php echo date('M d, Y', strtotime($row['updated_at']) ?? 'Null') ?></td>

											<td>
												<div class="action-buttons" style="display:flex; gap:5px; align-items:center;">

													<button type="button" onclick="openEditLeaderboardModal(
												<?php echo $row['l_id'] ?>, 
												'<?php echo $row['handle'] ?>',
												<?php echo $row['rating'] ?>,
												<?php echo $row['solved'] ?>)" style="height: 20px;" title="Edit">
														<i class="fas fa-edit"></i>
													</button>

													<form method="POST">
														<input type="hidden" name="l_id" value="<?php echo $row['l_id']; ?>">
														<button type="submit" name="delete-btn" onclick="return confirm('Delete this user?')" title="Delete">
															<i class="fas fa-trash"></i>
														</button>
													</form>
												</div>
											</td>
										</tr>

									<?php endwhile; ?>

								<?php else: ?>

									<tr>
										<td colspan="7">
											No users found.
										</td>
									</tr>

								<?php endif; ?>

							</tbody>
						</table>
					</div>

					<?php if ($totalPages > 1): ?>
						<div class="pagination">

							<?php if ($page > 1): ?>
								<a href="?tab=leaderboard&page=<?php echo $page - 1; ?>">
									Previous
								</a>
							<?php endif; ?>

							<?php for ($p = 1; $p <= $totalPages; $p++): ?>

								<a
									class="<?php echo ($p == $page) ? 'active' : ''; ?>"
									href="?tab=leaderboard&page=<?php echo $p; ?>">
									<?php echo $p; ?>
								</a>

							<?php endfor; ?>

							<?php if ($page < $totalPages): ?>
								<a href="?tab=leaderboard&page=<?php echo $page + 1; ?>">
									Next
								</a>
							<?php endif; ?>

						</div>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<?php if ($tab === 'messages'): ?>

				<?php include 'queries.php'; ?>

				<section class="tab-content">

					<?php if ($list): ?>

						<div class="table-container">
							<table class="container">
								<thead>
									<tr>
										<th>From</th>
										<th>Email</th>
										<th>Subject</th>
										<th>Date & Time</th>
										<th>Actions</th>
									</tr>
								</thead>

								<tbody>
									<?php

									if (mysqli_num_rows($fetchMessageResult) > 0): ?>

										<?php while ($contact = mysqli_fetch_assoc($fetchMessageResult)): ?>
											<tr>
												<td><?php echo htmlspecialchars($contact['name']); ?></td>
												<td><?php echo htmlspecialchars($contact['email']); ?></td>
												<td><?php echo htmlspecialchars($contact['subject']); ?></td>
												<td><?php echo date('M d, Y H:i', strtotime($contact['created_at'])); ?></td>

												<td>
													<div class="action-buttons-small">

														<a href="?tab=messages&viewm=<?php echo $contact['contact_id']; ?>&page=<?php echo $page; ?>" class="btn-view-sm" title="View">
															<button><i class="fas fa-eye"></i></button>
														</a>

														<a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="btn-reply-sm" title="Reply">
															<button><i class="fas fa-reply"></i></button>
														</a>

														<form method="POST" style="display:inline;">
															<input type="hidden" name="c_id" value="<?php echo $contact['contact_id']; ?>">
															<button type="submit" name="delete_contact" onclick="return confirm('Delete this message?')" title="Delete">
																<i class="fas fa-trash"></i>
															</button>
														</form>

													</div>
												</td>
											</tr>

										<?php endwhile; ?>

									<?php else: ?>

										<tr>
											<td colspan="7">
												No messages yet.
											</td>
										</tr>

									<?php endif; ?>

								</tbody>
							</table>
						</div>

					<?php else:
						$contact = mysqli_fetch_assoc($fetchMessageResult); ?>
						<div class="contact-detail">
							<button class="btn" onclick="window.location.href='?tab=messages&page=<?php echo $page; ?>'">
								<i class="fas fa-arrow-left"></i> Back to List
							</button>

							<div class="contact-card">
								<div class="contact-header">
									<h2><?php echo htmlspecialchars($contact['subject']); ?></h2>
									<span class="contact-date">
										<i class="fas fa-calendar"></i>
										<?php echo date('M d, Y H:i', strtotime($contact['created_at'])); ?>
									</span>
								</div>

								<div class="contact-info">
									<div class="info-row">
										<strong>From:</strong> <?php echo htmlspecialchars($contact['name']); ?>
									</div>
									<div class="info-row">
										<strong>Email:</strong>
										<a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>">
											<?php echo htmlspecialchars($contact['email']); ?>
										</a>
									</div>
								</div>

								<div class="contact-message">
									<h3>Message</h3>
									<p><?php echo htmlspecialchars($contact['message']); ?></p>
								</div>

								<div class="contact-actions">
									<a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="btn-primary">
										<button class="btn"><i class="fas fa-reply"></i> Reply via Email</button>

									</a>
									<form method="POST" style="display:inline;">
										<input type="hidden" name="contact_id" value="<?php echo $contact['contact_id']; ?>">
										<button type="submit" name="delete_contact" class="btn" onclick="return confirm('Delete this message?')">
											<i class="fas fa-trash"></i> Delete Message
										</button>
									</form>
								</div>
							</div>
						</div>

					<?php endif; ?>


				</section>
			<?php endif; ?>

	</main>

	<script src="assets/js/script.js"></script>
</body>

</html>
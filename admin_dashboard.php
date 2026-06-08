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

		<?php if ($tab === 'contests'): ?>
			<section class="tab-content">
				<h2>Contest Management</h2>
				<div class="quick-stats">
					<div class="stat-box">
						<span class="stat-label">Total Contests</span>
						<span class="stat-value"><?php echo $stats['total_contests']; ?></span>
					</div>
				</div>
				<a href="admin/contests.php" class="btn-primary"><i class="fas fa-arrow-right"></i> Go to Contests Page</a>
			</section>
		<?php endif; ?>

		<?php if ($tab === 'events'): ?>
			<section class="tab-content">
				<h2>Events Management</h2>
				<div class="quick-stats">
					<div class="stat-box">
						<span class="stat-label">Total Events</span>
						<span class="stat-value"><?php echo $stats['total_events']; ?></span>
					</div>
				</div>
				<a href="admin/events.php" class="btn-primary"><i class="fas fa-arrow-right"></i> Go to Events Page</a>
			</section>
		<?php endif; ?>

		<?php if ($tab === 'leaderboard'): ?>
			<?php include 'queries.php'; ?>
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

												<button type="button" onclick="openEditLeaderboardModal(<?php echo htmlspecialchars(json_encode(['l_id' => $row['l_id'], 'handle' => $row['handle'], 'rating' => $row['rating'], 'solved' => $row['solved']])); ?>)" style="height: 20px;" title="Edit">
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
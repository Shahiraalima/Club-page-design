<?php
session_start();

include 'config/database.php';


$tab = isset($_GET['tab']) ? $_GET['tab'] : 'users';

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
	<?php include 'components/nav.php'; ?>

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


		<?php
		if ($tab === 'users' || $tab === 'pending'):
			include 'components/admin_tabs/users.php';
		endif;

		if ($tab === 'contests'):
			include 'components/admin_tabs/contests.php';
		endif;

		if ($tab === 'events'):
			include 'components/admin_tabs/events.php';
		endif;

		if ($tab === 'leaderboard'):
			include 'components/admin_tabs/leaderboard.php';
		endif;

		if ($tab === 'messages'):
			include 'components/admin_tabs/contact.php';
		endif;
		?>


	</main>

	<script>
		<?php echo file_get_contents('assets/js/script.js'); ?>
	</script>
</body>

</html>
<?php
session_start();

include 'config/database.php';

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
    <!-- <link rel="stylesheet" href="assets/css/admin.css"> -->
    <script src="https://kit.fontawesome.com/51da783424.js" crossorigin="anonymous"></script>
</head>

<body>
    <?php include 'nav.php'; ?>

    <main class="admin-container">
        <div class="admin-header">
            <h2><i class="fas fa-chart-line"></i> Admin Dashboard</h2>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        </div>

        <!-- Statistics Cards -->
        <section class="stats-grid">

            <div class="stat-card">
                <div>
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h3>Total Users</h3>
                </div>
                <div>
                    <span class="stat-number"><?php echo $stats['total_users']; ?></span>
                </div>
                <div>
                    <a href="admin/users.php" class="stat-link">Manage Users<i class="fa-solid fa-angle-right"></i></a>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div>
                    <h3>Pending Approvals</h3>
                </div>
                <div>
                    <span class="stat-number"><?php echo $stats['pending_approvals']; ?></span>
                </div>
                <div>
                    <a href="admin/users.php?tab=pending" class="stat-link">Review<i class="fa-solid fa-angle-right"></i></a>
                </div>

            </div>

            <div class="stat-card">
                <div>
                    <i class="fas fa-trophy"></i>
                </div>
                <div>
                    <h3>Upcoming Contests</h3>
                </div>
                <div>
                    <span class="stat-number"><?php echo $stats['total_contests']; ?></span>
                </div>
                <div>
                    <a href="admin/contests.php" class="stat-link">Manage Contests<i class="fa-solid fa-angle-right"></i></a>
                </div>

            </div>

            <div class="stat-card">
                <div>
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h3>Total Events</h3>
                </div>
                <div>
                    <span class="stat-number"><?php echo $stats['total_events']; ?></span>
                </div>
                <div>
                    <a href="admin/events.php" class="stat-link">Manage Events<i class="fa-solid fa-angle-right"></i></a>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <i class="fas fa-ranking-star"></i>
                </div>
                <div>
                    <h3>Leaderboard Entries</h3>
                </div>
                <div>
                    <span class="stat-number"><?php echo $stats['leaderboard_entries']; ?></span>
                </div>
                <div>
                    <a href="admin/leaderboard.php" class="stat-link">View<i class="fa-solid fa-angle-right"></i></a>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <h3>Contact Messages</h3>
                </div>
                <div>
                    <span class="stat-number"><?php echo $stats['total_contacts']; ?></span>
                </div>
                <div>
                    <a href="admin/contacts.php" class="stat-link">View Messages<i class="fa-solid fa-angle-right"></i></a>
                </div>
            </div>
        </section>

    </main>

    <script src="assets/js/script.js"></script>
</body>

</html>
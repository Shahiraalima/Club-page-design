<?php
session_start();
include 'config/database.php';
include 'actions/process_lb.php';


$search = trim($_GET['search'] ?? '');

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$sql_where = '';

if ($search !== '') {
  $searchEscaped = mysqli_real_escape_string($connection, $search);

  $sql_where = "WHERE u.username LIKE '%$searchEscaped%' OR lb.handle LIKE '%$searchEscaped%'";
}

$fetchLbQuery = "SELECT lb.*, u.username, @rank := @rank + 1 AS rank FROM leaderboard lb LEFT JOIN users u USING(user_id) CROSS JOIN (SELECT @rank := 0) r $sql_where ORDER BY rank ASC LIMIT $perPage OFFSET $offset";

$leaderboardTable = mysqli_query($connection, $fetchLbQuery);

$countLbQuery = "SELECT COUNT(*) AS total FROM leaderboard lb LEFT JOIN users u USING(user_id) $sql_where";

$totalResult = mysqli_query($connection, $countLbQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$total = (int)$totalRow['total'];

$totalPages = ceil($total / $perPage);
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leaderboard - SGIPC</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <script src="https://kit.fontawesome.com/51da783424.js" crossorigin="anonymous"></script>
</head>

<body>
  <?php
  include 'components/nav.php';
  include 'components/modals/leaderboard_modals.php';
  ?>

  <section class="leaderboard">
    <div>
      <div class="header" style="margin-top: 80px;">Club Leaderboard</div>
      <div class="subheader">
        Members’ Performance Based on Practice Activity
      </div>

      <form method="GET">

        <div class="search-join">
          <div class="search-group">
            <input
              type="search"
              name="search"
              class="search-input"
              placeholder="Search username or handle"
              value="<?php echo htmlspecialchars($search); ?>">

            <button type="submit" class="search-btn">Search</button>
          </div>

          <div class="join-group">
            <?php if (!empty($_SESSION['user_id'])): ?>
              <button
                type="submit"
                name="join-btn"
                class="join-btn"
                onclick="openModal('join'); return false;">
                Join Leaderboard</button>
            <?php endif; ?>
          </div>
        </div>

      </form>

      <div class="table-container">

        <table class="container">
          <thead>
            <tr>
              <th>Rank</th>
              <th>Name</th>
              <th>Handle</th>
              <th>Rating</th>
              <th>Solved</th>
            </tr>
          </thead>

          <tbody>

            <?php if (mysqli_num_rows($leaderboardTable) > 0): ?>

              <?php while ($row = mysqli_fetch_assoc($leaderboardTable)): ?>

                <tr>
                  <td><?php echo $row['rank']; ?></td>
                  <td><?php echo htmlspecialchars($row['username']); ?></td>
                  <td><?php echo htmlspecialchars($row['handle']); ?></td>
                  <td><?php echo $row['rating']; ?></td>
                  <td><?php echo $row['solved']; ?></td>
                </tr>

              <?php endwhile; ?>

            <?php else: ?>

              <tr>
                <td colspan="5">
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
            <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>">
              Previous
            </a>
          <?php endif; ?>

          <?php for ($p = 1; $p <= $totalPages; $p++): ?>

            <a
              class="<?php echo ($p == $page) ? 'active' : ''; ?>"
              href="?search=<?php echo urlencode($search); ?>&page=<?php echo $p; ?>">
              <?php echo $p; ?>
            </a>

          <?php endfor; ?>

          <?php if ($page < $totalPages): ?>
            <a href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>">
              Next
            </a>
          <?php endif; ?>

        </div>
      <?php endif; ?>

    </div>
  </section>

  <script>
    <?php echo file_get_contents('assets/js/script.js'); ?>
  </script>
</body>

</html>
<?php
session_start();
include 'queries.php';
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Leaderboard</title>
  <link rel="stylesheet" href="assets/css/main.css">

  <script src="https://kit.fontawesome.com/51da783424.js" crossorigin="anonymous"></script>
</head>

<body>
  <?php include 'nav.php'; ?>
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
              <button type="submit" name="join-btn" class="join-btn" onclick="openModal('join'); return false;">Join Leaderboard</button>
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

            <?php if (mysqli_num_rows($table) > 0): ?>

              <?php while ($row = mysqli_fetch_assoc($table)): ?>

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

  <?php include 'modal.php'; ?>
  <script>
    <?php echo file_get_contents('assets/js/script.js'); ?>
  </script>
</body>

</html>
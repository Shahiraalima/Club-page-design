<?php 
include './config/database.php';

include './actions/process_lb.php';
include 'components/modals/leaderboard_modals.php';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$fetchLbQuery = "SELECT lb.*, u.username, @rank := @rank + 1 AS rank FROM leaderboard lb LEFT JOIN users u USING(user_id) CROSS JOIN (SELECT @rank := 0) r ORDER BY rank ASC LIMIT $perPage OFFSET $offset";

$leaderboardTable = mysqli_query($connection, $fetchLbQuery);

$countLbQuery = "SELECT COUNT(*) AS total FROM leaderboard lb LEFT JOIN users u USING(user_id)";

$totalResult = mysqli_query($connection, $countLbQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$total = (int)$totalRow['total'];

$totalPages = ceil($total / $perPage);
?>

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

        <?php if (mysqli_num_rows($leaderboardTable) > 0): ?>

          <?php while ($row = mysqli_fetch_assoc($leaderboardTable)): ?>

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
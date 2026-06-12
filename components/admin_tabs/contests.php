<?php
define('BASE_PATH', dirname(__DIR__, 2) . '/');
include_once BASE_PATH . 'config/database.php';
include_once BASE_PATH . 'actions/process_contest.php';
include_once BASE_PATH . 'components/modals/contests_modal.php';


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
<?php
include __DIR__ . '/../../config/database.php';
include __DIR__ . '/../../actions/process_event.php';
include __DIR__ . '/../modals/event_modal.php';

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

<script>
        <?php echo file_get_contents('assets/js/script.js'); ?>
    </script>
<?php
define('BASE_PATH', dirname(__DIR__, 2) . '/');
include_once BASE_PATH . 'config/database.php';

$list = true;
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$fetchMessage = "SELECT * FROM contact";

if (isset($_POST['delete_contact'])) {
  $id = $_POST['c_id'];
  $deleteContactQuery = "DELETE FROM contact where contact_id = $id";
  mysqli_query($connection, $deleteContactQuery);
}

if (isset($_GET['viewm'])) {
  $id = (int)$_GET['viewm'];
  $fetchMessage .= " where contact_id = $id";
  $list = false;
}

$fetchMessage .= " LIMIT $perPage OFFSET $offset";

$fetchMessageResult = mysqli_query($connection, $fetchMessage);

$countQuery = "SELECT COUNT(*) AS total FROM contact lb";

$totalResult = mysqli_query($connection, $countQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$total = (int)$totalRow['total'];

$totalPages = ceil($total / $perPage);

?>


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
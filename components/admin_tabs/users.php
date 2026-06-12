<?php
define('BASE_PATH', dirname(__DIR__, 2) . '/');
include_once BASE_PATH . 'config/database.php';
include_once BASE_PATH . 'actions/process_user.php';


$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$tab = $_GET['tab'] ?? 'users';

$fetchQuery = ($tab === 'users') ? "SELECT * FROM users ORDER BY created_at ASC LIMIT $perPage OFFSET $offset" : "SELECT * FROM users where is_approved = 0 ORDER BY created_at ASC LIMIT $perPage OFFSET $offset";

$table = mysqli_query($connection, $fetchQuery);

$countQuery = ($tab === 'users') ? "SELECT count(*) as total FROM users" : "SELECT count(*) as total FROM users where is_approved = 0";

$totalResult = mysqli_query($connection, $countQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$total = (int)$totalRow['total'];

$totalPages = ceil($total / $perPage);
?>

<section class="tab-content">
  <div class="table-container">
    <table class="container">
      <thead>
        <tr>
          <th>Username</th>
          <th>Email</th>
          <th>Full name</th>
          <th>Role</th>
          <th>Status</th>
          <th>Joined</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>

        <?php if (mysqli_num_rows($table) > 0): ?>

          <?php while ($row = mysqli_fetch_assoc($table)): ?>

            <tr>
              <td><?php echo $row['username']; ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['fullname'] ?? 'N/A'); ?></td>
              <td><?php echo $row['role']; ?></td>
              <?php if ($row['is_approved']): ?>
                <td>Approved</td>
              <?php else : ?>
                <td>Pending</td>
              <?php endif; ?>
              <td><?php echo date('M d, Y', strtotime($row['created_at']) ?? 'Null'); ?></td>

              <td>
                <div class="action-buttons" style="display:flex; gap:5px; align-items:center;">
                  <form method="POST">
                    <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">

                    <?php if (!$row['is_approved']): ?>
                      <button type="submit" name="accept-btn" title="Accept">
                        <i class="fas fa-check"></i>
                      </button>

                      <button type="submit" name="reject-btn" onclick="return confirm('Reject this user?')" title="Reject">
                        <i class="fas fa-times"></i>
                      </button>
                    <?php endif; ?>
                  </form>

                  <button name="edit-btn" onclick="openEditModal(<?php echo $row['user_id']; ?>,'<?php echo $row['role']; ?>')" style="height: 20px;" title="Edit">
                    <i class="fas fa-edit"></i>
                  </button>

                  <form method="POST">
                    <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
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
        <a href="?tab=<?php echo urlencode($tab); ?>&page=<?php echo $page - 1; ?>">
          Previous
        </a>
      <?php endif; ?>

      <?php for ($p = 1; $p <= $totalPages; $p++): ?>

        <a
          class="<?php echo ($p == $page) ? 'active' : ''; ?>"
          href="?tab=<?php echo urlencode($tab); ?>&page=<?php echo $p; ?>">
          <?php echo $p; ?>
        </a>

      <?php endfor; ?>

      <?php if ($page < $totalPages): ?>
        <a href="?tab=<?php echo urlencode($tab); ?>&page=<?php echo $page + 1; ?>">
          Next
        </a>
      <?php endif; ?>

    </div>
  <?php endif; ?>
</section>

<!-- Modal Backdrop -->
<div id="modalBackdrop" class="modal-backdrop"></div>

<!-- Edit user modal -->
<div id="editModal" class="modal">
  <div class="modal-content">

    <button class="close-btn" onclick="closeModal('edit')">&times;</button>

    <h2>Edit User</h2>

    <form method="POST" class="modal-form">
      <input type="hidden" name="user_id" id="editUserId">

      <div class="input-group">
        <label>Change Role</label>
        <select name="role" id="editRole" required>
          <option value="Member">Member</option>
          <option value="Admin">Admin</option>
        </select>
      </div>

      <button type="submit" name="change_role" class="submit-btn">Update Role</button>

    </form>
  </div>
</div>
<?php
session_start();

include 'config/database.php';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$tab = $_GET['tab'];

$fetchQuery = ($tab === 'all') ? "SELECT * FROM users ORDER BY created_at ASC LIMIT $perPage OFFSET $offset" : "SELECT * FROM users where is_approved = 0 ORDER BY created_at ASC LIMIT $perPage OFFSET $offset";

$table = mysqli_query($connection, $fetchQuery);

$countQuery = ($tab === 'all') ? "SELECT count(*) as total FROM users" : "SELECT count(*) as total FROM users where is_approved = 0";

$totalResult = mysqli_query($connection, $countQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$total = (int)$totalRow['total'];

$totalPages = ceil($total / $perPage);

if (isset($_POST['accept-btn'])) {
  $id = $_POST['user_id'];
  $sql = "UPDATE users set is_approved = 1 where user_id = $id";
  mysqli_query($connection, $sql);

  echo "<script>alert(<?php echo 'User accepted successfully' ?>) </script>";
  header("Location: users.php");
  exit;
}

if (isset($_POST['reject-btn']) || isset($_POST['delete-btn'])) {
  $id = $_POST['user_id'];
  $sql = "DELETE FROM users where user_id = $id";
  mysqli_query($connection, $sql);

  if (isset($_POST['reject-btn'])) {
    echo "<script>alert(<?php echo 'User rejected successfully' ?>); </script>";
  } else {
    echo "<script>alert(<?php echo 'User deleted successfully' ?>); </script>";
  }
  header("Location: users.php");
  exit;
}

if (isset($_POST['change_role'])) {
  $id = $_POST['user_id'];
  $role = $_POST['role'];
  $sql = "UPDATE users set role = '$role' where user_id = $id";
  echo $sql;
  mysqli_query($connection, $sql);

  echo "<script>alert(<?php echo 'User updated successfully' ?>); </script>";
  header("Location: users.php");
  exit;
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users</title>

  <link rel="stylesheet" href="assets/css/main.css">
  <script src="https://kit.fontawesome.com/51da783424.js" crossorigin="anonymous"></script>
</head>

<body>
  <?php include 'nav.php'; ?>
  <main class="admin-container">
    <div class="admin-header">
      <a href="admin_dashboard.php" style="text-decoration: none;">
        <h2><i class="fas fa-chart-line"></i> Admin Dashboard</h2>
      </a>
      <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    </div>


    <div class="subheader">
      <i class="fas fa-list"></i>
      <?php if ($tab === 'all'): ?>
        All users
      <?php else: ?>
        Pendings
      <?php endif; ?>
    </div>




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
                        <button type="submit" name="accept-btn">
                          <i class="fas fa-check"></i>
                        </button>

                        <button type="submit" name="reject-btn" onclick="return confirm('Reject this user?')">
                          <i class="fas fa-times"></i>
                        </button>
                      <?php endif; ?>
                    </form>

                    <button name="edit-btn" onclick="openEditModal(<?php echo $row['user_id']; ?>,'<?php echo $row['role']; ?>')" style="height: 20px;">
                      <i class="fas fa-edit"></i>
                    </button>

                    <form method="POST">
                      <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                      <button type="submit" name="delete-btn" onclick="return confirm('Delete this user?')">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>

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
  </main>

  <?php include 'modal.php'; ?>

  <script>
    <?php echo file_get_contents('assets/js/script.js'); ?>
  </script>
</body>

</html>
<?php
session_start();
include 'config/database.php';

$upcomingQuery = "SELECT c.*, COUNT(cr.reg_id) as participants FROM contests c LEFT JOIN contest_reg cr ON c.contest_id = cr.contest_id WHERE c.start_at > NOW()GROUP BY c.contest_id ORDER BY c.start_at ASC";

$upcomingResult = mysqli_query($connection, $upcomingQuery);
$upcomingContests = [];
while ($row = mysqli_fetch_assoc($upcomingResult)) {
  $upcomingContests[] = $row;
}

$pastQuery = "SELECT c.*, COUNT(cr.reg_id) as participants FROM contests c LEFT JOIN contest_reg cr ON c.contest_id = cr.contest_id WHERE c.start_at <= NOW()GROUP BY c.contest_id ORDER BY c.start_at DESC";
$pastResult = mysqli_query($connection, $pastQuery);
$pastContests = [];
while ($row = mysqli_fetch_assoc($pastResult)) {
  $pastContests[] = $row;
}

$userRegistrations = [];
if (isset($_SESSION['user_id'])) {
  $userRegQuery = "SELECT contest_id FROM contest_reg WHERE user_id = ?";
  $stmt = $connection->prepare($userRegQuery);
  $stmt->bind_param("i", $_SESSION['user_id']);
  $stmt->execute();
  $regResult = $stmt->get_result();
  while ($row = $regResult->fetch_assoc()) {
    $userRegistrations[] = $row['contest_id'];
  }
  $stmt->close();
}

if (isset($_POST['register_contest'])) {
  $contestId = (int)$_POST['contest_id'];
  if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $regQuery = "INSERT IGNORE INTO contest_reg (user_id, contest_id) VALUES (?, ?)";
    $stmt = $connection->prepare($regQuery);
    $stmt->bind_param("ii", $userId, $contestId);
    $stmt->execute();
    $stmt->close();
    header("Location: contests.php");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contests - SGIPC</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/contests.css">
  <script src="https://kit.fontawesome.com/51da783424.js" crossorigin="anonymous"></script>
</head>

<body>
  <?php include 'nav.php'; ?>
  <?php include 'modal.php'; ?>

  <section class="contests-section">
    <div class="contests-container">

      <!-- Page Title -->
      <div class="group-header">
        <h1><i class="fas fa-laptop-code"></i> Contest Arena</h1>
        <p>Join active coding contests and view previous results</p>
      </div>


      <!-- Upcoming Contests -->
      <div class="contests-group">
        <div class="group-header">
          <h2><i class="far fa-clock"></i> Upcoming Contests</h2>
        </div>

        <div class="contests-grid" id="upcomingGrid">
          <?php
          $displayCount = min(3, count($upcomingContests));
          for ($i = 0; $i < $displayCount; $i++):
            $contest = $upcomingContests[$i];
            $isRegistered = in_array($contest['contest_id'], $userRegistrations);
          ?>
            <div class="contest-card">
              <div class="contest-title"><?php echo htmlspecialchars($contest['title']); ?></div>
              <div class="contest-details">
                <div class="detail-item">
                  <i class="far fa-calendar"></i>
                  <span><?php echo date('Y-m-d', strtotime($contest['start_at'])); ?></span>
                </div>
                <div class="detail-item">
                  <i class="far fa-clock"></i>
                  <span><?php echo $contest['duration_minutes']; ?> • <?php echo date('H:i', strtotime($contest['start_at'])); ?></span>
                </div>
                <div class="detail-item">
                  <i class="fas fa-users"></i>
                  <span><?php echo $contest['participants']; ?> registered</span>
                </div>
              </div>

              <form method="POST" class="contest-action">
                <input type="hidden" name="contest_id" value="<?php echo $contest['contest_id']; ?>">
                <?php if ($isRegistered): ?>
                  <button type="button" class="register-btn registered" disabled>
                    Registered
                  </button>
                <?php elseif (isset($_SESSION['user_id'])): ?>
                  <button type="submit" name="register_contest" class="register-btn">Register</button>
                <?php else: ?>
                  <button type="button" class="register-btn" onclick="openModal('login'); return false;">Register</button>
                <?php endif; ?>
              </form>
            </div>
          <?php endfor; ?>
        </div>

        <!-- Hidden Cards Container -->
        <?php if (count($upcomingContests) > 3): ?>
          <div class="contests-grid hidden" id="upcomingHidden">
            <?php
            for ($i = 3; $i < count($upcomingContests); $i++):
              $contest = $upcomingContests[$i];
              $isRegistered = in_array($contest['contest_id'], $userRegistrations);
            ?>
              <div class="contest-card">
                <div class="contest-title"><?php echo htmlspecialchars($contest['title']); ?></div>
                <div class="contest-details">
                  <div class="detail-item">
                    <i class="far fa-calendar"></i>
                    <span><?php echo date('Y-m-d', strtotime($contest['start_at'])); ?></span>
                  </div>
                  <div class="detail-item">
                    <i class="far fa-clock"></i>
                    <span><?php echo $contest['duration_minutes']; ?> • <?php echo date('H:i', strtotime($contest['start_at'])); ?></span>
                  </div>
                  <div class="detail-item">
                    <i class="fas fa-users"></i>
                    <span><?php echo $contest['participants']; ?> registered</span>
                  </div>
                </div>

                <form method="POST" class="contest-action">
                  <input type="hidden" name="contest_id" value="<?php echo $contest['contest_id']; ?>">
                  <?php if ($isRegistered): ?>
                    <button type="button" class="register-btn registered" disabled>
                      <i class="fas fa-check"></i> Registered
                    </button>
                  <?php elseif (isset($_SESSION['user_id'])): ?>
                    <button type="submit" name="register_contest" class="register-btn">Register</button>
                  <?php else: ?>
                    <button type="button" class="register-btn" onclick="openModal('login'); return false;">Register</button>
                  <?php endif; ?>
                </form>
              </div>
            <?php endfor; ?>
          </div>

          <div class="view-more-container">
            <button class="view-more-btn" id="viewMoreUpcoming" onclick="toggleViewMore('upcoming')">View More</button>
          </div>
        <?php endif; ?>
      </div>

      <!-- Past Contests -->
      <div class="contests-group">
        <div class="group-header">
          <h2><i class="fas fa-trophy"></i> Past Contests</h2>
        </div>

        <div class="contests-grid" id="pastGrid">
          <?php
          $displayCount = min(3, count($pastContests));
          for ($i = 0; $i < $displayCount; $i++):
            $contest = $pastContests[$i];
          ?>
            <div class="contest-card ">
              <div class="contest-title"><?php echo htmlspecialchars($contest['title']); ?></div>
              <div class="contest-details">
                <div class="detail-item">
                  <i class="far fa-calendar"></i>
                  <span><?php echo date('Y-m-d', strtotime($contest['start_at'])); ?></span>
                </div>
                <div class="detail-item">
                  <i class="fas fa-crown"></i>
                  <span class="winner-name">Winner • TBD</span>
                </div>
                <div class="detail-item">
                  <i class="fas fa-users"></i>
                  <span><?php echo $contest['participants']; ?> participants</span>
                </div>
              </div>
            </div>
          <?php endfor; ?>
        </div>

        <!-- Hidden Cards Container -->
        <?php if (count($pastContests) > 3): ?>
          <div class="contests-grid hidden" id="pastHidden">
            <?php
            for ($i = 3; $i < count($pastContests); $i++):
              $contest = $pastContests[$i];
            ?>
              <div class="contest-card">
                <div class="contest-title"><?php echo htmlspecialchars($contest['title']); ?></div>
                <div class="contest-details">
                  <div class="detail-item">
                    <i class="far fa-calendar"></i>
                    <span><?php echo date('Y-m-d', strtotime($contest['start_at'])); ?></span>
                  </div>
                  <div class="detail-item">
                    <i class="fas fa-crown"></i>
                    <span class="winner-name">Winner • TBD</span>
                  </div>
                  <div class="detail-item">
                    <i class="fas fa-users"></i>
                    <span><?php echo $contest['participants']; ?> participants</span>
                  </div>
                </div>
              </div>
            <?php endfor; ?>
          </div>

          <div class="view-more-container">
            <button class="view-more-btn" id="viewMorePast" onclick="toggleViewMore('past')">View More</button>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </section>

  <script>
    function toggleViewMore(section) {
      const hiddenGrid = document.getElementById(section + 'Hidden');
      const viewMoreBtn = document.getElementById('viewMore' + section.charAt(0).toUpperCase() + section.slice(1));

      if (hiddenGrid.classList.contains('hidden')) {
        hiddenGrid.classList.remove('hidden');
        viewMoreBtn.textContent = 'View Less';
      } else {
        hiddenGrid.classList.add('hidden');
        viewMoreBtn.textContent = 'View More';
      }
    }
  </script>
</body>

</html>
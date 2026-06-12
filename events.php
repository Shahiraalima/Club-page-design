<?php
session_start();
include 'config/database.php';

$filterType = isset($_GET['type']) ? strtolower($_GET['type']) : 'upcoming';

$upcomingQuery = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC";
$upcomingResult = mysqli_query($connection, $upcomingQuery);
$upcomingEvents = [];
while ($row = mysqli_fetch_assoc($upcomingResult)) {
  $upcomingEvents[] = $row;
}

$pastQuery = "SELECT * FROM events WHERE event_date < CURDATE() ORDER BY event_date DESC";
$pastResult = mysqli_query($connection, $pastQuery);
$pastEvents = [];
while ($row = mysqli_fetch_assoc($pastResult)) {
  $pastEvents[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Events & Workshops - SGIPC</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <script src="https://kit.fontawesome.com/51da783424.js" crossorigin="anonymous"></script>

</head>

<body>
  <?php include 'components/nav.php'; ?>
  <?php include 'components/modals/event_modal.php'; ?>

  <section class="events-section">
    <div class="events-container">
      <!-- Page Title -->
      <div class="group-header">
        <h1><i class="fas fa-calendar-alt"></i> Events & Workshops</h1>
        <p>Explore our upcoming and past events & workshops</p>
      </div>


      <!-- Filter Buttons -->
      <div class="events-filter">
        <a href="?type=upcoming" class="filter-btn <?php echo ($filterType === 'upcoming') ? 'active' : ''; ?>">
          <i class="far fa-lightbulb"></i> Upcoming
        </a>
        <a href="?type=past" class="filter-btn <?php echo ($filterType === 'past') ? 'active' : ''; ?>">
          <i class="fas fa-book-reader"></i> Past
        </a>
      </div>

      <!-- Upcoming Events -->
      <?php if ($filterType === 'upcoming'): ?>
        <div class="contests-group">
          <div class="group-header">
            <h2><i class="far fa-calendar"></i> Upcoming Events & Workshops</h2>
          </div>

          <?php if (count($upcomingEvents) > 0): ?>
            <div class="events-grid">
              <?php foreach ($upcomingEvents as $event): ?>
                <div class="event-card">
                  <div class="event-card-header">
                    <div>
                      <div class="event-title"><?php echo htmlspecialchars($event['title']); ?></div>
                    </div>
                    <div class="event-type-badge">
                      <?php
                      if ($event['type']) {
                        echo htmlspecialchars($event['type']);
                      } else {
                        echo 'Event';
                      }
                      ?>
                    </div>
                  </div>

                  <div class="event-details">
                    <div class="detail-item">
                      <i class="far fa-calendar"></i>
                      <span><?php echo date('M d, Y', strtotime($event['event_date'])); ?></span>
                    </div>

                    <?php if ($event['location']): ?>
                      <div class="detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo htmlspecialchars($event['location']); ?></span>
                      </div>
                    <?php endif; ?>

                    <?php if ($event['duration_minutes']): ?>
                      <div class="detail-item">
                        <i class="far fa-clock"></i>
                        <span><?php echo $event['duration_minutes']; ?> mins</span>
                      </div>
                    <?php endif; ?>

                    <?php if ($event['description']): ?>
                      <div class="event-description">
                        <?php echo htmlspecialchars($event['description']); ?>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="event-actions">
                    <button class="event-action-btn" onclick="openModal('login'); return false;">
                      <i class="fas fa-arrow-right"></i> Learn More
                    </button>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="no-events">
              <p>No upcoming events at the moment. Check back soon!</p>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <!-- Past Events -->
      <?php if ($filterType === 'past'): ?>
        <div class="contests-group">
          <div class="group-header">
            <h2><i class="fas fa-history"></i> Past Events & Workshops</h2>
          </div>

          <?php if (count($pastEvents) > 0): ?>
            <div class="events-grid">
              <?php foreach ($pastEvents as $event): ?>
                <div class="event-card">
                  <div class="event-card-header">
                    <div>
                      <div class="event-title"><?php echo htmlspecialchars($event['title']); ?></div>
                    </div>
                    <div class="event-type-badge">
                      <?php
                      if ($event['type']) {
                        echo htmlspecialchars($event['type']);
                      } else {
                        echo 'Event';
                      }
                      ?>
                    </div>
                  </div>

                  <div class="event-details">
                    <div class="detail-item">
                      <i class="far fa-calendar"></i>
                      <span><?php echo date('M d, Y', strtotime($event['event_date'])); ?></span>
                    </div>

                    <?php if ($event['location']): ?>
                      <div class="detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo htmlspecialchars($event['location']); ?></span>
                      </div>
                    <?php endif; ?>

                    <?php if ($event['duration_minutes']): ?>
                      <div class="detail-item">
                        <i class="far fa-clock"></i>
                        <span><?php echo $event['duration_minutes']; ?> mins</span>
                      </div>
                    <?php endif; ?>

                    <?php if ($event['description']): ?>
                      <div class="event-description">
                        <?php echo htmlspecialchars($event['description']); ?>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="event-actions">
                    <button class="event-action-btn" onclick="openModal('login'); return false;">
                      <i class="fas fa-arrow-right"></i> View Details
                    </button>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="no-events">
              <p>No past events found.</p>
            </div>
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
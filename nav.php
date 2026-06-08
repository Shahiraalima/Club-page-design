<header>
  <nav>
    <span><a href="#" class="logo-heading">SGIPC</a></span>

    <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
    <div class="nav-right">

      <input type="checkbox" id="click">

      <label for="click" class="menu-btn"><i class="fas fa-bars"></i></label>

      <ul>
        <li><a href="index.php" name="hero" class="nav-link <?php echo ($currentPage === 'index.php') ? 'active' : '' ?>">Home</a></li>

        <li><a href="contests.php" name="countdown" class="nav-link <?php echo ($currentPage === 'index.php' && (isset($_GET['section']) && $_GET['section'] === 'countdown')) ? 'active' : '' ?>">Contests</a></li>

        <li><a href="lb.php" name="leaderboard" class="nav-link <?php echo ($currentPage === 'lb.php' || $currentPage === 'leaderboard.php') ? 'active' : '' ?>">Leaderboard</a></li>

        <li><a href="#events" name="events" class="nav-link <?php echo ($currentPage === 'index.php' && (isset($_GET['section']) && $_GET['section'] === 'events')) ? 'active' : '' ?>">Events</a></li>

        <li><a href="#blogs" name="blogs" class="nav-link <?php echo ($currentPage === 'index.php' && (isset($_GET['section']) && $_GET['section'] === 'blogs')) ? 'active' : '' ?>">Blogs</a></li>

        <li><a href="#about" name="about" class="nav-link <?php echo ($currentPage === 'index.php' && (isset($_GET['section']) && $_GET['section'] === 'about')) ? 'active' : '' ?>">About</a></li>

        <?php if (!isset($_SESSION['user_id'])): ?>

          <li><a href="#" class="nav-link" onclick="openModal('login'); return false;">Login</a></li>

          <li><a href="#" class="nav-link" onclick="openModal('register'); return false;">Register</a></li>

        <?php endif; ?>

      </ul>

      <?php if (isset($_SESSION['user_id'])): ?>

        <div class="profile">

          <div class="profile-btn" id="profileBtn">

            <span><i class="far fa-user"></i></span>

            <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>

            <div class="profile-dropdown" id="profileDropdown">

              <a href="profile.php">Profile</a>

              <?php
              if ($_SESSION['role'] === 'Admin'):
              ?>
                <a href="admin_dashboard.php?tab=users"> Admin Dashboard</a>
              <?php endif; ?>

              <a href="logout.php">Logout</a>

            </div>

          </div>

        </div>

      <?php endif; ?>

    </div>

  </nav>

</header>
<!-- Modal Backdrop -->
<div id="modalBackdrop" class="modal-backdrop"></div>

<!-- Login Modal -->
<div id="loginModal" class="modal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('login')">&times;</button>
    <h2>Login</h2>
    <form action="login.php" method="POST">
      <div>
        <label>Email</label>
        <input type="email" placeholder="Enter your email" name="email" required>
      </div>
      <div>
        <label>Password</label>
        <input type="password" placeholder="Enter your password" name="password" required>
      </div>
      <button type="submit" class="submit-btn">Login</button>
    </form>
    <p class="modal-footer">Don't have an account? <a href="#" onclick="switchModal('register'); return false;">Register</a></p>
  </div>
</div>

<!-- Register Modal -->
<div id="registerModal" class="modal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('register')">&times;</button>
    <h2>Create Your Account</h2>
    <form action="register.php" method="POST">
      <div>
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter your username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
      </div>
      <div>
        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="Enter your full name" value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
      </div>
      <div>
        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
      </div>
      <div>
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>
      </div>
      <button type="submit" name="register-btn" class="submit-btn">Register</button>
    </form>
    <p class="modal-footer">Already have an account? <a href="#" onclick="switchModal('login'); return false;">Login</a></p>
  </div>
</div>

<!-- Contact Modal -->
<div id="contactModal" class="modal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('contact')">&times;</button>
    <h2>Contact Us</h2>
    <form action="contact.php" method="POST">
      <div>
        <label>Name</label>
        <input type="text" placeholder="Enter your name" name="name" required>
      </div>
      <div>
        <label>Email</label>
        <input type="email" placeholder="Enter your email" name="email" required>
      </div>
      <div>
        <label>Subject</label>
        <input type="text" placeholder="Enter subject" name="subject" required>
      </div>
      <div>
        <label>Message</label>
        <textarea placeholder="Enter your message" rows="4" name="message" required></textarea>
      </div>
      <button type="submit" class="submit-btn">Send Message</button>
    </form>
  </div>
</div>


<!-- Join leaderboard modal -->
<div id="joinModal" class="modal">
  <div class="modal-content">

    <button class="close-btn" onclick="closeModal('join')">&times;</button>

    <h2>Join Leaderboard</h2>

    <form action="join_lb.php" method="POST" class="modal-form">

      <div class="input-group">
        <label>Handle (Add your competitive programming handle)</label>
        <input type="text" name="handle"
          placeholder="e.g. code_name"
          required>
      </div>

      <div class="input-group">
        <label>Rating </label>
        <input type="number" name="rating"
          min="0"
          step="1"
          placeholder="e.g. 1500">
      </div>

      <input type="hidden" name="user_id"
        value="<?php echo $_SESSION['user_id'] ?? ''; ?>">

      <button type="submit" name="join-submit" class="submit-btn">
        Join
      </button>

    </form>
  </div>
</div>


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

<!-- Edit Leaderboard Entry Modal -->
<div id="editLeaderboardModal" class="modal">
  <div class="modal-content">

    <button class="close-btn" onclick="closeModal('editLeaderboard')">&times;</button>

    <h2>Edit Leaderboard Entry</h2>

    <form method="POST" action="lb.php" class="modal-form">
      <input type="hidden" name="l_id" id="editL_id">

      <div class="input-group">
        <label>Handle</label>
        <input type="text" name="handle" id="editHandle" required>
      </div>

      <div class="input-group">
        <label>Rating</label>
        <input type="number" name="rating" id="editRating" min="0">
      </div>

      <div class="input-group">
        <label>Problems Solved</label>
        <input type="number" name="solved" id="editSolved" min="0">
      </div>

      <button type="submit" name="update_entry" class="submit-btn">Update Entry</button>

    </form>
  </div>
</div>
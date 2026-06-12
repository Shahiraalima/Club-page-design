<!-- Modal Backdrop -->
<div id="modalBackdrop" class="modal-backdrop"></div>

<!-- Login Modal -->
<div id="loginModal" class="modal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('login')">&times;</button>
    <h2>Login</h2>
    <form action="actions/auth_login.php" method="POST">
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
    <form action="actions/auth_register.php" method="POST">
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
    <form action="actions/contact.php" method="POST">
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
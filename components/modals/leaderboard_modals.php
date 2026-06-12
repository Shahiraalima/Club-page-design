<!-- Modal Backdrop -->
<div id="modalBackdrop" class="modal-backdrop"></div>

<!-- Join leaderboard modal -->
<div id="joinModal" class="modal">
  <div class="modal-content">

    <button class="close-btn" onclick="closeModal('join')">&times;</button>

    <h2>Join Leaderboard</h2>

    <form action=".../actions/process_lb.php" method="POST" class="modal-form">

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

<!-- Edit Leaderboard Entry Modal -->
<div id="editLeaderboardModal" class="modal">
  <div class="modal-content">

    <button class="close-btn" onclick="closeModal('editLeaderboard')">&times;</button>

    <h2>Edit Leaderboard Entry</h2>

    <form method="POST" class="modal-form">
      <input type="hidden" name="l_id" id="editL_id">

      <div class="input-group">
        <label>Handle</label>
        <input type="text" name="handle" id="editLbHandle" required>
      </div>

      <div class="input-group">
        <label>Rating</label>
        <input type="number" name="rating" id="editLbRating" min="0">
      </div>

      <div class="input-group">
        <label>Problems Solved</label>
        <input type="number" name="solved" id="editLbSolved" min="0">
      </div>

      <button type="submit" name="update_entry" class="submit-btn">Update Entry</button>

    </form>
  </div>
</div>
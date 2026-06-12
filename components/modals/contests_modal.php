<!-- Modal Backdrop -->
<div id="modalBackdrop" class="modal-backdrop"></div>


<!-- Edit Contest Details modal -->
<div id="editContestModal" class="modal">
  <div class="modal-content">

    <button class="close-btn" onclick="closeModal('editContest')">&times;</button>

    <h2>Edit Contest Entry</h2>

    <form action="/Club page design/actions/process_contest.php" method="POST" class="modal-form">
      <input type="hidden" name="contest_id" id="editCon_id">

      <div class="input-group">
        <label>Title</label>
        <input type="text" name="title" id="editConTitle" required>
      </div>

      <div class="input-group">
        <label>Start At</label>
        <input type="datetime-local" name="start_at" id="editConStart" required>
      </div>

      <div class="input-group">
        <label>Duration (Minutes)</label>
        <input type="number" name="duration" id="editConDuration" min="1" required>
      </div>

      <div class="input-group">
        <label>Registration Link</label>
        <input type="url" name="link" id="editConLink" placeholder="https://...">
      </div>

      <button type="submit" name="update_contest" class="submit-btn">Update Contest</button>

    </form>
  </div>
</div>


<!-- Create a new contest modal -->
<div id="createContestModal" class="modal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('createContest')">&times;</button>
    <h2>Create New Contest</h2>

    <form action="/Club page design/actions/process_contest.php" method="POST" class="modal-form">
      <div class="input-group">
        <label>Contest Title</label>
        <input type="text" name="title" id="newConTitle" placeholder="e.g., CodeSprint 2026" required>
      </div>

      <div class="input-group">
        <label>Start At</label>
        <input type="datetime-local" name="start_at" id="newConStart" required>
      </div>

      <div class="input-group">
        <label>Duration (Minutes)</label>
        <input type="number" name="duration" id="newConDuration" min="1" placeholder="e.g., 120" required>
      </div>

      <div class="input-group">
        <label>Registration Link</label>
        <input type="url" name="link" id="newConLink" placeholder="https://vjudge.net/contest/...">
      </div>

      <button type="submit" name="create_contest" class="submit-btn">Create Contest</button>
    </form>
  </div>
</div>
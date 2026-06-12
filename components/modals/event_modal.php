<!-- Modal Backdrop -->
<div id="modalBackdrop" class="modal-backdrop"></div>


<div id="eventModal" class="modal">
  <div class="modal-content modal-lg">
    <button class="close-btn" onclick="closeModal('event')">&times;</button>
    <h2 id="eventModalTitle">Create New Event</h2>

    <form action="/Club page design/actions/process_event.php" method="POST" id="eventForm" class="modal-form">
      <input type="hidden" name="event_id" id="eventId">

      <div class="input-group">
        <label>Event Title *</label>
        <input type="text" name="title" id="eventTitle" required>
      </div>


      <div class="form-row">
        <div class="input-group">
          <label>Date & Time</label>
          <input type="datetime-local" name="date" id="eventDate">
        </div>
        <div class="input-group">
          <label>Event Type</label>
          <input type="text" name="type" id="eventType" placeholder="e.g. Workshop, Seminar">
        </div>
      </div>

      <div class="form-row">
        <div class="input-group">
          <label>Location</label>
          <input type="text" name="location" id="eventLocation" placeholder="e.g. Lab 3, Online Zoom">
        </div>
        <div class="input-group">
          <label>Duration</label>
          <input type="text" name="duration" id="eventDuration" placeholder="e.g. 2 hours, 3 days">
        </div>
      </div>

      <div class="input-group">
        <label>Description</label>
        <textarea name="description" id="eventDescription" rows="4"></textarea>
      </div>

      <div class="form-actions">
        <button type="submit" id="eventSubmitBtn" name="create_event" class="submit-btn">Create Event</button>
      </div>
    </form>
  </div>
</div>
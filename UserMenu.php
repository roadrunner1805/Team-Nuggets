<?php
$requiredRole = 'user';
include 'auth.php';

$pageTitle = 'My Tasks';
include 'header.php';
?>

<main>
  <h1>My Tasks</h1>

  <div class="panel">
    <h2>My board</h2>

    <div class="board">
      <div class="col" id="Not Started">
        <h3>Not Started</h3>
        <div class="card" data-status="Not Started">
          <div class="card-title">Task 1</div>
          <div class="card-desc">Set up the project database and seed it with test data.</div>
          <div class="card-meta">
            <span class="hours-text">4:00 planned, 0:00 actual</span>
            <span>Due Oct 1 <small class="late">Overdue</small></span>
          </div>
          <small class="pending-note" hidden></small>
          <details>
            <summary class="btn gray small">Update</summary>
            <div class="card-edit">
              <label>Actual hours <span class="req">*</span></label>
              <div class="hours"><input type="number" class="act-hrs" min="0" value="0"> : <select class="act-mins"><option value="0" selected>00</option><option value="15">15</option><option value="30">30</option><option value="45">45</option></select></div>
              <label>Status note</label>
              <textarea></textarea>
              <p class="late hours-error" hidden>Enter your actual hours before submitting.</p>
              <button class="small" onclick="submitUpdate(this)">Submit</button>
            </div>
          </details>
        </div>
      </div>

      <div class="col wip" id="WIP"><h3>WIP</h3></div>
      <div class="col done" id="Completed"><h3>Completed</h3></div>
      <div class="col" id="Archive"><h3>Archive</h3></div>
      <div class="col suspended" id="Suspended"><h3>Suspended</h3></div>
    </div>
  </div>
</main>

<script src="js/user.js?v=<?= filemtime(__DIR__ . '/js/user.js') ?>"></script>

<?php include 'footer.php'; ?>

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
        <div class="card" draggable="true" data-status="Not Started">
          <div class="card-title">Task 1</div>
          <div class="card-desc">Set up the project database and seed it with test data.</div>
          <div class="card-meta">
            <span>4:00 planned</span>
            <span>Due Oct 1 <small class="late">Overdue</small></span>
          </div>
          <small class="pending-note" hidden></small>
          <details>
            <summary class="btn gray small">Update</summary>
            <div class="card-edit">
              <label>Actual hours <span class="req hours-req" hidden>* required to complete</span></label>
              <div class="hours"><input type="number" class="act-hrs" min="0" value="0"> : <select class="act-mins"><option selected>00</option><option>15</option><option>30</option><option>45</option></select></div>
              <label>Status note</label>
              <textarea></textarea>
              <label>Request status change</label>
              <select class="status" onchange="markHoursRequired(this.closest('.card'))">
                <option selected>Not Started</option><option>WIP</option><option>On Hold</option><option>Completed</option>
                <option>Archive</option><option>Suspended</option>
              </select>
              <p class="sub">Your manager must approve any change before it takes effect.</p>
              <p class="late hours-error" hidden>Enter your actual hours before marking this task Completed.</p>
              <button class="small" onclick="submitUpdate(this.closest('.card'))">Submit for approval</button>
            </div>
          </details>
        </div>
      </div>

      <div class="col wip" id="WIP"><h3>WIP</h3></div>
      <div class="col hold" id="On Hold"><h3>On Hold</h3></div>
      <div class="col done" id="Completed"><h3>Completed</h3></div>
      <div class="col" id="Archive"><h3>Archive</h3></div>
      <div class="col suspended" id="Suspended"><h3>Suspended</h3></div>
    </div>
  </div>
</main>

<script>
  // Drag a card to another column to request that status. The card stays
  // marked as pending until the manager approves the change.
  var dragged = null;

  function setRequested(card, status) {
    var pending = status !== card.dataset.status;
    card.classList.toggle('pending', pending);
    var note = card.querySelector('.pending-note');
    note.hidden = !pending;
    note.textContent = pending ? 'Moving to ' + status + '. Open Update and submit for approval.' : '';
    card.querySelector('select.status').value = status;
    markHoursRequired(card);
  }

  // Completed needs actual hours, so open the update form and point at the field
  function markHoursRequired(card) {
    var completing = card.querySelector('select.status').value === 'Completed';
    card.querySelector('.hours-req').hidden = !completing;
    card.querySelector('.hours').classList.toggle('needs-hours', completing);
    if (!completing) card.querySelector('.hours-error').hidden = true;
    if (completing) {
      card.querySelector('details').open = true;
      card.querySelector('.act-hrs').focus();
    }
  }

  function submitUpdate(card) {
    var mins = Number(card.querySelector('.act-hrs').value) * 60 + Number(card.querySelector('.act-mins').value);
    var missing = card.querySelector('select.status').value === 'Completed' && !(mins > 0);
    card.querySelector('.hours-error').hidden = !missing;
    if (missing) { card.querySelector('.act-hrs').focus(); return; }

    // Sent: the card keeps its outline until the manager approves
    var note = card.querySelector('.pending-note');
    note.textContent = 'Waiting for approval';
    note.hidden = false;
    card.classList.add('pending');
    card.querySelector('details').open = false;
  }

  document.querySelectorAll('.board .card').forEach(function (card) {
    card.addEventListener('dragstart', function (e) {
      // Let people select text inside the update form instead of dragging
      if (e.target.closest && e.target.closest('input, textarea, select')) { e.preventDefault(); return; }
      dragged = card;
      card.classList.add('dragging');
      e.dataTransfer.effectAllowed = 'move';
    });
    card.addEventListener('dragend', function () {
      card.classList.remove('dragging');
      dragged = null;
    });
  });

  document.querySelectorAll('.board .col').forEach(function (col) {
    col.addEventListener('dragover', function (e) {
      if (!dragged) return;
      e.preventDefault();
      col.classList.add('drag-over');
    });
    col.addEventListener('dragleave', function (e) {
      if (!col.contains(e.relatedTarget)) col.classList.remove('drag-over');
    });
    col.addEventListener('drop', function (e) {
      e.preventDefault();
      col.classList.remove('drag-over');
      if (!dragged || dragged.parentNode === col) return;
      col.appendChild(dragged);
      setRequested(dragged, col.id);
    });
  });
</script>

<?php include 'footer.php'; ?>

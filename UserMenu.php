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
        <details class="card">
          <summary>Task 1</summary>
          <small>Planned 4:00</small>
          <div class="hours">Actual <input type="number" min="0" value="0"> : <select><option selected>00</option><option>15</option><option>30</option><option>45</option></select></div>
          <label>Status note</label>
          <textarea></textarea>
          <label>Request status change</label>
          <select>
            <option>Not Started</option><option>WIP</option><option>Completed</option>
            <option>Archive</option><option>Suspended</option>
          </select>
          <br><br><button onclick="moveCard(this)">Submit for approval</button>
        </details>
      </div>

      <div class="col wip" id="WIP">
        <h3>WIP</h3>
        <details class="card">
          <summary>Task 2</summary>
          <small>Planned 6:00</small>
          <div class="hours">Actual <input type="number" min="0" value="3"> : <select><option>00</option><option>15</option><option selected>30</option><option>45</option></select></div>
          <label>Status note</label>
          <textarea></textarea>
          <label>Request status change</label>
          <select>
            <option>Not Started</option><option selected>WIP</option><option>Completed</option>
            <option>Archive</option><option>Suspended</option>
          </select>
          <br><br><button onclick="moveCard(this)">Submit for approval</button>
          <p><small>Waiting for manager approval (requested: Completed)</small></p>
        </details>
      </div>

      <div class="col done" id="Completed"><h3>Completed</h3></div>
      <div class="col" id="Archive"><h3>Archive</h3></div>
      <div class="col suspended" id="Suspended"><h3>Suspended</h3></div>
    </div>
  </div>
</main>

<script>
// Move the card to the chosen column and outline it until a manager approves
function moveCard(btn) {
  var card = btn.closest('.card');
  var status = card.querySelector('select').value;
  card.classList.add('pending');
  document.getElementById(status).appendChild(card);
}
</script>

<?php include 'footer.php'; ?>

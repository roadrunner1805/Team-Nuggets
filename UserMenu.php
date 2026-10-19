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
        <div class="card">
          <div class="card-title">Task 1</div>
          <div class="card-desc">Set up the project database and seed it with test data.</div>
          <div class="card-meta">
            <span>4:00 planned</span>
            <span>Due Oct 1 <small class="late">Overdue</small></span>
          </div>
          <details>
            <summary class="btn gray small">Update</summary>
            <div class="card-edit">
              <label>Actual hours</label>
              <div class="hours"><input type="number" min="0" value="0"> : <select><option selected>00</option><option>15</option><option>30</option><option>45</option></select></div>
              <label>Status note</label>
              <textarea></textarea>
              <label>Request status change</label>
              <select class="status">
                <option selected>Not Started</option><option>WIP</option><option>On Hold</option><option>Completed</option>
                <option>Archive</option><option>Suspended</option>
              </select>
              <p class="sub">Your manager must approve any change before it takes effect.</p>
              <button class="small">Submit for approval</button>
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

<?php include 'footer.php'; ?>

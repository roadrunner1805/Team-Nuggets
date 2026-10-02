<?php
$requiredRole = 'manager';
include 'auth.php';

$pageTitle = 'Team Overview';
include 'header.php';
?>

<main>
  <h1>Team Overview</h1>

  <p>
    <button>+ New project</button>
    <button class="gray">+ New task</button>
  </p>

  <div class="panel">
    <h2>Approval queue</h2>
    <table>
      <tr><th>Task</th><th>Requested by</th><th>Current status</th><th>Requested status</th><th></th></tr>
      <tr>
        <td>Task 2</td><td>First1 Last1 <span class="role">(User)</span></td><td>WIP</td><td>Completed</td>
        <td><button>Approve</button> <button class="gray">Send back</button></td>
      </tr>
    </table>
  </div>

  <div class="panel">
    <h2>My team</h2>
    <table>
      <tr><th>User</th><th>Open tasks</th></tr>
      <tr><td>First1 Last1 <span class="role">(User)</span></td><td>2</td></tr>
      <tr><td>First2 Last2 <span class="role">(User)</span></td><td>1</td></tr>
    </table>
  </div>

  <div class="panel">
    <h2>Project board — Project 1</h2>
    <div class="board">
      <div class="col">
        <h3>Not Started (1)</h3>
        <div class="card">Task 1<small>First1 Last1 <span class="role">(User)</span></small>
          <div class="hours">Planned <input type="number" min="0" value="4"> : <select><option selected>00</option><option>15</option><option>30</option><option>45</option></select></div>
          <small>Actual 0:00</small>
        </div>
      </div>
      <div class="col wip">
        <h3>WIP (1)</h3>
        <div class="card">Task 2<small>First1 Last1 <span class="role">(User)</span></small>
          <div class="hours">Planned <input type="number" min="0" value="6"> : <select><option selected>00</option><option>15</option><option>30</option><option>45</option></select></div>
          <small>Actual 3:30</small>
        </div>
      </div>
      <div class="col done">
        <h3>Completed (1)</h3>
        <div class="card">Task 3<small>First2 Last2 <span class="role">(User)</span></small>
          <div class="hours">Planned <input type="number" min="0" value="2"> : <select><option>00</option><option>15</option><option selected>30</option><option>45</option></select></div>
          <small>Actual 2:15</small>
        </div>
      </div>
      <div class="col"><h3>Archive (0)</h3></div>
      <div class="col suspended"><h3>Suspended (0)</h3></div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>

<?php
$requiredRole = 'manager';
include 'auth.php';

$pageTitle = 'Team Overview';
include 'header.php';
?>

<main>
  <h1>Team Overview</h1>

  <details class="panel">
    <summary class="btn">+ New task</summary>
    <h2>New task</h2>
    <form>
      <label>Task name <span class="req">*</span></label>
      <input type="text" id="ntName" required>

      <label>Description <span class="req">*</span></label>
      <textarea id="ntDesc" required></textarea>

      <div class="row">
        <div>
          <label>Project</label>
          <select id="ntProject"><option>Project 1</option></select>
        </div>
        <div>
          <label>Assign to <span class="req">*</span></label>
          <select id="ntUser" required>
            <option value="">Select a user</option>
            <option>Joshua Branch</option>
            <option>Ethan Nordman</option>
          </select>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Planned hours <span class="req">*</span></label>
          <div class="hours">
            <input type="number" id="ntHrs" min="0" value="0" required> :
            <select id="ntMins"><option>00</option><option>15</option><option>30</option><option>45</option></select>
          </div>
        </div>
        <div>
          <label>Deadline</label>
          <input type="date" id="ntDue">
        </div>
      </div>

      <br>
      <button type="submit">Create task</button>
      <button type="reset" class="gray">Clear</button>
    </form>
  </details>

  <div class="panel">
    <h2>Task completion rate</h2>
    <p class="rate">33% <span class="sub">1 of 3 tasks completed</span></p>
  </div>

  <div class="panel">
    <h2>Task list</h2>
    <table>
      <tr><th>Task</th><th>Project</th><th>Assigned to</th><th>Deadline</th><th>Status</th></tr>
      <tr><td>Task 1</td><td>Project 1</td><td>Joshua Branch <span class="role">(User)</span></td><td>Oct 1</td><td>Not Started</td></tr>
      <tr><td>Task 2</td><td>Project 1</td><td>Joshua Branch <span class="role">(User)</span></td><td>Oct 4</td><td>WIP</td></tr>
      <tr><td>Task 3</td><td>Project 1</td><td>Ethan Nordman <span class="role">(User)</span></td><td>Sep 30</td><td>Completed</td></tr>
    </table>
  </div>

  <div class="panel">
    <h2>Delays and bottlenecks</h2>
    <table>
      <tr><th>Task</th><th>Assigned to</th><th>Deadline</th><th>Status</th><th>Issue</th></tr>
      <tr><td>Task 1</td><td>Joshua Branch <span class="role">(User)</span></td><td>Oct 1</td><td>Not Started</td><td class="late">1 day overdue</td></tr>
      <tr><td>Task 2</td><td>Joshua Branch <span class="role">(User)</span></td><td>Oct 4</td><td>WIP</td><td class="soon">Due in 2 days, waiting on approval</td></tr>
    </table>
  </div>

  <div class="panel">
    <h2>KPI: Time to resolution</h2>
    <p class="rate">2.3 days <span class="sub">average across 3 resolved issues</span></p>
    <table>
      <tr><th>Issue</th><th>Type</th><th>Task</th><th>Logged</th><th>Resolved</th><th>Time</th></tr>
      <tr><td>Login page crashes</td><td>Bug</td><td>Task 1</td><td>Sep 28</td><td>Sep 30</td><td>2 days</td></tr>
      <tr><td>Waiting on DB access</td><td>Blocker</td><td>Task 1</td><td>Sep 29</td><td>Oct 2</td><td>3 days</td></tr>
      <tr><td>Unclear requirements</td><td>Issue</td><td>Task 2</td><td>Oct 1</td><td>Oct 3</td><td>2 days</td></tr>
      <tr><td>Approval delayed</td><td>Blocker</td><td>Task 2</td><td>Oct 3</td><td>—</td><td class="soon">Open</td></tr>
    </table>
  </div>

  <div class="panel">
    <h2>Approval queue</h2>
    <table>
      <tr><th>Task</th><th>Requested by</th><th>Current status</th><th>Requested status</th><th></th></tr>
      <tr>
        <td>Task 2</td><td>Joshua Branch <span class="role">(User)</span></td><td>WIP</td><td>Completed</td>
        <td><button>Approve</button> <button class="gray">Send back</button></td>
      </tr>
    </table>
  </div>

  <div class="panel">
    <h2>My team</h2>
    <table>
      <tr><th>User</th><th>Open tasks</th></tr>
      <tr><td>Joshua Branch <span class="role">(User)</span></td><td>2</td></tr>
      <tr><td>Ethan Nordman <span class="role">(User)</span></td><td>1</td></tr>
    </table>
  </div>

  <div class="panel">
    <h2>Project board — Project 1</h2>
    <div class="board">
      <div class="col">
        <h3>Not Started (1)</h3>
        <div class="card">
          <div class="card-title">Task 1</div>
          <div class="card-desc">Set up the project database and seed it with test data.</div>
          <div class="card-meta">
            <span>Joshua Branch</span>
            <span>4:00 planned, 0:00 actual</span>
            <span>Due Oct 1 <small class="late">Overdue</small></span>
          </div>
          <details>
            <summary class="btn gray small">Edit</summary>
            <form class="card-edit">
              <label>Task name *</label><input value="Task 1" required>
              <label>Description *</label><textarea required>Set up the project database and seed it with test data.</textarea>
              <label>Assign to *</label><select required><option selected>Joshua Branch</option><option>Ethan Nordman</option></select>
              <label>Planned hours *</label>
              <div class="hours"><input type="number" min="0" value="4" required> : <select><option selected>00</option><option>15</option><option>30</option><option>45</option></select></div>
              <label>Deadline</label><input type="date" value="2026-10-01">
              <br><br><button type="submit" class="small">Save</button> <button type="button" class="gray small">Delete</button>
            </form>
          </details>
        </div>
      </div>
      <div class="col wip"><h3>WIP (0)</h3></div>
      <div class="col hold"><h3>On Hold (0)</h3></div>
      <div class="col done"><h3>Completed (0)</h3></div>
      <div class="col"><h3>Archive (0)</h3></div>
      <div class="col suspended"><h3>Suspended (0)</h3></div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>

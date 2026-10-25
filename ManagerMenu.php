<?php
$requiredRole = 'manager';
include 'auth.php';

$pageTitle = 'Team Overview';
include 'header.php';
?>

<main>
  <h1>Team Overview</h1>

  <div class="panel">
    <h2>Tasks on time <button type="button" id="ntToggle" style="float:right" onclick="toggleNewTask()">+ New task</button></h2>
    <p class="rate" id="rate"></p>

    <form id="ntForm" class="new-project" onsubmit="createTask(event)" hidden>
      <h3>New task</h3>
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
          <label>Deadline <span class="req">*</span></label>
          <input type="date" id="ntDue" required>
        </div>
      </div>

      <br>
      <button type="submit">Create task</button>
      <button type="reset" class="gray">Clear</button>
    </form>
  </div>

  <div class="panel">
    <h2>Delays and bottlenecks</h2>
    <table>
      <thead><tr><th>Task</th><th>Assigned to</th><th>Deadline</th><th>Status</th><th>Issue</th></tr></thead>
      <tbody id="delays"></tbody>
    </table>
  </div>

  <div class="panel">
    <h2>Time to resolution</h2>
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
      <thead><tr><th>Task</th><th>Requested by</th><th>Current status</th><th>Requested status</th><th></th></tr></thead>
      <tbody id="approvals"></tbody>
    </table>
  </div>

  <div class="panel">
    <h2>My team</h2>
    <table>
      <thead><tr><th>User</th><th>Open tasks</th></tr></thead>
      <tbody id="team"></tbody>
    </table>
  </div>

  <div class="panel">
    <h2>Project board — Project 1</h2>
    <div class="board" id="board"></div>
  </div>
</main>

<script src="js/manager.js?v=<?= filemtime(__DIR__ . '/js/manager.js') ?>"></script>

<?php include 'footer.php'; ?>

<?php
$requiredRole = 'director';
include 'auth.php';

$pageTitle = 'All Projects';
include 'header.php';
?>

<main>
  <h1>All Projects</h1>

  <div class="row">
  <div class="panel">
    <h2>Project completion rate</h2>
    <p class="rate" id="projRate">50% <span class="sub">1 of 2 on time and in scope</span></p>
  </div>

  <div class="panel">
    <h2>Milestones on time</h2>
    <p class="rate">67% <span class="sub">2 of 3 tasks on time or on track</span></p>
    <h3 class="late">Early warnings</h3>
    <ul class="warnings">
      <li>Project 2 is behind schedule</li>
      <li>Task 1 (Project 1) is 1 day overdue</li>
    </ul>
  </div>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2>Projects</h2>
      <div class="panel-tools">
        <input type="search" id="projSearch" placeholder="Search by project or manager" oninput="searchProjects()">
        <button type="button" id="npToggle" onclick="toggleNewProject()">+ New project</button>
      </div>
    </div>

    <form id="npForm" class="new-project" onsubmit="createProject(event)" hidden>
      <h3>New project</h3>
      <label>Project name <span class="req">*</span></label>
      <input type="text" id="npName" required>

      <div class="row">
        <div>
          <label>Manager <span class="req">*</span></label>
          <select id="npManager" required>
            <option value="">Select a manager</option>
            <option>Kyle Hardee (Lvl 1 Manager)</option>
            <option>Jaedon Ruiz (Lvl 1 Manager)</option>
          </select>
        </div>
        <div>
          <label>Deadline <span class="req">*</span></label>
          <input type="date" id="npDue" required>
        </div>
      </div>

      <br>
      <button type="submit">Create project</button>
      <button type="reset" class="gray">Clear</button>
    </form>
    <p id="npDone" class="done-msg" hidden></p>

    <table id="projTable">
      <tr><th>Project</th><th>Manager</th><th>Behind</th><th>Completed</th><th>Deadline</th><th>Status</th></tr>
      <tr><td>Project 1</td><td>Kyle Hardee <span class="role">(Lvl 1 Manager)</span></td><td>0</td><td>1</td><td><input type="date" value="2026-10-30" required onchange="updateRate()"></td><td>WIP</td></tr>
      <tr><td>Project 2</td><td>Jaedon Ruiz <span class="role">(Lvl 1 Manager)</span></td><td>1</td><td>0</td><td><input type="date" value="2026-10-15" required onchange="updateRate()"></td><td>Not started</td></tr>
    </table>
    <p id="projNone" class="sub" hidden>No projects match.</p>
  </div>

  <div class="panel">
    <h2>Active work — all projects</h2>
    <div class="board">
      <div class="col">
        <h3>Not Started (1)</h3>
        <div class="card">
          <div class="card-title">Task 1</div>
          <div class="card-desc">Set up the project database and seed it with test data.</div>
          <div class="card-meta">
            <span>Project 1</span>
            <span>Joshua Branch</span>
            <span>4:00 planned, 0:00 actual</span>
            <span>Due Oct 1</span>
          </div>
        </div>
      </div>
      <div class="col wip"><h3>WIP (0)</h3></div>
      <div class="col done"><h3>Completed (0)</h3></div>
      <div class="col"><h3>Archive (0)</h3></div>
      <div class="col suspended"><h3>Suspended (0)</h3></div>
    </div>
  </div>
</main>

<script src="js/director.js?v=<?= filemtime(__DIR__ . '/js/director.js') ?>"></script>

<?php include 'footer.php'; ?>

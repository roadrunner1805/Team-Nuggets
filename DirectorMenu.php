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
    <h2>Overall completion rate</h2>
    <p class="rate">20% <span class="sub">1 of 5 tasks completed across all projects</span></p>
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
    <h2>Projects <button style="float:right">+ New project</button></h2>
    <p class="sub">Click a project to see what is done and what is next.</p>
    <table>
      <tr><th>Project</th><th>Manager</th><th>Completion</th><th>Behind</th><th>Deadline</th><th>Status</th></tr>
      <tr class="project-row" onclick="toggleProject(this)">
        <td>&#9656; Project 1</td><td>Kyle Hardee <span class="role">(Lvl 1 Manager)</span></td>
        <td>33% <span class="role">(1 of 3)</span></td>
        <td>0</td><td><input type="date" value="2026-10-30" onclick="event.stopPropagation()"></td><td>WIP</td>
      </tr>
      <tr class="project-detail" hidden>
        <td colspan="6">
          <div class="row">
            <div>
              <h3 class="done-head">Done</h3>
              <ul><li>Task 3 — Design login page <span class="role">(Ethan Nordman)</span></li></ul>
            </div>
            <div>
              <h3 class="next-head">Next</h3>
              <ul>
                <li>Task 2 — Build project board <span class="role">(Joshua Branch, WIP, due Oct 4)</span></li>
                <li>Task 1 — Set up database <span class="role">(Joshua Branch, not started, due Oct 1)</span></li>
              </ul>
            </div>
          </div>
        </td>
      </tr>
      <tr class="project-row" onclick="toggleProject(this)">
        <td>&#9656; Project 2</td><td>Jaedon Ruiz <span class="role">(Lvl 1 Manager)</span></td>
        <td>0% <span class="role">(0 of 2)</span></td>
        <td>1</td><td><input type="date" value="2026-10-15" onclick="event.stopPropagation()"> <small class="late">At risk</small></td><td>Not started</td>
      </tr>
      <tr class="project-detail" hidden>
        <td colspan="6">
          <div class="row">
            <div>
              <h3 class="done-head">Done</h3>
              <p class="sub">Nothing completed yet.</p>
            </div>
            <div>
              <h3 class="next-head">Next</h3>
              <ul>
                <li>Task 4 — Gather requirements <span class="role">(Not assigned, due Oct 10)</span></li>
                <li>Task 5 — Draft schedule <span class="role">(Not assigned, due Oct 14)</span></li>
              </ul>
            </div>
          </div>
        </td>
      </tr>
    </table>
  </div>

  <div class="panel">
    <h2>Projects by status</h2>
    <div class="tiles">
      <div class="tile"><span class="tile-num">1</span>Not Started</div>
      <div class="tile wip"><span class="tile-num">1</span>WIP</div>
      <div class="tile done"><span class="tile-num">0</span>Completed</div>
    </div>
  </div>
</main>

<script>
  function toggleProject(row) {
    var detail = row.nextElementSibling;
    detail.hidden = !detail.hidden;
    row.cells[0].innerHTML = row.cells[0].innerHTML.replace(detail.hidden ? '▾' : '▸', detail.hidden ? '▸' : '▾');
  }
</script>

<?php include 'footer.php'; ?>

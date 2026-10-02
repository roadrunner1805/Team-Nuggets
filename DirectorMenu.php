<?php
$requiredRole = 'director';
include 'auth.php';

$pageTitle = 'All Projects';
include 'header.php';
?>

<main>
  <h1>All Projects</h1>

  <div class="panel">
    <h2>Project completion rate</h2>
    <p class="rate">50% <span class="sub">1 of 2 on time and in scope</span></p>
  </div>

  <div class="panel">
    <h2>Projects <button style="float:right">+ New project</button></h2>
    <table>
      <tr><th>Project</th><th>Manager</th><th>Unscheduled</th><th>Behind</th><th>Completed</th><th>Status</th></tr>
      <tr><td>Project 1</td><td>First3 Last3 <span class="role">(Lvl 1 Manager)</span></td><td>1</td><td>0</td><td>1</td><td>WIP</td></tr>
      <tr><td>Project 2</td><td>First4 Last4 <span class="role">(Lvl 1 Manager)</span></td><td>0</td><td>1</td><td>0</td><td>Not started</td></tr>
    </table>
  </div>

  <div class="panel">
    <h2>Active work — all projects</h2>
    <div class="board">
      <div class="col">
        <h3>Not Started (1)</h3>
        <div class="card">Task 1<small>Project 1</small></div>
      </div>
      <div class="col wip">
        <h3>WIP (1)</h3>
        <div class="card">Task 2<small>Project 1</small></div>
      </div>
      <div class="col done">
        <h3>Completed (1)</h3>
        <div class="card">Task 3<small>Project 1</small></div>
      </div>
      <div class="col"><h3>Archive (0)</h3></div>
      <div class="col suspended"><h3>Suspended (0)</h3></div>
    </div>
  </div>
</main>

<?php include 'footer.php'; ?>

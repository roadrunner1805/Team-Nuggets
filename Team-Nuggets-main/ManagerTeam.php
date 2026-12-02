<?php
// Manager team page: show the manager's team members and each person's current task workload.

$requiredRole = 'manager';
include 'auth.php';

$pageTitle = 'My Team';
include 'header.php';
?>

<main>
  <h1>My team</h1>

  <div class="panel">
    <div class="panel-head">
      <h2>People</h2>
      <input type="search" id="teamSearch" placeholder="Search by name" oninput="showTeam()">
    </div>
    <table id="teamTable" class="paged">
      <thead><tr><th>User</th><th>Open tasks</th><th>Overdue</th><th>Completed</th><th>Hours planned</th><th>Hours logged</th></tr></thead>
      <tbody id="team"></tbody>
    </table>
    <p id="teamNone" class="sub" hidden>No one matches.</p>
  </div>
</main>

<script src="scripts/common.js?v=<?= filemtime(__DIR__ . '/scripts/common.js') ?>"></script>
<script src="scripts/pager.js?v=<?= filemtime(__DIR__ . '/scripts/pager.js') ?>"></script>
<script src="api/data.php"></script>
<script src="scripts/server.js?v=<?= filemtime(__DIR__ . '/scripts/server.js') ?>"></script>
<script src="scripts/team.js?v=<?= filemtime(__DIR__ . '/scripts/team.js') ?>"></script>

<?php include 'footer.php'; ?>

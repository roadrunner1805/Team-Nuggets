<?php
// User page: display the signed-in user's tasks on a status board and submit task updates.

$requiredRole = 'user';
include 'auth.php';

$pageTitle = 'My Tasks';
include 'header.php';
?>

<main>
  <h1>My Tasks</h1>

  <div class="panel">
    <h2>My board</h2>

    <div class="board" data-user="<?= htmlspecialchars($_SESSION['fullname'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
      <div class="col" id="Not Started"><h3>Not Started</h3></div>
      <div class="col wip" id="WIP"><h3>WIP</h3></div>
      <div class="col done" id="Completed"><h3>Completed</h3></div>
      <div class="col" id="Archive"><h3>Archive</h3></div>
      <div class="col suspended" id="Suspended"><h3>Suspended</h3></div>
    </div>
  </div>
</main>

<script src="scripts/common.js?v=<?= filemtime(__DIR__ . '/scripts/common.js') ?>"></script>
<script src="api/data.php"></script>
<script src="scripts/server.js?v=<?= filemtime(__DIR__ . '/scripts/server.js') ?>"></script>
<script src="scripts/user.js?v=<?= filemtime(__DIR__ . '/scripts/user.js') ?>"></script>

<?php include 'footer.php'; ?>

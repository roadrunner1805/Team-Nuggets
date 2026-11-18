<?php
$requiredRole = 'user';
include 'auth.php';
include 'ex_database/example_data.php';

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

<script src="ex_database/data.js?v=<?= filemtime(__DIR__ . '/ex_database/data.js') ?>"></script>
<script src="api/data.php"></script>
<script src="scripts/server.js?v=<?= filemtime(__DIR__ . '/scripts/server.js') ?>" data-database="<?= $useExampleData ? '0' : '1' ?>"></script>
<script src="scripts/user.js?v=<?= filemtime(__DIR__ . '/scripts/user.js') ?>"></script>

<?php include 'footer.php'; ?>

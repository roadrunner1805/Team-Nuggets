<?php
$requiredRole = 'director';
include 'auth.php';

$projects = [];
$projectRows = [];
$milestoneRows = [];
$projectLoadError = false;
$projectOnTime = 0;
$projectTotal = 0;
$milestoneOnTime = 0;
$milestoneTotal = 0;
$openTasks = 0;
$overdueTasks = 0;
$earlyWarnings = [];

// ex_database/data.js decides whether this page uses the example data or the real database
include 'ex_database/example_data.php';

if ($useExampleData) {
  $projectRows = exampleProjects();
  $milestoneRows = exampleActiveTasks();
} else {
  include 'connection.inc';

  if ($mysqli) {
    $projectResult = $mysqli->query(
      'SELECT p.project_id, p.project_owner_id, p.project_name, p.due_date, p.completion_date,
              ps.status_name, u.first_name AS owner_first_name,
              u.last_name AS owner_last_name,
              (SELECT COUNT(*) FROM task AS completed_task
               JOIN status AS completed_status ON completed_status.status_id = completed_task.status_id
               WHERE completed_task.project_id = p.project_id
                 AND completed_task.is_archived = FALSE
                 AND completed_status.status_name = "Completed") AS completed_tasks,
              (SELECT COUNT(*) FROM task AS project_task
               WHERE project_task.project_id = p.project_id
                 AND project_task.is_archived = FALSE) AS total_tasks,
              (SELECT COUNT(*) FROM task AS late_task
               JOIN status AS late_status ON late_status.status_id = late_task.status_id
               WHERE late_task.project_id = p.project_id
                 AND late_task.is_archived = FALSE
                 AND late_status.status_name NOT IN ("Completed", "Archive", "Suspended")
                 AND late_task.due_date < CURDATE()) AS behind_tasks
       FROM project AS p
       JOIN status AS ps ON ps.status_id = p.status_id
       JOIN user_account AS u ON u.user_id = p.project_owner_id
       WHERE p.is_archived = FALSE
       ORDER BY p.due_date IS NULL, p.due_date, p.project_name'
    );

    if ($projectResult) {
      $projectRows = $projectResult->fetch_all(MYSQLI_ASSOC);
      $projectResult->free();
    } else {
      $projectLoadError = true;
    }

    $milestoneResult = $mysqli->query(
      'SELECT t.due_date, t.completion_date, s.status_name
       FROM task AS t
       JOIN status AS s ON s.status_id = t.status_id
       WHERE t.is_archived = FALSE'
    );

    if ($milestoneResult) {
      $milestoneRows = $milestoneResult->fetch_all(MYSQLI_ASSOC);
      $milestoneResult->free();
    } else {
      $projectLoadError = true;
    }

    $mysqli->close();
  } else {
    $projectLoadError = true;
  }
}

foreach ($projectRows as $project) {
  $totalTasks = (int)$project['total_tasks'];
  $completedTasks = (int)$project['completed_tasks'];
  $project['completion_rate'] = $totalTasks > 0 ? round($completedTasks / $totalTasks * 100) : 0;
  $projects[] = $project;
  $projectTotal++;
  if ($project['status_name'] === 'Completed'
      && $project['completion_date'] !== null
      && ($project['due_date'] === null || $project['completion_date'] <= $project['due_date'])) {
    $projectOnTime++;
  }
  // Suspended projects are on pause, so they don't raise a warning even if tasks are late
  if ((int)$project['behind_tasks'] > 0 && $project['status_name'] !== 'Suspended') {
    $earlyWarnings[] = $project['project_name'] . ' has ' . $project['behind_tasks'] . ' overdue task(s).';
  }
}

foreach ($milestoneRows as $task) {
  $milestoneTotal++;
  if ($task['status_name'] === 'Completed'
      ? ($task['completion_date'] !== null && ($task['due_date'] === null || $task['completion_date'] <= $task['due_date']))
      : ($task['due_date'] === null || $task['due_date'] >= date('Y-m-d') || in_array($task['status_name'], ['Archive', 'Suspended'], true))) {
    $milestoneOnTime++;
  }
  if (!in_array($task['status_name'], ['Completed', 'Archive', 'Suspended'], true)) {
    $openTasks++;
    if ($task['due_date'] !== null && $task['due_date'] < date('Y-m-d')) {
      $overdueTasks++;
    }
  }
}

$pageTitle = 'All Projects';
include 'header.php';
?>

<main>
  <h1>All Projects</h1>

  <div class="row">
  <div class="panel">
    <h2>Project completion rate</h2>
    <?php if ($projectLoadError): ?>
      <p class="rate" id="projRate">Unable to load project data.</p>
    <?php else: ?>
      <p class="rate" id="projRate"><?= $projectTotal > 0 ? round($projectOnTime / $projectTotal * 100) : 0 ?>% <span class="sub"><?= $projectOnTime ?> of <?= $projectTotal ?> on time and in scope</span></p>
    <?php endif; ?>
  </div>

  <div class="panel">
    <h2>Overview</h2>
    <?php if ($projectLoadError): ?>
      <p class="rate">Unable to load task data.</p>
    <?php else: ?>
      <p class="rate"><?= $milestoneTotal > 0 ? round($milestoneOnTime / $milestoneTotal * 100) : 0 ?>% <span class="sub">of tasks on time or on track</span></p>
      <p class="sub"><?= $projectTotal ?> projects · <?= $openTasks ?> open tasks · <?= $overdueTasks ?> overdue</p>
    <?php endif; ?>
    <h3 class="late">Early warnings</h3>
    <ul class="warnings">
      <?php if (!$earlyWarnings): ?>
        <li>No warnings right now</li>
      <?php endif; ?>
      <?php foreach ($earlyWarnings as $warning): ?>
        <li><?= htmlspecialchars($warning, ENT_QUOTES, 'UTF-8') ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  </div>

  <?php include 'radar.php'; ?>

  <div class="panel">
    <div class="panel-head">
      <h2>Projects</h2>
      <div class="panel-tools">
        <select id="projManager" aria-label="Filter by manager" onchange="searchProjects()"></select>
        <select id="projStatus" aria-label="Filter by status" onchange="searchProjects()"></select>
        <input type="search" id="projSearch" placeholder="Search by project or manager" oninput="searchProjects()">
        <button type="button" id="npToggle" onclick="toggleNewProject()">+ New project</button>
      </div>
    </div>

    <form id="npForm" class="new-project" onsubmit="createProject(event)" hidden>
      <h3>New project</h3>
      <label>Project name <span class="req">*</span></label>
      <input type="text" id="npName" required>
      <p id="npError" class="late" hidden></p>

      <div class="row">
        <div>
          <label>Manager <span class="req">*</span></label>
          <select id="npManager" required>
            <option value="">Select a manager</option>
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

    <table id="projTable" class="paged">
      <tr><th>Project Name</th><th>Manager</th><th>Behind</th><th>Tasks completed</th><th>Deadline</th><th>Status</th><th></th></tr>
      <?php foreach ($projects as $project): ?>
        <tr data-project-id="<?= (int)$project['project_id'] ?>" data-owner-id="<?= (int)$project['project_owner_id'] ?>">
          <td><?= htmlspecialchars($project['project_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($project['owner_first_name'] . ' ' . $project['owner_last_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= (int)$project['behind_tasks'] ?></td>
          <td>
            <div class="bar"><div style="width: <?= (int)$project['completion_rate'] ?>%"></div></div>
            <small class="sub"><?= (int)$project['completed_tasks'] ?> of <?= (int)$project['total_tasks'] ?> (<?= (int)$project['completion_rate'] ?>%)</small>
          </td>
          <td data-due="<?= htmlspecialchars($project['due_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>"><?= $project['due_date'] ? htmlspecialchars(date('M j, Y', strtotime($project['due_date'])), ENT_QUOTES, 'UTF-8') : '—' ?></td>
          <td><?= htmlspecialchars($project['status_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><button type="button" class="gray small" onclick="editProject(this)">Edit</button></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <?php if ($projectLoadError): ?>
      <p class="sub">Unable to load projects.</p>
    <?php endif; ?>
    <p id="projNone" class="sub" <?= $projects || $projectLoadError ? 'hidden' : '' ?>>No projects match.</p>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2 id="boardTitle">Active work — all projects</h2>
    </div>
    <div id="board"></div>
  </div>
</main>

<script src="ex_database/data.js?v=<?= filemtime(__DIR__ . '/ex_database/data.js') ?>"></script>
<script src="api/data.php"></script>
<script src="scripts/server.js?v=<?= filemtime(__DIR__ . '/scripts/server.js') ?>" data-database="<?= $useExampleData ? '0' : '1' ?>"></script>
<script src="scripts/pager.js?v=<?= filemtime(__DIR__ . '/scripts/pager.js') ?>"></script>
<script src="scripts/director.js?v=<?= filemtime(__DIR__ . '/scripts/director.js') ?>"></script>
<script src="scripts/radar.js?v=<?= filemtime(__DIR__ . '/scripts/radar.js') ?>"></script>

<?php include 'footer.php'; ?>

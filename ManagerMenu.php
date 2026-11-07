<?php
$requiredRole = 'manager';
include 'auth.php';

$resolvedIssues = [];
$openIssues = [];
$issueRows = [];
$resolutionLoadError = false;
$averageResolutionDays = 0;
$delayTasks = [];
$delayLoadError = false;
$taskRateOnTime = 0;
$taskRateTotal = 0;
$taskRateLoadError = false;

// ex_database/data.js decides whether this page uses the example data or the real database
include 'ex_database/example_data.php';

if ($useExampleData) {
  $issueRows = exampleIssues();
  $delayTasks = exampleDelays();

  // Same rule as the query below: finished or paused tasks, tasks with no deadline, and tasks not past it
  foreach (exampleActiveTasks() as $task) {
    $taskRateTotal++;
    if (in_array($task['status_name'], ['Completed', 'Archive', 'Suspended'], true)
        || $task['due_date'] === null
        || $task['due_date'] >= date('Y-m-d')) {
      $taskRateOnTime++;
    }
  }
} else {
  include 'connection.inc';

  if ($mysqli) {
    $issueResult = $mysqli->query(
      'SELECT i.issue_name, i.issue_type, i.start_time, i.completion_time,
              i.issue_status, t.task_name
       FROM issue AS i
       LEFT JOIN task AS t ON t.task_id = i.task_id
       ORDER BY i.start_time DESC'
    );

    if ($issueResult) {
      $issueRows = $issueResult->fetch_all(MYSQLI_ASSOC);
      $issueResult->free();
    } else {
      $resolutionLoadError = true;
    }

    $delayResult = $mysqli->query(
      'SELECT t.task_name, t.due_date, s.status_name,
              GROUP_CONCAT(DISTINCT CONCAT(u.first_name, " ", u.last_name)
                           ORDER BY u.last_name, u.first_name SEPARATOR ", ") AS assignees,
              GROUP_CONCAT(DISTINCT i.issue_name ORDER BY i.issue_name SEPARATOR ", ") AS open_issues
       FROM task AS t
       JOIN status AS s ON s.status_id = t.status_id
       LEFT JOIN task_assignment AS ta ON ta.task_id = t.task_id
       LEFT JOIN user_account AS u ON u.user_id = ta.assigned_to
       LEFT JOIN issue AS i ON i.task_id = t.task_id AND i.issue_status <> "Resolved"
       WHERE t.is_archived = FALSE
         AND s.status_name NOT IN ("Completed", "Archive", "Suspended")
         AND (t.due_date <= DATE_ADD(CURDATE(), INTERVAL 3 DAY) OR i.issue_id IS NOT NULL)
       GROUP BY t.task_id, t.task_name, t.due_date, s.status_name
       ORDER BY t.due_date IS NULL, t.due_date'
    );

    if ($delayResult) {
      $delayTasks = $delayResult->fetch_all(MYSQLI_ASSOC);
      $delayResult->free();
    } else {
      $delayLoadError = true;
    }

    $taskRateResult = $mysqli->query(
      'SELECT COUNT(*) AS total_tasks,
              COALESCE(SUM(
                CASE
                  WHEN s.status_name IN ("Completed", "Archive", "Suspended")
                    OR t.due_date IS NULL
                    OR t.due_date >= CURDATE()
                  THEN 1 ELSE 0
                END
              ), 0) AS on_time_tasks
       FROM task AS t
       JOIN status AS s ON s.status_id = t.status_id
       WHERE t.is_archived = FALSE'
    );

    if ($taskRateResult && ($taskRate = $taskRateResult->fetch_assoc())) {
      $taskRateTotal = (int)$taskRate['total_tasks'];
      $taskRateOnTime = (int)$taskRate['on_time_tasks'];
      $taskRateResult->free();
    } else {
      $taskRateLoadError = true;
    }

    $mysqli->close();
  } else {
    $resolutionLoadError = true;
  }
}

$totalResolutionSeconds = 0;
foreach ($issueRows as $issue) {
  if ($issue['issue_status'] === 'Resolved') {
    $issue['resolution_seconds'] = max(0, strtotime($issue['completion_time']) - strtotime($issue['start_time']));
    $totalResolutionSeconds += $issue['resolution_seconds'];
    $resolvedIssues[] = $issue;
  } else {
    $openIssues[] = $issue;
  }
}
if ($resolvedIssues) {
  $averageResolutionDays = $totalResolutionSeconds / count($resolvedIssues) / 86400;
}

$pageTitle = 'Team Overview';
include 'header.php';
?>

<main>
  <h1>Team Overview</h1>

  <div class="panel">
    <h2>Tasks on time <button type="button" id="ntToggle" style="float:right" onclick="toggleNewTask()">+ New task</button></h2>
    <?php if ($taskRateLoadError): ?>
      <p class="rate" id="rate">Unable to load task data.</p>
    <?php else: ?>
      <p class="rate" id="rate"><?= $taskRateTotal > 0 ? round($taskRateOnTime / $taskRateTotal * 100) : 0 ?>% <span class="sub"><?= $taskRateOnTime ?> of <?= $taskRateTotal ?> tasks on time or on track</span></p>
    <?php endif; ?>

    <form id="ntForm" class="new-project" onsubmit="createTask(event)" hidden>
      <h3>New task</h3>
      <label>Task name <span class="req">*</span></label>
      <input type="text" id="ntName" required>

      <label>Description <span class="req">*</span></label>
      <textarea id="ntDesc" required></textarea>

      <div class="row">
        <div>
          <label>Project</label>
          <select id="ntProject"></select>
        </div>
        <div>
          <label>Assign to <span class="req">*</span></label>
          <select id="ntUser" required>
            <option value="">Select a user</option>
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
    <h2>Approval queue</h2>
    <table id="approvalTable" class="paged">
      <thead><tr><th>Task</th><th>Requested by</th><th>Current status</th><th>Requested status</th></tr></thead>
      <tbody id="approvals"></tbody>
    </table>
  </div>

  <div class="panel">
    <h2>Delays and bottlenecks</h2>
    <table id="delayTable" class="paged">
      <thead><tr><th>Task</th><th>Assigned to</th><th>Deadline</th><th>Status</th><th>Issue</th></tr></thead>
      <tbody id="delays">
        <?php if ($delayLoadError): ?>
          <tr><td colspan="5">Unable to load delays and bottlenecks.</td></tr>
        <?php elseif (!$delayTasks): ?>
          <tr><td colspan="5" class="sub">No delays right now.</td></tr>
        <?php else: ?>
          <?php foreach ($delayTasks as $task): ?>
            <?php
              $daysUntilDue = $task['due_date'] === null
                ? null
                : (int)floor((strtotime($task['due_date']) - strtotime(date('Y-m-d'))) / 86400);
              $reasons = [];
              $reasonClass = 'soon';
              if ($daysUntilDue !== null && $daysUntilDue < 0) {
                $reasons[] = abs($daysUntilDue) . ' day(s) overdue';
                $reasonClass = 'late';
              } elseif ($daysUntilDue === 0) {
                $reasons[] = 'Due today';
              } elseif ($daysUntilDue !== null) {
                $reasons[] = 'Due in ' . $daysUntilDue . ' day(s)';
              }
              if ($task['open_issues'] !== null) {
                $reasons[] = 'Open issue: ' . $task['open_issues'];
              }
            ?>
            <tr>
              <td><?= htmlspecialchars($task['task_name'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($task['assignees'] ?: 'Unassigned', ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= $task['due_date'] ? htmlspecialchars(date('M j, Y', strtotime($task['due_date'])), ENT_QUOTES, 'UTF-8') : '—' ?></td>
              <td><?= htmlspecialchars($task['status_name'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="<?= $reasonClass ?>"><?= htmlspecialchars(implode(', ', $reasons), ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="panel">
    <h2>Time to resolution</h2>
    <?php if ($resolutionLoadError): ?>
      <p role="alert">Unable to load issue resolution data.</p>
    <?php elseif (!$resolvedIssues): ?>
      <p class="rate">No data <span class="sub">no resolved issues yet</span></p>
    <?php else: ?>
      <p class="rate"><?= number_format($averageResolutionDays, 1) ?> days <span class="sub">average across <?= count($resolvedIssues) ?> resolved issue<?= count($resolvedIssues) === 1 ? '' : 's' ?></span></p>
    <?php endif; ?>
    <table id="resolutionTable" class="paged">
      <tr><th>Issue</th><th>Type</th><th>Task</th><th>Logged</th><th>Resolved</th><th>Time</th></tr>
      <?php if ($resolutionLoadError): ?>
        <tr><td colspan="6">Unable to load issues.</td></tr>
      <?php elseif (!$resolvedIssues && !$openIssues): ?>
        <tr><td colspan="6">No issues found.</td></tr>
      <?php else: ?>
        <?php foreach (array_merge($resolvedIssues, $openIssues) as $issue): ?>
          <tr>
            <td><?= htmlspecialchars($issue['issue_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($issue['issue_type'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($issue['task_name'] ?? 'No task', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($issue['start_time'])), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= $issue['completion_time'] ? htmlspecialchars(date('M j, Y', strtotime($issue['completion_time'])), ENT_QUOTES, 'UTF-8') : '—' ?></td>
            <td class="<?= $issue['issue_status'] === 'Resolved' ? '' : 'soon' ?>">
              <?= $issue['issue_status'] === 'Resolved' ? number_format($issue['resolution_seconds'] / 86400, 1) . ' days' : htmlspecialchars($issue['issue_status'], ENT_QUOTES, 'UTF-8') ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </table>
  </div>

  <div class="panel">
    <h2>Weekly status <span class="sub" id="weekRange"></span></h2>
    <table id="weeklyTable" class="paged">
      <thead><tr><th>User</th><th>Completed this week</th><th>Due this week</th><th>Overdue</th></tr></thead>
      <tbody id="weekly"></tbody>
      <tfoot id="weeklyTotal"></tfoot>
    </table>
  </div>

  <div class="panel">
    <h2>My team</h2>
    <table id="teamTable" class="paged">
      <thead><tr><th>User</th><th>Open tasks</th></tr></thead>
      <tbody id="team"></tbody>
    </table>
  </div>

  <div class="panel">
    <h2>Projects</h2>
    <table id="projectTable" class="paged">
      <thead><tr><th>Project Name</th><th>Manager</th><th>Tasks completed</th><th>Deadline</th><th>Status</th><th></th></tr></thead>
      <tbody id="projects"></tbody>
    </table>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2 id="boardTitle">Project board — all projects</h2>
    </div>
    <p class="sub">Drag a card to another column to change its status.</p>
    <div id="board"></div>
  </div>
</main>

<script src="scripts/pager.js?v=<?= filemtime(__DIR__ . '/scripts/pager.js') ?>"></script>
<script src="ex_database/data.js?v=<?= filemtime(__DIR__ . '/ex_database/data.js') ?>"></script>
<script src="scripts/manager.js?v=<?= filemtime(__DIR__ . '/scripts/manager.js') ?>"></script>

<?php include 'footer.php'; ?>

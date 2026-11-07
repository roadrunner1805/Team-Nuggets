<?php
$requiredRole = 'manager';
include 'auth.php';

$resolvedIssues = [];
$openIssues = [];
$resolutionLoadError = false;
$averageResolutionDays = 0;
// ex_database/data.js decides whether this page uses the example data or the real database
include 'ex_database/example_data.php';
$issueRows = [];

if ($useExampleData) {
  $issueRows = exampleIssues();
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

    $mysqli->close();
  } else {
    $resolutionLoadError = true;
  }
}

$totalResolutionSeconds = 0;

foreach ($issueRows as $issue) {
  if ($issue['issue_status'] === 'Resolved') {
    $resolutionSeconds = strtotime($issue['completion_time']) - strtotime($issue['start_time']);
    $issue['resolution_seconds'] = max(0, $resolutionSeconds);
    $totalResolutionSeconds += $issue['resolution_seconds'];
    $resolvedIssues[] = $issue;
  } else {
    $openIssues[] = $issue;
  }
}

if ($resolvedIssues) {
  $averageResolutionDays = $totalResolutionSeconds / count($resolvedIssues) / 86400;
}

$pageTitle = 'Time to Resolution';
include 'header.php';
?>

<main>
  <h1>Time to resolution</h1>
  <p class="sub"><a href="ManagerMenu.php">Back to team overview</a></p>

  <div class="panel">
    <?php if ($resolutionLoadError): ?>
      <p role="alert">Unable to load issue resolution data.</p>
    <?php elseif (!$resolvedIssues): ?>
      <p class="rate">No data <span class="sub">no resolved issues yet</span></p>
    <?php else: ?>
      <p class="rate"><?= number_format($averageResolutionDays, 1) ?> days <span class="sub">average across <?= count($resolvedIssues) ?> resolved issue<?= count($resolvedIssues) === 1 ? '' : 's' ?></span></p>
    <?php endif; ?>

    <table>
      <tr><th>Issue</th><th>Type</th><th>Task</th><th>Logged</th><th>Resolved</th><th>Time</th></tr>
      <?php if ($resolutionLoadError): ?>
        <tr><td colspan="6">Unable to load issues.</td></tr>
      <?php elseif (!$resolvedIssues && !$openIssues): ?>
        <tr><td colspan="6">No issues found.</td></tr>
      <?php else: ?>
        <?php foreach ($resolvedIssues as $issue): ?>
          <tr>
            <td><?= htmlspecialchars($issue['issue_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($issue['issue_type'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($issue['task_name'] ?? 'No task', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($issue['start_time'])), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($issue['completion_time'])), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= number_format($issue['resolution_seconds'] / 86400, 1) ?> days</td>
          </tr>
        <?php endforeach; ?>
        <?php foreach ($openIssues as $issue): ?>
          <tr>
            <td><?= htmlspecialchars($issue['issue_name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($issue['issue_type'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($issue['task_name'] ?? 'No task', ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($issue['start_time'])), ENT_QUOTES, 'UTF-8') ?></td>
            <td>—</td>
            <td class="soon"><?= htmlspecialchars($issue['issue_status'], ENT_QUOTES, 'UTF-8') ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </table>
  </div>
</main>

<?php include 'footer.php'; ?>

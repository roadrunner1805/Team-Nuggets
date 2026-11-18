<?php
$requiredRole = 'admin';
include 'auth.php';

$users = [];
$userRows = [];
$forgotUsers = [];
$archivedTasks = [];
// The four roles are part of the app, so they can always be picked, with or without any data
$roles = [
  ['role_id' => 1, 'role_name' => 'User'],
  ['role_id' => 2, 'role_name' => 'Manager'],
  ['role_id' => 3, 'role_name' => 'Director'],
  ['role_id' => 4, 'role_name' => 'System Admin'],
];
$userRoles = array_column($roles, 'role_name');
$reportsTo = [];
$userLoadError = false;
$archiveLoadError = false;

// ex_database/data.js decides whether this page uses the example data or the real database
include 'ex_database/example_data.php';

if ($useExampleData) {
  $userRows = exampleAccounts();
  $forgotUsers = exampleForgotRequests();
  $archivedTasks = exampleArchivedTasks();
} else {
  include 'connection.inc';

  if ($mysqli) {
    $userResult = $mysqli->query(
      'SELECT u.user_id, u.first_name, u.last_name, u.email, u.account_status, u.role_id, r.role_name,
              CONCAT(m.first_name, \' \', m.last_name) AS manager_name
       FROM user_account AS u
       JOIN role AS r ON r.role_id = u.role_id
       LEFT JOIN user_account AS m ON m.user_id = u.manager_id
       ORDER BY u.created_at DESC, u.user_id DESC'
    );

    if ($userResult) {
      $userRows = $userResult->fetch_all(MYSQLI_ASSOC);
      $userResult->free();
    } else {
      $userLoadError = true;
    }

    $forgotResult = $mysqli->query(
      'SELECT first_name, last_name, email, updated_at
       FROM user_account
       WHERE forgot = TRUE
       ORDER BY last_name, first_name'
    );

    if ($forgotResult) {
      $forgotUsers = $forgotResult->fetch_all(MYSQLI_ASSOC);
      $forgotResult->free();
    }

    $archivedTask = $mysqli->query(
      'SELECT t.task_id, t.task_name, ar.archived_date,
              u.first_name AS archived_by_first_name,
              u.last_name AS archived_by_last_name,
              r.role_name AS archived_by_role
       FROM archive_record AS ar
       inner JOIN task AS t ON t.task_id = ar.task_id
       inner JOIN user_account AS u ON u.user_id = ar.archived_by
       inner JOIN role AS r ON r.role_id = u.role_id
       WHERE ar.restored_date IS NULL AND t.is_archived = TRUE
       ORDER BY ar.archived_date DESC'
    );

    if ($archivedTask) {
      $archivedTasks = $archivedTask->fetch_all(MYSQLI_ASSOC);
      $archivedTask->free();
    } else {
      $archiveLoadError = true;
    }

    $mysqli->close();
  } else {
    $userLoadError = true;
  }
}

foreach ($userRows as $user) {
  $users[] = $user;
  // Active managers and directors can have people report to them (the built-in Admin is always listed too)
  if (in_array((int)$user['role_id'], [2, 3], true) && $user['account_status'] === 'Active') {
    $reportsTo[] = $user;
  }
}

$pageTitle = 'Users and Roles';
include 'header.php';
?>

<main>
  <h1>Users and Roles</h1>

  <div class="panel">
    <div class="panel-head">
      <h2>All accounts</h2>
      <div class="panel-tools">
        <select id="acctRole" aria-label="Filter by role" onchange="searchTable('acct')">
          <option value="">All roles</option>
          <?php foreach ($userRoles as $roleName): ?>
            <option value="<?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?></option>
          <?php endforeach; ?>
        </select>
        <input type="search" id="acctSearch" placeholder="Search by name, role or email" oninput="searchTable('acct')">
        <button type="button" id="nuToggle" onclick="toggleNewUser()">Create account</button>
      </div>
    </div>

    <form id="nuForm" class="new-project" onsubmit="createAccount(event)" onreset="setTimeout(resetLoginPreview)" hidden>
      <h3>Create account</h3>
      <p class="sub">The email and temporary password are made automatically and shown below before you create the account. The email is the first letter of the first name and the first 4 letters of the last name, plus a number if that email is taken.</p>

      <div class="row">
        <div>
          <label>First name <span class="req">*</span></label>
          <input type="text" id="nuFirst" name="first_name" maxlength="60" required oninput="showLoginPreview()">
        </div>
        <div>
          <label>Last name <span class="req">*</span></label>
          <input type="text" id="nuLast" name="last_name" maxlength="60" required oninput="showLoginPreview()">
        </div>
      </div>

      <div class="row">
        <div>
          <label>Role <span class="req">*</span></label>
          <select id="nuRole" name="role_id" required>
            <option value="">Select a role</option>
            <?php foreach ($roles as $role): ?>
              <option value="<?= (int)$role['role_id'] ?>"><?= htmlspecialchars($role['role_name'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label>Reports to <span class="req">*</span></label>
          <select id="nuReports" name="manager_id" required>
            <option value="">Select a manager</option>
            <option value="admin">Admin (System Admin)</option>
            <?php foreach ($reportsTo as $manager): ?>
              <option value="<?= (int)$manager['user_id'] ?>"><?= htmlspecialchars($manager['first_name'] . ' ' . $manager['last_name'] . ' (' . $manager['role_name'] . ')', ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="login-preview" aria-live="polite">
        <h3>Login details</h3>
        <label>Email</label>
        <p><code id="nuEmail" class="sub">Type a first and last name</code></p>
        <label>Temporary password</label>
        <span class="temp-password">
          <input type="text" id="nuPassword" readonly aria-label="Temporary password" onclick="this.select()">
          <button type="button" class="gray small" onclick="copyPassword(this)">Copy</button>
          <button type="button" class="gray small" onclick="newPreviewPassword()">New password</button>
        </span>
      </div>

      <p id="nuError" class="late" hidden></p>
      <br>
      <button type="submit">Create account</button>
      <button type="reset" class="gray">Clear</button>
    </form>
    <p id="nuDone" class="done-msg" hidden></p>


    <table id="acctTable" class="paged">
      <tr><th>Name</th><th>Role</th><th>Email</th><th>Status</th><th></th></tr>
      <?php foreach ($users as $user): ?>
        <tr data-role="<?= htmlspecialchars($user['role_name'], ENT_QUOTES, 'UTF-8') ?>"
            data-user-id="<?= (int)$user['user_id'] ?>"
            data-email="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>"
            data-status="<?= htmlspecialchars($user['account_status'], ENT_QUOTES, 'UTF-8') ?>"
            data-manager="<?= htmlspecialchars($user['manager_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
          <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($user['role_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($user['account_status'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><button type="button" class="gray" onclick="openManageUser(this)">Manage user</button></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <?php if ($userLoadError): ?>
      <p class="sub">Unable to load accounts.</p>
    <?php endif; ?>
    <p id="acctNone" class="sub" <?= $users || $userLoadError ? 'hidden' : '' ?>>No accounts match.</p>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2>Forgot password resets</h2>
      <input type="search" id="resetSearch" placeholder="Search by name or email" oninput="searchTable('reset')">
    </div>
    <table id="resetTable" class="paged">
      <tr><th>First name</th><th>Last name</th><th>Email</th><th>Requested</th><th></th></tr>
      <?php foreach ($forgotUsers as $user): ?>
        <tr data-email="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>">
          <td><?= htmlspecialchars($user['first_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($user['last_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars(date('M j, Y', strtotime($user['updated_at'])), ENT_QUOTES, 'UTF-8') ?></td>
          <td><div class="reset-actions">
            <span><button type="button" class="gray" onclick="resetPassword(this)">Reset password</button></span>
            <button type="button" class="remove-btn" onclick="removeRequest(this)" aria-label="Remove request" title="Remove request">&times;</button>
          </div></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <p id="resetNone" class="sub" <?= $forgotUsers ? 'hidden' : '' ?>>No requests match.</p>
  </div>

  <div class="panel">
    <h2>Archive and recovery</h2>
    <table id="archiveTable" class="paged">
      <tr><th>Item</th><th>Type</th><th>Archived by</th><th></th></tr>
      <?php foreach ($archivedTasks as $task): ?>
        <tr data-task-id="<?= (int)($task['task_id'] ?? 0) ?>">
          <td><?= htmlspecialchars($task['task_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td>Task</td>
          <td>
            <?= htmlspecialchars($task['archived_by_first_name'] . ' ' . $task['archived_by_last_name'], ENT_QUOTES, 'UTF-8') ?>
            <span class="role">(<?= htmlspecialchars($task['archived_by_role'], ENT_QUOTES, 'UTF-8') ?>)</span>
          </td>
          <td><button type="button" class="gray" onclick="askRestore(this)">Restore</button></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <?php if ($archiveLoadError): ?>
      <p class="sub">Unable to load archived tasks.</p>
    <?php endif; ?>
    <p id="archiveNone" class="sub" <?= $archivedTasks || $archiveLoadError ? 'hidden' : '' ?>>Nothing archived.</p>
    <p id="archiveDone" class="done-msg" hidden></p>
  </div>
</main>

<script src="scripts/pager.js?v=<?= filemtime(__DIR__ . '/scripts/pager.js') ?>"></script>
<script src="scripts/server.js?v=<?= filemtime(__DIR__ . '/scripts/server.js') ?>" data-database="<?= $useExampleData ? '0' : '1' ?>"></script>
<script src="scripts/admin.js?v=<?= filemtime(__DIR__ . '/scripts/admin.js') ?>"></script>

<?php include 'footer.php'; ?>

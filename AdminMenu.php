<?php
$requiredRole = 'admin';
include 'auth.php';

$pageTitle = 'Users and Roles';
include 'header.php';
?>

<main>
  <h1>Users and Roles</h1>

  <div class="panel">
    <div class="panel-head">
      <h2>All accounts</h2>
      <input type="search" id="acctSearch" placeholder="Search by name or role" oninput="searchTable('acct')">
    </div>
    <table id="acctTable">
      <tr><th>Name</th><th>Role</th><th></th></tr>
      <tr><td>Joshua Branch</td><td>User</td><td><button class="gray" onclick="resetPassword(this)">Reset password</button></td></tr>
      <tr><td>Kyle Hardee</td><td>Lvl 1 Manager</td><td><button class="gray" onclick="resetPassword(this)">Reset password</button></td></tr>
      <tr><td>Braeden Goodwin</td><td>Director</td><td><button class="gray" onclick="resetPassword(this)">Reset password</button></td></tr>
    </table>
    <p id="acctNone" class="sub" hidden>No accounts match.</p>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2>Forgot password resets</h2>
      <input type="search" id="resetSearch" placeholder="Search by name or email" oninput="searchTable('reset')">
    </div>
    <table id="resetTable">
      <tr><th>First name</th><th>Last name</th><th>Email</th><th>Requested</th><th></th></tr>
      <tr><td>Carol</td><td>Davis</td><td>caroldavis@email.com</td><td>Oct 6, 2026</td><td><button class="gray" onclick="resetPassword(this)">Reset password</button></td></tr>
    </table>
    <p id="resetNone" class="sub" hidden>No requests match.</p>
  </div>

  <div class="panel">
    <h2>Add a new user</h2>
    <form id="nuForm" onsubmit="createAccount(event)">
      <div class="row">
        <div>
          <label>First name <span class="req">*</span></label>
          <input type="text" id="nuFirst" required>
        </div>
        <div>
          <label>Last name <span class="req">*</span></label>
          <input type="text" id="nuLast" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Email <span class="req">*</span></label>
          <input type="email" id="nuEmail" required>
        </div>
        <div>
          <label>Temporary password <span class="req">*</span></label>
          <input type="text" id="nuPassword" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Role <span class="req">*</span></label>
          <select id="nuRole" required>
            <option value="">Select a role</option>
            <option>User</option>
            <option>Level 1 Manager</option>
            <option>Director</option>
          </select>
        </div>
        <div>
          <label>Reports to <span class="req">*</span></label>
          <select id="nuReports" required>
            <option value="">Select a manager</option>
            <option>Kyle Hardee (Lvl 1 Manager)</option>
            <option>Braeden Goodwin (Director)</option>
          </select>
        </div>
      </div>

      <br><br>
      <button type="submit">Create account</button>
    </form>
    <p id="nuDone" class="done-msg" hidden></p>
  </div>

  <div class="panel">
    <h2>Archive and recovery</h2>
    <table id="archiveTable">
      <tr><th>Item</th><th>Type</th><th>Archived by</th><th></th></tr>
      <tr><td>Task 4</td><td>Task</td><td>Kyle Hardee <span class="role">(Lvl 1 Manager)</span></td><td><button class="gray" onclick="restoreItem(this)">Restore</button></td></tr>
    </table>
    <p id="archiveNone" class="sub" hidden>Nothing archived.</p>
    <p id="archiveDone" class="done-msg" hidden></p>
  </div>
</main>

<script src="js/admin.js?v=<?= filemtime(__DIR__ . '/js/admin.js') ?>"></script>

<?php include 'footer.php'; ?>

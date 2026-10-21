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
      <input type="search" id="acctSearch" placeholder="Search by username or email" oninput="filterTable('acct')">
    </div>
    <div class="scroll-table" id="acctWrap">
      <table id="acctTable">
        <thead><tr><th>Username</th><th>Email</th><th></th></tr></thead>
        <tbody>
          <tr><td>jbranch</td><td>joshua.branch@example.test</td><td><button class="gray" onclick="resetPassword(this)">Reset password</button></td></tr>
          <tr><td>khardee</td><td>kyle.hardee@example.test</td><td><button class="gray" onclick="resetPassword(this)">Reset password</button></td></tr>
          <tr><td>bgoodwi</td><td>braeden.goodwin@example.test</td><td><button class="gray" onclick="resetPassword(this)">Reset password</button></td></tr>
        </tbody>
      </table>
    </div>
    <p id="acctNone" class="sub" style="display:none">No accounts match.</p>
  </div>

  <div class="panel">
    <div class="panel-head">
      <h2>Forgot password resets</h2>
      <input type="search" id="resetSearch" placeholder="Search by username or email" oninput="filterTable('reset')">
    </div>
    <div class="scroll-table" id="resetWrap">
      <table id="resetTable">
        <thead><tr><th>Username</th><th>Email</th><th class="col-date">Requested</th><th></th></tr></thead>
        <tbody>
          <tr><td>cdavis</td><td>carol.davis@example.test</td><td>Oct 6, 2026</td><td><button class="gray" onclick="resetPassword(this)">Reset password</button></td></tr>
        </tbody>
      </table>
    </div>
    <p id="resetNone" class="sub" style="display:none">No requests match.</p>
  </div>

  <div class="panel">
    <h2>Create new user</h2>
    <form>
      <div class="row">
        <div>
          <label>First name</label>
          <input type="text" id="nuFirst" oninput="updateLogin()">
        </div>
        <div>
          <label>Last name</label>
          <input type="text" id="nuLast" oninput="updateLogin()">
        </div>
      </div>

      <label>Role</label>
      <select id="nuRole" onchange="updateReportsTo()">
        <option value="user">User</option>
        <option value="manager">Level 1 Manager</option>
        <option value="director">Director</option>
      </select>

      <div id="nuReportsWrap">
        <label>Reports to</label>
        <select id="nuReports" required></select>
      </div>

      <h3>Login details <span class="role">(auto-generated)</span></h3>
      <label>Email</label>
      <input type="email" id="nuEmail" readonly>

      <label>Username</label>
      <input type="text" id="nuUsername" readonly>

      <label>Temporary password</label>
      <input type="text">

      <br><br>
      <button type="button">Create account</button>
    </form>
  </div>

  <div class="panel">
    <h2>Archive and recovery</h2>
    <table>
      <tr><th>Item</th><th>Type</th><th>Archived by</th><th></th></tr>
      <tr><td>Task 4</td><td>Task</td><td>Kyle Hardee <span class="role">(Lvl 1 Manager)</span></td><td><button class="gray">Restore</button></td></tr>
    </table>
  </div>
</main>

<script src="js/admin.js?v=<?= filemtime(__DIR__ . '/js/admin.js') ?>"></script>

<?php include 'footer.php'; ?>

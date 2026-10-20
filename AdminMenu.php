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

<script>
  // Ask in the row itself, then swap the button for a temporary password
  var RESET_BUTTON = '<button class="gray" onclick="resetPassword(this)">Reset password</button>';

  function resetPassword(btn) {
    btn.parentNode.innerHTML =
      '<span class="confirm-reset">Reset?</span> ' +
      '<button class="small" onclick="confirmReset(this)">Yes</button> ' +
      '<button class="gray small" onclick="cancelReset(this)">No</button>';
  }

  function cancelReset(btn) {
    btn.parentNode.innerHTML = RESET_BUTTON;
  }

  function confirmReset(btn) {
    var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
    var bytes = crypto.getRandomValues(new Uint8Array(10));
    var temp = '';
    bytes.forEach(function (b) { temp += chars[b % chars.length]; });

    btn.parentNode.innerHTML = '<span class="temp-pw">Temp password<br><code>' + temp + '</code></span>';
  }

  var reportsTo = {
    user: ['Kyle Hardee (Lvl 1 Manager)', 'Jaedon Ruiz (Lvl 1 Manager)'],
    manager: ['Braeden Goodwin (Director)'],
    director: []
  };
  function updateReportsTo() {
    var options = reportsTo[document.getElementById('nuRole').value];
    var select = document.getElementById('nuReports');
    select.innerHTML = '';
    select.add(new Option('Select a manager', ''));
    options.forEach(function (name) { select.add(new Option(name)); });
    document.getElementById('nuReportsWrap').style.display = options.length ? '' : 'none';
  }
  // Email: first.last@example.test
  // Username: 1st letter of first name + first 6 of last name (7 chars max),
  // then a number from character 8 on if that username is already taken
  function makeUsername(first, last) {
    var base = first.charAt(0) + last.slice(0, 6);
    var taken = [];
    document.querySelectorAll('#acctTable tbody tr').forEach(function (row) {
      taken.push(row.cells[0].textContent.trim());
    });
    var name = base, n = 1;
    while (taken.indexOf(name) !== -1) name = base + n++;
    return name;
  }
  function updateLogin() {
    var clean = function (s) { return s.toLowerCase().replace(/[^a-z]/g, ''); };
    var first = clean(document.getElementById('nuFirst').value);
    var last = clean(document.getElementById('nuLast').value);
    var ready = first && last;
    document.getElementById('nuEmail').value = ready ? first + '.' + last + '@example.test' : '';
    document.getElementById('nuUsername').value = ready ? makeUsername(first, last) : '';
  }
  // Matches the search text against each row's username and email columns.
  // id is the prefix shared by the table's elements: acct or reset
  function filterTable(id) {
    var q = document.getElementById(id + 'Search').value.trim().toLowerCase();
    var shown = 0;
    document.querySelectorAll('#' + id + 'Table tbody tr').forEach(function (row) {
      var text = (row.cells[0].textContent + ' ' + row.cells[1].textContent).toLowerCase();
      var match = text.indexOf(q) !== -1;
      row.style.display = match ? '' : 'none';
      if (match) shown++;
    });
    document.getElementById(id + 'None').style.display = shown ? 'none' : '';
  }

  // Cap a list at 5 rows; anything past that scrolls
  function sizeTable(id) {
    var table = document.getElementById(id + 'Table');
    var row = table.querySelector('tbody tr');
    if (!row) return;
    document.getElementById(id + 'Wrap').style.maxHeight =
      (table.tHead.offsetHeight + row.offsetHeight * 5) + 'px';
  }

  updateReportsTo();
  sizeTable('acct');
  sizeTable('reset');
</script>

<?php include 'footer.php'; ?>

<?php
$requiredRole = 'admin';
include 'auth.php';

$pageTitle = 'Users and Roles';
include 'header.php';
?>

<main>
  <h1>Users and Roles</h1>

  <div class="panel">
    <h2>All accounts</h2>
    <table>
      <tr><th>Name</th><th>Role</th><th></th></tr>
      <tr><td>Joshua Branch</td><td>User</td><td><button class="gray">Reset password</button></td></tr>
      <tr><td>Kyle Hardee</td><td>Lvl 1 Manager</td><td><button class="gray">Reset password</button></td></tr>
      <tr><td>Braeden Goodwin</td><td>Director</td><td><button class="gray">Reset password</button></td></tr>
    </table>
  </div>

  <div class="panel">
    <h2>Forgot password resets</h2>
    <table>
      <tr><th>First name</th><th>Last name</th><th>Email</th><th>Requested</th><th></th></tr>
      <tr><td>Carol</td><td>Davis</td><td>caroldavis@email.com</td><td>Oct 6, 2026</td><td><button class="gray">Reset password</button></td></tr>
    </table>
  </div>

  <div class="panel">
    <h2>Add a new user</h2>
    <form>
      <label>Full name</label>
      <input type="text">

      <label>Email</label>
      <input type="email">

      <label>Role</label>
      <select id="nuRole" onchange="updateReportsTo()">
        <option value="user">User</option>
        <option value="manager">Level 1 Manager</option>
        <option value="director">Director</option>
      </select>

      <div id="nuReportsWrap">
        <label>Reports to</label>
        <select id="nuReports"></select>
      </div>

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
  var reportsTo = {
    user: ['Kyle Hardee (Lvl 1 Manager)', 'Jaedon Ruiz (Lvl 1 Manager)'],
    manager: ['Braeden Goodwin (Director)'],
    director: []
  };
  function updateReportsTo() {
    var options = reportsTo[document.getElementById('nuRole').value];
    var select = document.getElementById('nuReports');
    select.innerHTML = '';
    options.forEach(function (name) { select.add(new Option(name)); });
    document.getElementById('nuReportsWrap').style.display = options.length ? '' : 'none';
  }
  updateReportsTo();
</script>

<?php include 'footer.php'; ?>

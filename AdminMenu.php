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
      <select>
        <option>User</option>
        <option>Level 1 Manager</option>
        <option>Director</option>
      </select>

      <label>Reports to</label>
      <select>
        <option>Kyle Hardee (Lvl 1 Manager)</option>
        <option>Braeden Goodwin (Director)</option>
      </select>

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

<?php include 'footer.php'; ?>

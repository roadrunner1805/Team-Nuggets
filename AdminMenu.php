<?php
$requiredRole = 'admin';
include 'auth.php';

$pageTitle = 'Users and Roles';
include 'header.php';
?>

<main>
  <h1>Users &amp; Roles</h1>

  <div class="panel">
    <h2>All accounts</h2>
    <table>
      <tr><th>Name</th><th>Role</th><th></th></tr>
      <tr><td>First1 Last1</td><td>User</td><td><button class="gray">Reset password</button></td></tr>
      <tr><td>First3 Last3</td><td>Lvl 1 Manager</td><td><button class="gray">Reset password</button></td></tr>
      <tr><td>First5 Last5</td><td>Director</td><td><button class="gray">Reset password</button></td></tr>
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
        <option>First3 Last3 (Lvl 1 Manager)</option>
        <option>First5 Last5 (Director)</option>
      </select>

      <label>Temporary password</label>
      <input type="text">

      <br><br>
      <button type="button">Create account</button>
    </form>
  </div>

  <div class="panel">
    <h2>Archive &amp; recovery</h2>
    <table>
      <tr><th>Item</th><th>Type</th><th>Archived by</th><th></th></tr>
      <tr><td>Task 4</td><td>Task</td><td>First3 Last3 <span class="role">(Lvl 1 Manager)</span></td><td><button class="gray">Restore</button></td></tr>
    </table>
  </div>
</main>

<?php include 'footer.php'; ?>

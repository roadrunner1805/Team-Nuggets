<?php
$pageTitle = 'Login';
$showNav = false;

// Quick Test logins only show while the example data is on (ex_database/data.js)
include 'ex_database/example_data.php';

include 'header.php';
?>

<div class="panel login">
  <h1>Sign In</h1>

  <?php if (($_GET['error'] ?? '') === 'incorrect'): ?>
  <p style="color:#c00">Incorrect email or password.</p>
  <?php elseif (($_GET['error'] ?? '') === 'no_database'): ?>
  <p style="color:#c00">The database isn't connected. Add nuggets_data/connection.inc on the server, or turn on the example data.</p>
  <?php endif; ?>

  <form action="handler.php" method="post">
    <label>Email</label>
    <input type="email" name="un" value="">

    <label>Password</label>
    <input type="password" name="pw" value="">

    <button type="submit">Log in</button>
  </form>
  <a href="forgot.php"><button type="button" class="gray">Forgot password?</button></a>
</div>

<?php if ($useExampleData): ?>
<!-- TEMP: quick test logins. -->
<div class="panel login">
  <h2>Quick Test logins <br> (REMOVE BEFORE DEPLOYMENT)</h2>
  <?php
  $testUsers = [
    'System Admin' => 4,
    'Director'     => 3,
    'Manager'      => 2,
    'User'         => 1,
  ];
  foreach ($testUsers as $role => $roleId): ?>
  <form action="quick_login.php" method="post">
    <input type="hidden" name="role_id" value="<?= $roleId ?>">
    <button type="submit" class="gray"><?= $role ?></button>
  </form>
  <?php endforeach; ?>
</div>
<!-- TEMP: quick test logins. -->
<?php endif; ?>


<?php include 'footer.php'; ?>

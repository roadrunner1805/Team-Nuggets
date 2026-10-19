<?php
$pageTitle = 'Login';
$showNav = false;
include 'header.php';
?>

<div class="panel login">
  <h1>Sign in</h1>
  <p class="sub">Project Management</p>

  <?php if (($_GET['error'] ?? '') === 'incorrect'): ?>
  <p style="color:#c00">Incorrect username or password.</p>
  <?php endif; ?>

  <form action="handler.php" method="post">
    <label>Email</label>
    <input type="email" name="un" value="">

    <label>Password</label>
    <input type="password" name="pw" value="">

    <button type="submit">Log in</button>
  </form>
  <a href="forgot.php"><button type="button" class="gray">Forgot password?</button></a>
  <p><a href="create_user.php">Create an account</a></p>
</div>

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


<?php include 'footer.php'; ?>

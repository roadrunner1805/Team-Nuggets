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
    <input type="email" name="un" placeholder="email" value="johndoe@email.com">

    <label>Password</label>
    <input type="password" name="pw" value="hashed_pw_1">

    <button type="submit">Log in</button>
  </form>
</div>

<!-- TEMP: quick test logins. -->
<div class="panel login">
  <h2>Quick Test logins</h2>
  <?php
  $testUsers = [
    'Admin'    => ['johndoe@email.com',   'hashed_pw_1'],
    'Manager'  => ['janesmith@email.com', 'hashed_pw_2'],
    'Director' => ['alicebrown@email.com','hashed_pw_3'],
    'User'     => ['caroldavis@email.com','hashed_pw_5'],
  ];
  foreach ($testUsers as $role => [$email, $pw]): ?>
  <form action="handler.php" method="post">
    <input type="hidden" name="un" value="<?= $email ?>">
    <input type="hidden" name="pw" value="<?= $pw ?>">
    <button type="submit" class="gray"><?= $role ?></button>
  </form>
  <?php endforeach; ?>
</div>
<!-- TEMP: quick test logins. -->


<?php include 'footer.php'; ?>

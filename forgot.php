<?php
$pageTitle = 'Forgot password';
$showNav = false;
include 'header.php';

$sent = $_SERVER['REQUEST_METHOD'] === 'POST';
?>

<div class="panel login">
  <h1>Forgot password</h1>
  <p class="sub">An administrator will reset your password.</p>

  <?php if ($sent): ?>
  <p>Thanks, <?= htmlspecialchars($_POST['fname'] ?? '') ?>. Your reset request was sent to an administrator.</p>
  <a href="index.php">Back to sign in</a>
  <?php else: ?>
  <form action="forgot.php" method="post">
    <div class="row">
      <div>
        <label>First name</label>
        <input type="text" name="fname" required>
      </div>
      <div>
        <label>Last name</label>
        <input type="text" name="lname" required>
      </div>
    </div>

    <label>Email</label>
    <input type="email" name="email" required>

    <button type="submit">Request reset</button>
  </form>
  <p class="sub"><a href="index.php">Back to sign in</a></p>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

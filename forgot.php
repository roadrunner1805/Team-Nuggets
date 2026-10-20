<?php
$pageTitle = 'Forgot password';
$showNav = false;
include 'header.php';

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($username === '') {
        $errors[] = 'Enter your username.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
}
$sent = $_SERVER['REQUEST_METHOD'] === 'POST' && !$errors;
?>

<div class="panel login">
  <h1>Forgot password</h1>
  <p class="sub">An administrator will reset your password.</p>

  <?php if ($sent): ?>
  <p>Thanks, <?= htmlspecialchars($username) ?>. Your reset request was sent to an administrator.</p>
  <a href="index.php">Back to sign in</a>
  <?php else: ?>
  <?php foreach ($errors as $error): ?>
  <p style="color:#c00"><?= htmlspecialchars($error) ?></p>
  <?php endforeach; ?>
  <form action="forgot.php" method="post">
    <label>Username <span class="req">*</span></label>
    <input type="text" name="username" maxlength="50" autocomplete="username" required value="<?= htmlspecialchars($username) ?>">

    <label>Email <span class="req">*</span></label>
    <input type="email" name="email" maxlength="254" autocomplete="email" required value="<?= htmlspecialchars($email) ?>">

    <button type="submit">Request reset</button>
  </form>
  <p class="sub"><a href="index.php">Back to sign in</a></p>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

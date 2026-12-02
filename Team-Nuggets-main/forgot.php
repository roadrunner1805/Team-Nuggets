<?php
$pageTitle = 'Forgot password';
$showNav = false;

$sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $firstName = trim($_POST['fname'] ?? '');
  $lastName = trim($_POST['lname'] ?? '');
  $email = trim($_POST['email'] ?? '');

  // ex_database/data.js decides whether to check the example data or the real database
  include 'ex_database/example_data.php';

  if ($useExampleData) {
    $user = exampleUserByEmail($email);
    $sent = $user !== null && $user['first_name'] === $firstName && $user['last_name'] === $lastName;
  } else {
    include 'connection.inc';
  }

  if (!$useExampleData && $mysqli) {
    $stmt = $mysqli->prepare(
      'SELECT user_id FROM user_account
       WHERE first_name = ? AND last_name = ? AND email = ?
       LIMIT 1'
    );

    if ($stmt) {
      $stmt->bind_param('sss', $firstName, $lastName, $email);
      $stmt->execute();
      $stmt->store_result();

      $sent = $stmt->num_rows === 1;
      $stmt->close();
    }

    // Flag the account so the request shows under Admin > Forgot password resets
    if ($sent) {
      $flag = $mysqli->prepare('UPDATE user_account SET forgot = TRUE WHERE email = ?');
      if ($flag) {
        $flag->bind_param('s', $email);
        $flag->execute();
        $flag->close();
      }
    }

    $mysqli->close();
  }

  if (!$sent) {
    $error = 'no account found';
  }
}

include 'header.php';
?>

<div class="panel login">
  <h1>Forgot password</h1>
  <p class="sub">An administrator will reset your password.</p>

  <?php if ($sent): ?>
  <p>Thanks, <?= htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8') ?>. Your reset request was sent to an administrator.</p>
  <a href="index.php">Back to sign in</a>
  <?php else: ?>
  <?php if ($error !== ''): ?>
  <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>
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

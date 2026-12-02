<?php
// Login page: renders the normal sign-in form and development Quick Test role buttons.

$pageTitle = 'Login';
$showNav = false;

include 'header.php';
?>

<div class="panel login">
  <h1>Sign In</h1>

  <?php if (($_GET['error'] ?? '') === 'incorrect'): ?>
  <p style="color:#c00">Incorrect email or password.</p>
  <?php elseif (($_GET['error'] ?? '') === 'no_database'): ?>
  <p style="color:#c00">The database isn't connected. Add the server connection file and try again.</p>
  <?php endif; ?>

  <form action="handler.php" method="post">
    <label>Email</label>
    <input type="email" name="un" value="">

    <label>Password</label>
    <input type="password" name="pw" id="pw" value="">

    <label class="show-password">
      <input type="checkbox" onclick="togglePassword()"> Show password
    </label>

    <button type="submit">Log in</button>
  </form>
  <a href="forgot.php"><button type="button" class="gray">Forgot password?</button></a>
</div>

<script>
// Show or hide the password when the checkbox is clicked
function togglePassword() {
  var password = document.getElementById("pw");

  if (password.type === "password") {
    password.type = "text";
  } else {
    password.type = "password";
  }
}
</script>

<?php include 'footer.php'; ?>

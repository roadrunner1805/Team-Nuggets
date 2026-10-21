<?php
session_start();

$pageTitle = 'Create User';
$showNav = false;
$roles = [
    1 => 'User',
    2 => 'Manager',
    3 => 'Director',
    4 => 'System Admin',
];
$errors = [];
$success = '';

if (empty($_SESSION['create_user_token'])) {
    $_SESSION['create_user_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $roleId = filter_var($_POST['role_id'] ?? null, FILTER_VALIDATE_INT);
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['create_user_token'], $token)) {
        $errors[] = 'Your form session expired. Reload the page and try again.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errors[] = 'Enter a valid email address (254 characters or fewer).';
    }
    if ($username === '' || strlen($username) > 50) {
        $errors[] = 'Enter a username (50 characters or fewer).';
    }
    if ($password === '') {
        $errors[] = 'Enter a password.';
    }
    if (!isset($roles[$roleId])) {
        $errors[] = 'Select a valid role.';
    }

    if (!$errors) {
        include 'connection.inc';

        if (!$mysqli) {
            $errors[] = 'Could not connect to the user database.';
        } else {
            mysqli_set_charset($mysqli, 'utf8mb4');
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $createdAt = date('Y-m-d H:i:s');
            $updatedAt = $createdAt;

            $stmt = $mysqli->prepare(
                'INSERT INTO user_account
                    (role_id, country_code, timezone, first_name, last_name, email, username,
                     password_hash, account_status, created_at, updated_at)
                 VALUES (?, \'US\', \'America/Denver\', \'\', \'\', ?, ?, ?, \'Active\', ?, ?)'
            );

            if (!$stmt) {
                $errors[] = 'Could not prepare the user record.';
            } else {
                $stmt->bind_param('isssss', $roleId, $email, $username, $passwordHash, $createdAt, $updatedAt);

                if ($stmt->execute()) {
                    $success = 'User created successfully.';
                    $_SESSION['create_user_token'] = bin2hex(random_bytes(32));
                } elseif ($stmt->errno === 1062) {
                    $errors[] = 'That email address or username is already in use.';
                } else {
                    $errors[] = 'The user could not be created. Check the database setup and try again.';
                }

                $stmt->close();
            }

            $mysqli->close();
        }
    }
}

include 'header.php';
?>

<main>
  <section class="panel login">
    <h1>Create user</h1>
    <p class="sub">Add an account to the project management system.</p>

    <?php if ($success !== ''): ?>
      <p role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
      <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endforeach; ?>

    <form method="post" action="create_user.php">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['create_user_token'], ENT_QUOTES, 'UTF-8') ?>">

      <label for="email">Email</label>
      <input id="email" type="email" name="email" maxlength="254" autocomplete="email" required value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

      <label for="username">Username</label>
      <input id="username" type="text" name="username" maxlength="50" autocomplete="username" required value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

      <label for="password">Password</label>
      <input id="password" type="password" name="password" autocomplete="new-password" required>

      <label for="role_id">Role</label>
      <select id="role_id" name="role_id" required>
        <?php foreach ($roles as $id => $label): ?>
          <option value="<?= $id ?>" <?= (string)($_POST['role_id'] ?? '1') === (string)$id ? 'selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
        <?php endforeach; ?>
      </select>

      <button type="submit">Create user</button>
    </form>
  </section>
</main>

<?php include 'footer.php'; ?>
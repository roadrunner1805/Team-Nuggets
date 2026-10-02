<?php
$pageTitle = $pageTitle ?? 'PM Board';
$showNav = $showNav ?? true;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if ($showNav): ?>
<header>
  <b>PM Board</b>
  <span><?= htmlspecialchars($_SESSION['fullname'] ?? '') ?>
    <span class="role">(<?= htmlspecialchars($_SESSION['role'] ?? '') ?>)</span> &nbsp; <a href="logout.php">Log out</a></span>
</header>
<?php endif; ?>

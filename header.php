<?php
// Shared page header: renders document metadata, theme support, navigation, and the signed-in role.

$pageTitle = $pageTitle ?? 'PM Board';
$showNav = $showNav ?? true;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
  <script src="scripts/theme.js?v=<?= filemtime(__DIR__ . '/scripts/theme.js') ?>"></script>
</head>
<body>

<?php if ($showNav): ?>
<header>
  <b>PM Board</b>
  <?php if (!empty($_SESSION['manager'])): ?>
    <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
    <nav class="page-nav">
      <a href="ManagerMenu.php"<?= $currentPage === 'ManagerMenu.php' ? ' aria-current="page"' : '' ?>>Team overview</a>
      <a href="ManagerTeam.php"<?= $currentPage === 'ManagerTeam.php' ? ' aria-current="page"' : '' ?>>My team</a>
    </nav>
  <?php endif; ?>
  <span><?= htmlspecialchars($_SESSION['fullname'] ?? '') ?>
    <span class="role">(<?= htmlspecialchars($_SESSION['role'] ?? '') ?>)</span> &nbsp;
    <button class="gray small theme-toggle" onclick="toggleDark()">Dark mode</button> &nbsp;
    <a href="logout.php">Log out</a></span>
</header>
<?php endif; ?>

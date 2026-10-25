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
  <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
  <script>
    // Dark mode: remember the choice across pages
    if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark');
    function toggleDark() {
      var on = document.documentElement.classList.toggle('dark');
      localStorage.setItem('theme', on ? 'dark' : 'light');
    }
  </script>
</head>
<body>

<?php if ($showNav): ?>
<header>
  <b>PM Board</b>
  <span><?= htmlspecialchars($_SESSION['fullname'] ?? '') ?>
    <span class="role">(<?= htmlspecialchars($_SESSION['role'] ?? '') ?>)</span> &nbsp;
    <button class="gray small theme-toggle" onclick="toggleDark()">Dark mode</button> &nbsp;
    <a href="logout.php">Log out</a></span>
</header>
<?php endif; ?>

<?php
include 'header.html';
?>
<html>
<head> 
<meta charset="utf-8">
<title>Login Form</title>
<link rel="stylesheet" href="style.css">
<style></style>
</head>

<body>
Please Log in With Your Credential:<br><br>

<?php if (($_GET['error'] ?? '') === 'incorrect'): ?>
Incorrect username or password.<br><br>
<?php endif; ?>

<form action="handler.php" method="post">
User Name: <input type="text" name="un" value="john.doe@email.com"><br>
Password: <input type="password" name="pw" value="PWHash1"><br><br>
<input type="submit" value="Log In">
</form>

<body>
</html>

<?php include 'footer.html'; ?>
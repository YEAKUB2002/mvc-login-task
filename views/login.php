<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login Form</title>
</head>
<body>

	<form action="../controllers/LoginController.php" method="post" novalidate>
		Username: <input type="text" name="username" value="<?php echo isset($_SESSION['usernameVal']) ? $_SESSION['usernameVal'] : ""; ?>">
		<?php
			echo isset($_SESSION['usernameErrMsg']) ? $_SESSION['usernameErrMsg'] : "";
		?>
		<br><br>
		Password: <input type="password" name="password" value="<?php echo isset($_SESSION['passwordVal']) ? $_SESSION['passwordVal'] : ""; ?>">
		<?php
			echo isset($_SESSION['passwordErrMsg']) ? $_SESSION['passwordErrMsg'] : "";
		?>
		<br><br>
		<input type="submit" value="Login">
		<br><br>
		<?php
			echo isset($_SESSION['globalErrMsg']) ? $_SESSION['globalErrMsg'] : "";
		?>
	</form>

</body>
</html>
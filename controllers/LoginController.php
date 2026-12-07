<?php 

require "../models/User.php";

session_start();
$_SESSION['usernameErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$username = htmlspecialchars($_POST['username']);
	$password = htmlspecialchars($_POST['password']);

	$_SESSION['usernameVal'] = $username;
	$_SESSION['passwordVal'] = $password;

	if (empty($username) and empty($password)) {
		$_SESSION['globalErrMsg'] = "Please fill up user name and password";
		header("Location: LoginIndexController.php");
	}
	else if (empty($username)) {
		$_SESSION['usernameErrMsg'] = "Please fill up the user name";
		header("Location: LoginIndexController.php");
	}
	else if (empty($password)) {
		$_SESSION['passwordErrMsg'] = "Please fill up the password";
		header("Location: LoginIndexController.php");
	}
	else {
		$isValidUser = creadentialsMatch($username, $password);
		if ($isValidUser) {
			$_SESSION['username'] = $username;
			unset($_SESSION['usernameVal']);
			unset($_SESSION['passwordVal']);
			header("Location: ../views/dashboard.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Username or password does not match";
			header("Location: LoginIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: LoginIndexController.php");
}
?>
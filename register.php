<?php
	session_start();
	$_SESSION['user'] = $_POST['user'];
	$_SESSION['pass'] = $_POST['pass'];
	$_SESSION['email'] = $_POST['email'];

	$user = $_SESSION['user'];
	$pass = $_SESSION['pass'];
	$email = $_SESSION['email'];

	$file = fopen("user.txt","a");
	fwrite($file, $user . ";" . $pass . ";" . $email ."\n");

	fclose($file);
	header("location:login.php");

?>
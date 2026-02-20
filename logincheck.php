<?php
session_start();
	$_SESSION['user'] = $_POST['user'];
	$_SESSION['pass'] = $_POST['pass'];

	$user = $_SESSION['user'];
	$pass = $_SESSION['pass'];

	$file=fopen("user.txt","r");

	while (!feof($file)) {
		$line = fgets($file);
		$data = explode(";",$line);
		if(($data[0]) == $user && ($data[1]) == $pass) {
			$_SESSION['user'] = $user;
			$_SESSION['pass'] = $pass;
			header("location: member.php");
		}
	}

?>

Password/Username is wrong<br>
<a href="index.php">Go Back</a>
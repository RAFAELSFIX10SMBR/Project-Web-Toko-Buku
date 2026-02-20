<!DOCTYPE html>
<html>
<head>
	<title>Register</title>
	<style>
		#header{width: 100%;background-color: red;height: 95px;line-height: 95px;font-size:35px;}
		body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}
	</style>
</head>
<body>
<div id=header style=font-size: 35px;>
		<div style='margin-left: 20px'>
		<img src='https://thumbs.dreamstime.com/b/creative-book-logo-vector-illustration-simple-black-icon-146484339.jpg' style='width: 40px;height: 40px;margin-right: 3px'>		
		Hon Books
		<div style='float: right;margin-right: 20px;font-size: 60%'>
			<a href=index.php>Home</a> | <a href=about.php>About</a> | <a href='form pembelian.php'>Shop</a> | <a href=loginmember.php>Member</a> | <a href=registeruser.php>Registrasi</a> | <a href=login.php>Login</a> | <a href=review.html>Review</a>
	</div>
	</div>
	</div>
<h1>Register</h1>
<form action="register.php" method="post">
	<table>
		<tr>
			<td>Username</td>
			<td>:</td>
			<td><input type="text" name="user"></td>
		</tr>
		<tr>
			<td>E-Mail</td>
			<td>:</td>
			<td><input type="email" name="email"></td>
		</tr>
		<tr>
			<td>Password</td>
			<td>:</td>
			<td><input type="password" name="pass"></td>
		</tr>


	</table>
	<input type="submit" value="Register">

	<footer style="margin-top: 600px;background-color:gray;text-align:center" >&copy; Michelle | Rafael</footer>

</body>
</html>
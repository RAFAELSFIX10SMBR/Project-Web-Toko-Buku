<?php
$Buku = array("One Piece", "Bleach", "Dragon Ball Z", "Black Clover", "Naruto", "Jujutsu Kaisen", "My Hero Academia", "Demon Slayer", "Detective Conan", "Doraemon");
echo "<!DOCTYPE html>
<html>
<head>
	<title>Form Pembelian Buku</title>
</head>
	<style>
		#header{width: 100%;background-color: red;height: 95px;line-height: 95px;font-size:35px;}
		body {
			font-family: Arial, sans-serif;
			margin: 0;
			padding: 0;
	}
	
	</style>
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

	<form action='beli.php' method='post' style='margin-left:20px;margin-top:20px;'>
		<table>
			<tr>
				<td>Buku</td>
				<td><select name='Buku'>";
				for($i = 0; $i < 10; $i++){
					echo "<option value='" . $Buku[$i] . "'>" . $Buku[$i] . "</option>";
				}
				echo "</select></td>
			</tr>
			<tr>
				<td>Jumlah</td>
				<td><select name='Jumlah'>";
				for($i = 1; $i < 20; $i++){
					echo "<option value='" . $i . "'>" . $i . "</option>";
				}
				echo "</select></td>
			</tr>
			<tr>
				<td>Alamat</td>
				<td><input type='text' name='Alamat'></td>
			</tr>
			<tr>
				<td colspan='2'><input type='submit' value='Beli'></td>
			</tr>
		</table>
	</form>
	<footer style='margin-top: 600px;background-color:gray;text-align:center'>&copy; Michelle | Rafael</footer>
</body>
</html>";
?>


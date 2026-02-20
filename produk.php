<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk</title>

    <style>
        #header {
            width: 100%;
            background-color: red;
            height: 95px;
            line-height: 95px;
            font-size: 35px;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body>
<div id="header" style="font-size:35px;">
    <div style="margin-left:20px">
        <img src="https://thumbs.dreamstime.com/b/creative-book-logo-vector-illustration-simple-black-icon-146484339.jpg" style="width: 40px;height: 40px;margin-right: 3px">
        Hon Books
        <div style="float: right;margin-right: 20px;font-size: 60%">
            <a href="index.php">Home</a> | <a href="about.php">About</a> | <a href="form pembelian.php">Shop</a> | <a href="loginmember.php">Member</a> | <a href="registeruser.php">Registrasi</a> | <a href="login.php">Login</a> | <a href="review.html">Review</a>
        </div>
    </div>
</div>
<?php
$Buku = array("One Piece", "Bleach", "Dragon Ball Z", "Black Clover", "Naruto", "Jujutsu Kaisen", "My Hero Academia", "Demon Slayer", "Detective Conan", "Doraemon");

$file = fopen("list.txt", "r");
$line = fgets($file);
$data = explode(";", $line);

for ($i = 0; $i < count($Buku); $i++) {
    echo "
	<div style='margin-top: 10px;'>
		<div style='justify-content: center;align-items: center;background-color: rgb(229, 223, 184);display: flex;height: 220px;color: rgb(148, 166, 132);border-radius: 10px;font-weight: bold;sans-serif;'>
			<div style='padding-left:10px;width:350px'>
				<div style='float: left;'>
					<img src='buku/{$Buku[$i]}.jpg' style='height: 200px;width: 200px;border-radius: 10px'>
				</div>
			</div>
			<div style='margin-right: 30px;margin-left: 30px'>
				<h1 style='justify-content: center;align-items: center;display: flex'>" . ($i + 1) . ". {$Buku[$i]}</h1>
			</div>
			<div style='justify-content: center;align-items: center'>
			{$data[$i]}
			</div>
		</div>
	</div>";
}
fclose($file);
?>
</body>
</html>

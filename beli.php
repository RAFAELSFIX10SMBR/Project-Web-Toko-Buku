<?php
session_start();

$_SESSION["Alamat"] = $_POST["Alamat"];
$_SESSION["Buku"] = $_POST["Buku"];
$_SESSION["Jumlah"] = $_POST["Jumlah"];

if ($_SESSION["Buku"] == "One Piece"){
	$Harga = 10000;
} else if ($_SESSION["Buku"] == "Bleach"){
	$Harga = 110000;
} else if ($_SESSION["Buku"] == "Dragon Ball Z"){
	$Harga = 125000;
} else if ($_SESSION["Buku"] == "Black Clover"){
	$Harga = 150000;
} else if ($_SESSION["Buku"] == "Naruto"){
	$Harga = 140000;
} else if ($_SESSION["Buku"] == "Jujutsu Kaisen"){
	$Harga = 130000;
} else if ($_SESSION["Buku"] == "My Hero Academia"){
	$Harga = 170000;
} else if ($_SESSION["Buku"] == "Demon Slayer"){
	$Harga = 180000;
} else if ($_SESSION["Buku"] == "Detective Conan"){
	$Harga = 110000;
} else if ($_SESSION["Buku"] == "Doraemon"){
	$Harga = 170000;
} else {
	$Harga = 0;
}

$_SESSION["Harga"] = $Harga;

$_SESSION["TotalHarga"] = $_SESSION["Jumlah"] * $_SESSION["Harga"];

echo "<!DOCTYPE html>
<html>
<head>
	<title>Data Pembelian Buku</title>
</head>
<body>
	<br>
	Data pembelian anda sebagai berikut :<br>
	<table>
		<tr>
			<td>Alamat</td>
			<td>:</td>
			<td>" . $_SESSION["Alamat"] . "</td>
		</tr>
		<tr>
			<td>Buku</td>
			<td>:</td>
			<td>" . $_SESSION["Buku"] . "</td>
		</tr>
		<tr>
			<td>Jumlah</td>
			<td>:</td>
			<td>" . $_SESSION["Jumlah"] . " buku</td>
		</tr>
		<tr>
			<td>Harga</td>
			<td>:</td>
			<td>Rp" . $_SESSION["Harga"] . "</td>
		</tr>
		<tr>
			<td>Total Harga</td>
			<td>:</td>
			<td>Rp" . $_SESSION["TotalHarga"] . "</td>
		</tr>
	</table>
	<img src='buku/{$_SESSION["Buku"]}.jpg' width=100>
	<br><br><br>
	
	Transfer pembayaran ke BCA 31289312 Hon Books<br>
	Upload bukti pembayaran di sini<br>
	<form action='beli2.php' method='post' enctype='multipart/form-data'>
		Pilih file : <input type='file' name='PDFfile'><br>
		<input type='submit' value='Upload'>
	</form>
</body>
</html>";
?>
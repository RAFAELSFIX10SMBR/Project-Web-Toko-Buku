<?php
session_start();
if ($_SESSION["Alamat"] != ""){
	$fotoNAME = $_FILES["PDFfile"]["name"];
	$foto = "bukti/" . $fotoNAME;
	move_uploaded_file($_FILES["PDFfile"]["tmp_name"], $foto);

	$Data = fopen("buku.txt", "a");
	fwrite($Data, $_SESSION["Buku"] . ";" . $_SESSION["Jumlah"] . ";" . $_SESSION["Harga"] . ";" . $_SESSION["TotalHarga"] . ";" . $fotoNAME . "\n");

	echo "<!DOCTYPE html>
	<html>
	<head>
		<title>Pembayaran Peminjaman Buku Perpustakaan</title>
	</head>
	<body>
		Terima kasih sudah membeli buku kami dan sudah melakukan pembayaran.<br>
		Bukti pembayaran anda :<br>
		<img src='" . $foto . "' width='200'>
		<br><br>
		<a href='index.php'>Kembali ke menu utama</a><br>
		<a href='beli3.php'>lihat data</a>
	</body>
	</html>";
}
?>
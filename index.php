<!DOCTYPE html>
<html>
<head>
	<title>Hon Books</title>
</head>
<body>
	<style>
		#all{background-color:rgb(179, 201, 156);color: rgb(245, 238, 200);width: 100%;border-radius: 13px;padding-bottom: 20px}
		#header{width: 100%;background-color: red;height: 95px;line-height: 95px;font-size:35px;}
		#welcome{padding-top: 20px;padding-bottom: 20px;text-align: center;;font-family: 'Montserrat', sans-serif;background-color: rgb(214, 199 174);}
		#informasi{text-align: left;font-size: 20px;font-family: 'Montserrat', sans-serif;}
		#info{height: 320px;width: 280px;background-color: rgb(214, 199, 174);float: left;justify-content: center;align-items: center;display: flex;border-radius: 15px;font-family: 'Montserrat', sans-serif}
		#bgvideo{position: fixed;right: 0;bottom: 0;z-index: -1;}
		#info2{height: 450px;width: 400px;background-color: rgb(214, 199, 174);justify-content: center;align-items: center;border-radius: 15px;font-family: 'Montserrat', sans-serif}
		a.beige:link{color: rgb(249, 243, 204)}
		a.beige:hover{color:rgb(79, 111, 82)}
		a.beige:visited{color:rgb(58, 77, 57)}
		
		a.title:link{color: rgb(249, 243, 204)}
		a.title:hover{color:rgb(218, 221, 177)}
		a.title:visited{color:rgb(179, 164, 146)}

		a.bc:link{color:rgb(115, 144, 114)}
		a.bc:hover{color:rgb(116, 142, 99)}
		a.bc:visited{color:rgb(24, 111, 101)}

		body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

	</style>
	
	<div id="header" style="font-size: 35px;">
		<div style="margin-left: 20px">
		<img src="https://thumbs.dreamstime.com/b/creative-book-logo-vector-illustration-simple-black-icon-146484339.jpg" style="width: 40px;height: 40px;margin-right: 3px">		
		Hon Books
		<div style="float: right;margin-right: 20px;font-size: 60%">
			<a href="index.php">Home</a> | <a href="about.php">About</a> | <a href="form pembelian.php">Shop</a> | <a href="loginmember.php">Member</a> | <a href="registeruser.php">Registrasi</a> | <a href="login.php">Login</a> | <a href="review.html">Review</a>
	</div>
	
	<div style="margin-top: 20px;">
	<a href="produk.php"><img src="weekly-shonen-jump-comics-shonen-manga-magazine-manga-178764c68e61a65bada791f8cc2583d2.png" style="width:40%;height:40%" onmouseover="hold(this)" onmouseleave="none(this)"></a>
	<div style="float: right;margin-right: 190px;padding-top: 130px;padding-bottom: 100px;text-align: center;">
		Kualitas Translasi Buku<br>
		Jepang Yang Terandalkan
	</div>
	</div>

	<div style="margin-top:120px;">
		<div style="float:left;text-align: center;margin-left: 100px">
			Our Books List <a href="produk.php">Read More</a>
		</div>
		<div style="float:right;"></div>
	</div>
	</div>
	</div>

	<script>
		function hold(x){
			x.style.transition = "transform 1s";
			x.style.transform = "scale(1.1)";
		}

		function none(x){
			x.style.transition = "transform 1s";
			x.style.transform = "scale(1)";
		}
	</script>

	<footer style="margin-top: 800px;background-color:gray; text-align:center" >&copy; Michelle | Rafael</footer>
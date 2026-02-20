<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Reviews</title>
    <link rel="stylesheet" href="styles.css">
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
    <div id=header style=font-size:35px;>
		<div style=margin-left:20px>
		<img src='https://thumbs.dreamstime.com/b/creative-book-logo-vector-illustration-simple-black-icon-146484339.jpg' style='width: 40px;height: 40px;margin-right: 3px'>		
		Hon Books
		<div style='float: right;margin-right: 20px;font-size: 60%'>
			<a href=index.php>Home</a> | <a href=about.php>About</a> | <a href='form pembelian.php'>Shop</a> | <a href=loginmember.php>Member</a> | <a href=registeruser.php>Registrasi</a> | <a href=login.php>Login</a> | <a href=review.html>Review</a>
	</div>
	</div>
	</div>
    <h1>Food Reviews</h1>
    <div id="reviews-container">
        <?php
        $file = 'reviews.txt';
        if (file_exists($file)) {
            $reviews = file_get_contents($file);
            $reviewsArray = explode("\n\n", $reviews); // Split reviews by double line breaks

            foreach ($reviewsArray as $review) {
                if (!empty($review)) {
                    echo "<div class='review'>";
                    $lines = explode("\n", $review); // Split review by lines
                    foreach ($lines as $line) {
                        if (strpos($line, "Picture:") !== false) {
                            $picturePath = substr($line, 9); // Extract picture path from the line
                            echo "<img src='$picturePath' width='200'><br>"; // Display picture
                        } else {
                            echo "<p>$line</p>"; // Output each line as a paragraph
                        }
                    }
                    echo "</div>";
                }
            }
        } else {
            echo "No reviews yet.";
        }
        ?>
    </div>
</body>
</html>

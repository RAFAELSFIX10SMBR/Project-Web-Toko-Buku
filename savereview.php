<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rating = $_POST["rating"]; // Get the rating from the form
    $comment = $_POST["comment"]; // Get the comment from the form

    // Handle picture upload
    $picture = $_FILES["picture"];
    $pictureName = $picture["name"];
    $pictureTmpName = $picture["tmp_name"];
    $pictureError = $picture["error"];

    // Create directory if it doesn't exist
    $directory = "picture/";
    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    if ($pictureError === 0) { // Check if there's no error in the picture upload
        $picturePath = $directory . $pictureName; // Define the path where the picture will be stored
        move_uploaded_file($pictureTmpName, $picturePath); // Move the uploaded picture to the specified path

        // Save review details to a text file
        $file = 'reviews.txt';
        $reviewData = "Rating: $rating stars\nComment: $comment\nPicture: $picturePath\n\n";
        file_put_contents($file, $reviewData, FILE_APPEND); // Append review data to the file

        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Thank You for Your Review</title>
        </head>
        <body>
            <br>
            Thank you for your review.<br>
            Your review:<br>
            Rating: $rating stars<br>
            Comment: $comment<br>
            Picture:<br>
            <img src='$picturePath' width='200'><br>
            <a href='review.php'>View Reviews</a>
        </body>
        </html>";
    } else {
        echo "Error uploading picture.";
    }
} else {
    echo "Invalid request.";
}
?>

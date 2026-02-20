<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
$file = fopen("buku.txt", "r");
if ($file) {
    $total_peminjam = 0;
    $one = 0;
    $bleach = 0;
    $goku = 0;
    $black = 0;
    $conan = 0;
    $demon = 0;
    $hero = 0;
    $white = 0;
    $naruto = 0;
    $doraemon = 0;

    echo "<table border='1'>
            <tr>
                <td>No</td>
                <td>Nama</td>
                <td>Buku</td>
                <td>Harga</td>
                <td>Foto</td>
            </tr>";

    while (($line = fgets($file)) !== false) {
        $data = explode(";", $line);
        if (count($data) >= 5) {
            $total_peminjam++;
            echo "<tr>
                    <td>{$data[0]}</td>
                    <td>{$data[1]}</td>
                    <td>{$data[2]}</td>
                    <td>{$data[3]}</td>
                    <td><img src='bukti/{$data[4]}' width='100'></td>
                  </tr>";

                if ($data[0] == "One Piece"){
                    $one++;
                } else if ($data[0] == "Bleach"){
                    $bleach++;
                } else if ($data[0] == "Dragon Ball Z"){
                    $goku++;
                } else if ($data[0] == "Black Clover"){
                    $black++;
                } else if ($data[0] == "Naruto"){
                    $naruto++;
                } else if ($data[0] == "Jujutsu Kaisen"){
                    $white++;
                } else if ($data[0] == "My Hero Academia"){
                    $hero++;
                } else if ($data[0] == "Demon Slayer"){
                    $demon++;
                } else if ($data[0] == "Detective Conan"){
                    $conan++;
                } else if ($data[0] == "Doraemon"){
                    $doraemon++;
                } 
        } 
        else 
        {
            echo "<tr><td colspan='5'>Incomplete data: $line</td></tr>";
        }
    }

    echo "</table> <br><br>";
    $total = $doraemon+$black+$white+$goku+$conan+$demon+$bleach+$hero+$one+$naruto;
    $oned = $one/$total*100;
    $bleachd = $bleach/$total*100;
    $gokud = $goku/$total*100;
    $blackd = $black/$total*100;
    $narutod = $naruto/$total*100;
    $whited = $white/$total*100;
    $herod = $hero/$total*100;      
    $demond = $demon/$total*100;
    $conand = $conan/$total*100;
    $doraemond = $doraemon/$total*100;

    echo "Total Peminjam : $total_peminjam orang <br>
          Jumlah One Piece: $oned%( $one )<br>
          Jumlah Bleach: $bleachd%( $bleach )<br>
          Jumlah Dragon Ball Z: $gokud%( $goku )<br>
          Jumlah Black Clover: $blackd%( $black )<br>
          Jumlah Naruto: $narutod%( $naruto )<br>
          Jumlah Jujutsu Kaisen: $whited%( $white )<br>
          Jumlah My Hero Academia: $herod%( $hero )<br>
          Jumlah Demon Slayer: $demond%( $demon )<br>
          Jumlah Detective Conan: $conand%( $conan )<br>
          Jumlah Doraemon: $doraemond%( $doraemon )<br>";
    echo "<a href='index.php'>Kembali</a>";

    fclose($file);
} else {
    echo "Error opening the file.";
}
?>
</body>
</html>
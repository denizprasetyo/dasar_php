<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Method GET</title>
</head>
<body>
    <form action="" method="GET">
        <input type="text" name="nama">
        <br><br>
        <input type="number" name="umur">
        <br><br>
        <input type="submit" name="submit" value="submit">
        <br><br>
    </form>

    <?php
    if ($_GET){
        echo "Nama: " . $_GET["nama"] . "<br>";
        echo "Umur: " . $_GET["umur"];
        
    }
    ?>
</body>
</html>
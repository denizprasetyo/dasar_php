<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Method POST</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="nama">
        <br><br>
        <button type="submit">Submit</button>
    </form>

    <?php
    $nama = $_POST['nama'];
    echo "<br>$nama";
    ?>

</body>
</html>
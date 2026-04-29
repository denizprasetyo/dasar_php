<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
</head>
<body>
    <form method="POST">
        Username:
        <br><br>
        <input type="text" name="nama">
        <br><br>
        Password:
        <br><br>
        <input type="password" name="password">
        <br><br>    
        <input type="submit" name="submit" value="submit">
    </form>

    <?php
    echo "<br>";
    $nama = $_POST['nama'];
    $password = $_POST['password'];

    echo "Username: " . $nama;
    echo "<br>";
    echo "Password: " . $password;
    ?>
</body>
</html>
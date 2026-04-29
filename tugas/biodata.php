<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata</title>
</head>
<body>
    <form method="POST">
        Nama:
        <br><br>
        <input type="text" name="nama">
        <br><br>
        Usia:
        <br><br>
        <input type="number" name="usia">
        <br><br>
        Jurusan:
        <br><br>
        <input type="text" name="jurusan">
        <br><br>
        Alamat:
        <br><br>
        <input type="text" name="alamat">
        <br><br>
        <input type="submit" name="submit" value="submit">
        <br>   
    </form>

<?php
echo "<br>";
$nama = $_POST['nama'];
$usia = $_POST['usia'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

echo "Nama: " . $nama;
echo "<br>";
echo "Usia: " . $usia;
echo "<br>";
echo "Jurusan: ". $jurusan;
echo "<br>";
echo "Alamat: " . $alamat;

?>

</body>
</html>
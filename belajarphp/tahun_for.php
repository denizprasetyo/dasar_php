<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tahun For</title>
</head>
<body>
    <?php
    echo "Tahun angkatan : <select name='tahun'>";
    for($tahun=1999; $tahun<=2026; $tahun++){
        echo "<option values='$tahun'>$tahun</option>";
    }
    echo "</select>";
    ?>
</body>
</html>
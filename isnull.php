<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Is NULL</title>
</head>
<body>   
    <?php 
    $nama = "sania";
    unset($nama);
    var_dump(isset($nama));

    echo"<br>";
    $nama="saniaa";
    var_dump(isset($nama));
    
    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array</title>
</head>
<body>
    <?php 
    $values = array(1,2,3,4);
    $prodi = ["SI","TI","BD"];
    var_dump($values);
    echo "<br>";
    var_dump($prodi);

    // array map

    $sania = array(
        "id" => 01,
        "nama" => "sania",
        "kelas" => "3P51",
        "nim" => "24.230.0087",
    );

    $agnia = [
        "id" => 02,
        "nama" => "agnia",
        "kelas" => "3P54",
        "nim" => "24.230.0078",

    ];
    // array di dalam array 

    $saniaa = array(
        "id" => 03,
        "nama" => "Tsania",
        "kelas" => "3P51",
        "nim" => "24.230.0087",
        "homebase" => [
            "prodi" => "sisfor",
            "fakultas" => "Fti",
        ]
    );
    var_dump($sania);
    echo "<br>";
    var_dump($agnia);
    echo "<br>";
    var_dump($saniaa);
    echo "<br>";
    echo "<br>";






    ?>
</body>
</html>
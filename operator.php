<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator</title>
</head>

<body>
    <!-- Operator data -->

    <?php
    $tambah = 10 + 10;
    var_dump($tambah);
    echo "<br>";
    $tambah = 10 % 4;
    var_dump("$tambah");
    echo "<br>";

    // operator penugasan aritmatika

    $pisang = 10000;
    $mangga = 15000;
    $aple = 13000;
    $total = 0;

    $total += $pisang;
    $total += $mangga;
    $total += $aple;

    var_dump($total);

    echo "<br>";

    ?>
    <?php
    var_dump("10" == 10);
    echo "<br>";
    var_dump("10" === 10);
    echo "<br>";
    var_dump(10 > 9);
    echo "<br>";
    var_dump(10 >= 10);
    echo "<br>";
    ?>
    <?php
    var_dump(true && true);
    echo "<br>";
    var_dump(true && false);
    echo "<br>";
    var_dump(true || true);
    echo "<br>";
    var_dump(true xor true);
    echo "<br>";
    var_dump(!true);
    ?>

</body>

</html>
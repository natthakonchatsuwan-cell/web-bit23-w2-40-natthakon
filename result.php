<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แปลงกิโลกรัมเป็นปอนด์</title>
</head>
<body>

<?php
    $K_kg = floatval($_POST["K_kg"]);

    echo "ค่ากิโลกรัม: " . number_format($K_kg, 2) . "<br>";

    $total = $K_kg / 0.4536;

    echo "ค่าปอนด์: " . number_format($total, 2) . "<br>";
?>

<a href="index.php">กลับหน้าแรก</a>

</body>
</html>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการแปลงหน่วย</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container{
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }

        h1{
            color: #333;
            margin-bottom: 20px;
        }

        .result{
            font-size: 18px;
            margin: 15px 0;
            color: #444;
        }

        .pound{
            color: #6c63ff;
            font-weight: bold;
            font-size: 24px;
        }

        a{
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #6c63ff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        a:hover{
            background: #574bdb;
        }
    </style>
</head>
<body>

<?php
    $K_kg = floatval($_POST["K_kg"]);
    $total = $K_kg / 0.4536;
?>

<div class="container">
    <h1>⚖️ ผลการแปลงหน่วย</h1>

    <div class="result">
        กิโลกรัม: <strong><?php echo number_format($K_kg, 2); ?></strong> กก.
    </div>

    <div class="result">
        เท่ากับ
    </div>

    <div class="pound">
        <?php echo number_format($total, 2); ?> ปอนด์
    </div>

    <a href="index.php">🔙 กลับหน้าแรก</a>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แปลงกิโลกรัมเป็นปอนด์</title>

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
            font-size: 22px;
            margin-bottom: 20px;
        }

        label{
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #555;
        }

        input[type="number"]{
            width: 90%;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 15px;
        }

        input[type="number"]:focus{
            border-color: #6c63ff;
            outline: none;
        }

        input[type="submit"]{
            background: #6c63ff;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover{
            background: #574bdb;
        }

        .footer{
            margin-top: 15px;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>⚖️ แปลงกิโลกรัมเป็นปอนด์</h1>

        <form action="result.php" method="post">
            <label>ใส่ค่ากิโลกรัม</label>
            <input type="number" name="K_kg" step="any" placeholder="เช่น 12.5" required>
            <br>
            <input type="submit" value="คำนวณ">
        </form>

        <div class="footer">
            งานที่ 2 ณัฐกรณ์ 2/3 เลขที่ 40
        </div>
    </div>

</body>
</html>
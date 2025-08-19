<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Söz heca</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        form {
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 10px;
            width: 300px;
        }

        button {
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }
    </style>
</head>

<body>

    <?php
    include "./heca.php";
    ?>

    <form method="post" action="">
        <label>Söz daxil et:</label>
        <input type="text" name="soz">
        <button type="submit">Hesabla</button>
    </form>

    <?php
    if (isset($_POST['soz'])) {
        $heca = countVowels($_POST['soz']);
        echo "<h2>Sözdə saitlərin sayı: $heca</h2>";
    }
    ?>

</body>

</html>
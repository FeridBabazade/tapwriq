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
include __DIR__ . "/converter.php";
?>

<form method="post" action="">
    <label>Azərbaycan sözü daxil et:</label>
    <input type="text" name="soz">
    <button type="submit">Rus dilinə çevir</button>
</form>

<?php
if (isset($_POST['soz'])) {
    $result = azToRus($_POST['soz']);
    echo "<h2>Nəticə: $result</h2>";
}
?>

</body>

</html>
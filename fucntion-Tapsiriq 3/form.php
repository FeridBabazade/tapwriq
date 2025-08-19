<?php
include "./reverse.php";
?>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Sözü Tersinə Çevir</title>
</head>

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
<body>

<form method="post" action="">
    <label>Söz daxil et:</label>
    <input type="text" name="soz">
    <button type="submit">Çevir</button>
</form>

<?php
if (isset($_POST['soz'])) {
    $result = reverseWord($_POST['soz']); 
    echo "<h2>Nəticə: $result</h2>";
}
?>

</body>
</html>
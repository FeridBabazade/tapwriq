<?php
include "./aze.php"; // cap() funksiyasının olduğu fayl

?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Cap Funksiya Dinamik</title>
</head>
<body>
    <h2>Mətn daxil et:</h2>
    <form method="post" action="">
        <input type="text" name="metn" placeholder="Mətni yazın">
        <button type="submit">Çap et</button>
    </form>

    <h3>Nəticə:</h3>
    <p>
        <?php
        if(isset($_POST['metn'])){
            $input = $_POST['metn'];
            cap($input); 
        }
        ?>
    </p>
</body>
</html>

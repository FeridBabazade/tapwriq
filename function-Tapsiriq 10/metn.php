<?php
include __DIR__ . "/massiv.php"; // cap() funksiyasının olduğu fayl
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Cap Funksiya Massiv</title>
</head>
<body>
    <h2>Massiv elementlərini daxil edin:</h2>
    <form method="post" action="">
        <input type="text" name="massiv" placeholder="məs: alma,armud,banan">
        <button type="submit">Göndər</button>
    </form>

    <h3>Nəticə:</h3>
    <?php
    if(isset($_POST['massiv']) && !empty(trim($_POST['massiv']))){
        $result = cap($_POST['massiv']); // Massivi alırıq

        echo "<pre>";
        print_r($result); // Massiv kimi ekrana göstərir
        echo "</pre>";
    }
    ?>
</body>
</html>
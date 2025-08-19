<?php
function colorWord($word) {
    $length = mb_strlen($word, 'UTF-8'); // UTF-8 dəstəyi üçün mb_strlen

    if($length % 2 == 0 ){
        $color = "red";   // iki hərfdirsə qırmızı
    } else {
        $color = "green"; // digər hallarda yaşıl
    }

    return ["word" => $word, "color" => $color];
}
?>

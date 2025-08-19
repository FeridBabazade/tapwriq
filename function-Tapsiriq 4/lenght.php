<?php
function wordLength($text) {
    return mb_strlen($text, 'UTF-8'); // multibyte (Azərbaycan hərfləri) üçün
}
?>
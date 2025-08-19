<?php
function reverseWord($text) {
    $reversed = "";
    $length = mb_strlen($text, 'UTF-8'); // multibyte üçün

    // For döngüsü ilə son hərfdən başlayıb əvvəlki hərfə qədər əlavə edirik
    for ($i = $length - 1; $i >= 0; $i--) {
        $reversed .= mb_substr($text, $i, 1, 'UTF-8');
    }

    return $reversed;
}
?>
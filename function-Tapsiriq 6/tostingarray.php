<?php
function stringToArray($text) {
    $array = [];
    $length = mb_strlen($text); 
    for ($i = 0; $i < $length; $i++) {
        $array[] = mb_substr($text, $i, 1);
    }
    return $array;
}
?>
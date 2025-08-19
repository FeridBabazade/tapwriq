<?php
function countVowels($text) {
 
    $vowels = ['a','e','i','o','u','ə','ı','ö','ü','A','E','I','O','U','Ə','İ','Ö','Ü'];
    $count = 0;


    $length = mb_strlen($text);
    for ($i = 0; $i < $length; $i++) {
        $char = mb_substr($text, $i, 1);
        if (in_array($char, $vowels)) {
            $count++;
        }
    }
    return $count;
}
?>
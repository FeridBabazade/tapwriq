<?php
/**
 * cap funksiyası
 *
 * Bu funksiya daxil edilən mətni massivə çevirir və massiv kimi qaytarır.
 *
 * @param string $data Vergüllə ayrılmış elementlər
 * @return array Massiv
 */
function cap($data) {

    $arr = array_map('trim', explode(',', $data));
    return $arr; 
}
?>

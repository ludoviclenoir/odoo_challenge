<?php

$idx = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
$idx = str_split($idx);
$tmp =  "2 4 0 37 3 15 4 4 2 13 2 9 7 3 36 8 15 11 14 11";
$tmp = explode(" ", $tmp);

for ($i = 0; $i < count($tmp); $i++) {
    echo $idx[$tmp[$i]];
}

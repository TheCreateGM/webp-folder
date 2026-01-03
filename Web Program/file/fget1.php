<?php
$filename = 'newfile2.txt';
$file = fopen($filename, 'r');
$line = fgets($file);
echo $line;
?>
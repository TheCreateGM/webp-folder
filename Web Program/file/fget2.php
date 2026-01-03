<?php
$filename = 'newfile2.txt';
$file = fopen($filename, 'r');
if ($file) {
    while(($line = fgets($file)) !== false) {
        echo $line . '<br>';
    }
    fclose($file);
}
else {
    echo 'Error opening the file.';
}
?>
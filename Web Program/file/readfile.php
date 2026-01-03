<?php
$filename = "newfile2.txt";
$myfile = fopen($filename, 'r') or die("Unable to open file!");
$content = fread($myfile, filesize($filename));
echo $content;
?>
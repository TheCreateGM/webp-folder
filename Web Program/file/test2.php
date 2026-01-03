<?php
// Read and print first/last names from newfile2.txt
$path = __DIR__ . '/newfile2.txt';
if (!file_exists($path)) { echo 'File not found: '.htmlspecialchars($path); exit; }
$fh = fopen($path, 'r') or die('Unable to open file: '.htmlspecialchars($path));
while (($line = fgets($fh)) !== false) {
    $line = trim($line);
    if ($line === '') continue;
    $parts = preg_split('/\s+/', $line, 2);
    if (isset($parts[1])) {
        echo 'First Name: '.htmlspecialchars($parts[0]).', Last Name: '.htmlspecialchars($parts[1])."<br>\n";
    } else {
        echo 'Line: '.htmlspecialchars($line)."<br>\n";
    }
}
fclose($fh);
?>

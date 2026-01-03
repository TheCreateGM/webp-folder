<?php
    $name = $_POST["name"];
    $email = $_POST["email"];
    $course = $_POST["course"];
    $rate = $_POST["rate"];
    $comment = $_POST["comment"];

    echo "Your name is $name" . "<br>";
    echo "Your email is $email" . "<br>";
    echo "The course you take $course" . "<br>";
    echo "Your rate: $rate" . "<br>";
    echo "Comment: " . "<br> $comment";
?>
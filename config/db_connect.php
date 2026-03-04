<?php

$conn = mysqli_connect('localhost', 'root', '', 'royal_cosmetics');

if(!$conn){
    echo 'Connection error: ' . mysqli_connect_error();
}
?>


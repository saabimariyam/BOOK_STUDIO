<?php 

$host = "localhost";
$root = "root";
$pass = "";
$db = "book_studio";

if (!$conn = mysqli_connect($host, $root, $pass, $db)){
    die("Failed to connect!");
}

?>
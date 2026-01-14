<?php 

$host = "localhost";
$root = "root";
$pass = "";
$db = "crud_db";

if (!$conn = mysqli_connect($host, $root, $pass, $db)){
    die("Failed to connect!");
}

?>

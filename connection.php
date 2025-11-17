<?php
 
$servername = "localhost";
$username = "root";
$password = "";
$dbname ="complaint";
$host ="127.0.0.1";
$port ="3306";
$conn = mysqli_connect($servername, $username, $password, $dbname);

if(!$conn) {
    die("connection failed" . mysqli_connect());
}

?>
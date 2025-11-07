<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "emart_db"; // change to your actual DB name

$con = new mysqli($servername, $username, $password, $database);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>

<?php

$dbhost = "127.0.0.1";
$dbuser = "root";
$dbpass = "";
$dbname = "homteq";

$conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname, 3307);

if($conn->connect_error)
{
    die("Could not connect: ". $conn->connect_error);
}

mysqli_select_db($conn, $dbname);

?>
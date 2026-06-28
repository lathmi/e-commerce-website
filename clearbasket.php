<?php
session_start();
$pageName="clear basket";
echo "<link rel=stylesheet type=text/css href=mystylesheet.css>";

echo "<title>".$pageName."</title>";

echo "<body>";
include("headfile.html");
include("detectlogin.php");

echo "<h4>".$pageName."</h4>";
unset($_SESSION['basket']);
echo "<p class='updateInfo'> Your basket has been cleared </p>";

include("footfile.html");
echo"</body>";
?>
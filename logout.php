<?php
session_start();
include("detectlogin.php");

$pageName="logout";
echo "<link rel='stylesheet' type='text/css' href='mystylesheet.css'>";
echo "<title>".$pageName."</title>";
echo "<body>";
include("headfile.html");

echo "<h4>".$pageName."</h4>";

//display thank you and goodbye message to user using his first name and surname from the session
echo "<p class='updateInfo'>Thank you and goodbye, ".$_SESSION['userFName']." ".$_SESSION['userSName']."!</p>";

//unset the session
session_unset();

//destroy the session
session_destroy();

//display message "logged out"
echo "<p class='updateInfo'><b>You have been logged out.</b></p>";
echo "<p class='updateInfo'><a href='index.php'>Return to Home</a></p>";

include("footfile.html");
echo"</body>";
?>
<?php
//if the user id in the session associative array is set i.e. if the user has successfully logged in
if(isset($_SESSION['email']))
{
    //insert a couple of breaking lines
    echo "<br><br>";

    //insert a small logo/picture to indicate that the user is a recognised member
    echo "<img src='loggedinuser.png' height='30' width='30'>";

    //display the first name, surname and user type from the session associative array, align it right
    echo "<div id='userdetails'>";
    echo "<img src='loggedinuser.png' height='40' width='40'>";
    echo "<p style='text-align:right;'>".$_SESSION['userFName']." ".$_SESSION['userSName']."<br>".$_SESSION['userType']."</p>";
    echo "</div>";
}
?>
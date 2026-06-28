<?php
session_start();

$pageName="login";
echo "<link rel=stylesheet type=text/css href=mystylesheet.css>";

echo "<title>".$pageName."</title>";

echo "<body>";
include("headfile.html");

echo "<h4>".$pageName."</h4>";

echo"<form action='login_process.php' method='post' >";

    echo"<table id='baskettable' style='border: 0px'>";

    echo "<tr>";
        echo "<td style='border: 0px'>Email Address: </td>";
        echo "<td style='border: 0px'><input type='text' name='login_email' size=40></td>";
    echo "</tr>"; 

    echo "<tr>";
        echo "<td style='border: 0px'>Password</td>";
        echo "<td style='border: 0px'><input type='password' name='login_pwd' size=40></td>";
    echo "</tr>"; 

    echo "<tr>";
        echo "<td style='border: 0px'><input class='btn' type='submit' value='Login' id='submitbtn'></td>";
        echo "<td style='border: 0px'><input class='btn' type='reset' value='Clear' ></td>";
    echo "</tr>";

echo "</table>";
echo "</form>";

include("footfile.html");
echo"</body>";
?>
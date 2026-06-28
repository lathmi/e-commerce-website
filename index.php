<?php
session_start();  // add this at the very top
include("db.php");
 

//create and populate a variable called $pageName
$pageName="make your home smart";

//call in stylesheet
echo"<link rel=stylesheet type=text/css href=mystylesheet.css>";

//display name of the page as window title
echo"<title>" .$pageName. "</title>";
echo "<body>";

//display name of the page on the web page
include ("headfile.html");
include("detectlogin.php");

//create a $sql variable and assign to it a sql statement that retrieves product details
$SQL = "select prodId, prodName, prodPicNameSmall, prodDescripLong, prodPrice from Product";

//run sql query or connected db or exit and display error message
$exeSQL = mysqli_query($conn, $SQL) or die(mysqli_error($conn));

//create table
echo "<table id='indextable' style='border: 0px'>";

//create an associative array $arrayP //a type of array where each
//populate it with the result set //the records retrieved by the executed SQL query
//iterate through the array //for every iteration each column name in the result set becomes a key in the array

while ($arrayP=mysqli_fetch_assoc($exeSQL))
{
    echo "<tr>";
    echo "<td style='border: 0px'>";

    //make image into an anchor to prodbuy.php, pass product id by URL
    echo "<a href=prodbuy.php?u_prod_id=".$arrayP['prodId'].">";

    //display small image
    echo "<img src=images/".$arrayP['prodPicNameSmall']." height=200 width=200>";

    //close the anchor tag
    echo "</a>";

    echo "</td>";
    echo "<td style= 'border: 0px'>";

    echo "<a href=prodbuy.php?u_prod_id=".$arrayP['prodId'].">";

    //display product name
    echo "<h5>".$arrayP['prodName']."</h5>";

    //close the anchor tag
    echo "</a>";

    // display short description
    echo "<p class='prodDescription'>".$arrayP['prodDescripLong']." </p>";

    echo "<p>" .$arrayP['prodPrice']."</p>";

    echo "</td>";
    echo "</tr>";
}

//close HTML tab
echo "</table>";

//close db connection
mysqli_close($conn);

//include head layout
include("footfile.html");
echo "</body>";

?>
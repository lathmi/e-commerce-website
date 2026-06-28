<?php
session_start();  // add this at the very top
include("db.php");

$pageName="a smart buy for a smart home";

echo "<link rel='stylesheet' type='text/css' href='mystylesheet.css'>";
echo "<title>".$pageName."</title>";
echo "<body>";

include ("headfile.html");


echo "<h4>".$pageName."</h4>";

//retrieve the product id passed by URL from previous page using GET method
//it uses the $_GET superglobal variable to collect the value of the URL parameter u_prod_id
//assign the value to a local variable called $prodId
$prodId = $_GET['u_prod_id'];

//display the value of the product id, for debugging purposes.
echo "<p> Selected product Id: ".$prodId. "</p>";

//create a $sql variable and assign to it a sql statement that retrieves product details for selected product
$SQL = "select prodId, prodName, prodPicNameLarge, prodDescripLong, prodPrice, prodQuantity FROM Product WHERE prodId=".$prodId;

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

    //display small image
    echo "<img src=images/".$arrayP['prodPicNameLarge']." height=200 width=200>";

    echo "</td>";
    echo "<td style= 'border: 0px'>";

    //display product name
    echo "<h5>".$arrayP['prodName']."</h5>";

    // display short description
    echo "<p class='updateInfo'>".$arrayP['prodDescripLong']." </p>";

    echo "<p class='updateInfo'> LKR " .$arrayP['prodPrice']."</p>";

    //diplay no of items left in stock
    echo "<p class='updateInfo'> In stock: " .$arrayP['prodQuantity']."</p>";

    echo "<p class='updateInfo'>Number to be purchased: </p>";
    //create HTML form made of one text field and one button for user to enter requred quantity
    //the value entered in the form will be posted to rthe basket.php to be processed
    //action is page to be called, method is POST
    echo "<form action='basket.php' method='post'>";
    echo "<p class='updateInfo'><select name='prod_quantity'>";
    for ($i=1; $i<=$arrayP['prodQuantity']; $i++){
        echo "<option value=".$i.">" .$i."</option>";
    }
    echo "</select>";
    echo "<input type='submit' name='submitbtn' value='ADD TO BASKET' id='submitbtn'>";

    //pass product id to the next page basket.php as hidden value
    echo"<input type='hidden' name='h_prodid' value=".$prodId.">";

    echo"</p>";
    echo"</form>";

    echo "</td>";
    echo "</tr>";
}

//close HTML tab
echo "</table>";

include("footfile.html");
echo "</body>";

//close db connection
mysqli_close($conn);
?>
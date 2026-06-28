<?php
session_start();
//include db.php file to connect to db
include("db.php");

//create and populate a variable called $pageName
$pageName="smart basket";

//call in stylesheet
echo "<link rel=stylesheet type=text/css href=mystylesheet.css>";

//display name of the page as window title
echo "<title>".$pageName."</title>";
echo "<body>";

//display name of the page on the web page
include ("headfile.html");
include("detectlogin.php");

echo "<h4>".$pageName."</h4>";

//if the the post of the hidden ID of the product to be removed is set 
if(isset($_POST['del_prodid']))
{ 
    //retrieve the ID of the product to be removed passed by form from same page using the POST method
    $del_prodId=($_POST['del_prodid']);
    //unset the column of the session array for which the key is this posted product ID variable 
    unset($_SESSION['basket'][$del_prodId]);
    
    //display a message "1 item removed from the basket" 
    echo "<p class='updateInfo'><b> 1 item removed from the basket </b></p>";
}

//if the post of the hidden ID of the new product is set
//Meaning: if the user is adding a new product into the basket
if (isset($_POST['h_prodid']))
{

    //retrieve the selected product id pased by form from previous page using the post method
    //it uses the $_POST superglobal variable to collect the value of the hidden form element h-prodid created on prodbuy.php
    //assign the value to a local variable called $newProdId
    $newProdId = $_POST['h_prodid'];

    //retrive the required quantity passed by form from previous page using the post method 
    //it uses the $_POST superglobal variable to collect the value of the drop-down list selection prod_quantity created on prodbuy.php
    //assign the value to a local variable called $requQuantity 
    $requQuantity = $_POST['prod_quantity'];

    //Display id of selected product, for debugging. Hide later. 
    echo"<p class='updateInfo'> Selected product id: ".$newProdId. "</p>";

    //Display quantity of selected product, for debugging. Hide later.
    echo "<p class='updateInfo'> Quantity of selected product: " .$requQuantity. "</p>";

    //set a two dimentional associative array for the basket session called $_SESSION.
    //create a new row 'basket' in the session $_SESSION ['basket'].
    //create a new column in the session array and index it with a key (the $newProdId varianle): $_SESSION['basket']['$newProdId']
    //assign the required product quantity $requQuantity as a value that correspondsto this key.
    //display message "1 item added"
    $_SESSION['basket'][$newProdId]=$requQuantity;
    echo "<p class='updateInfo'><b> 1 item added</b></p>";

} 

else 
{
    echo"<p class='updateInfo'> <b> Basket unchanged </b> </p>";
}

//create a variable $total and initialize it to zero
$total=0;
//create htML table with header to display the content of the basket: prod name, price, selected quantity and subtotal
echo"<p><table id='baskettable'>";
echo"<tr>";
echo"<th>Product Name</th> <th>Price</th> <th>Selected Quantity</th> <th>Subtotal</th>";
echo "<th></th>";
echo"</th>";
//if the session array $_SESSION['basket'] is set
if(isset($_SESSION['basket']))
{
    //iterate through the associative array for the session with FOR EACH LOOP & for each data item in the array
    //retrieve the product id and assign it to a variable key
    //retrive the quantity and assign it to a variable $value
    foreach($_SESSION['basket'] as $key=>$value)
    {
        //create a sql query to retrieve from Product table, the details of the selected product for which ID matches $key
        //execute the query and retrieve results in associative array arrayProd
        $SQL="SELECT prodId, prodName, prodPrice FROM Product WHERE prodId=" .$key;
        $exeSQL=mysqli_query($conn, $SQL) or die (mysqli_error($conn));
        $arrayProd=mysqli_fetch_assoc($exeSQL);
        echo"<tr>";

        //display product name and product price using array of records $arrayprod
        echo"<td>".$arrayProd['prodName']."</td>";
        echo"<td>LKR ".number_format($arrayProd['prodPrice'],2)."</td>";

        //display selected quantity of product retrieved from the current iteration of the session array and now in $value.
        echo"<td style='text-align:center;'>".$value."</td>";

        //calculate subtotal, assign it to a local variable $subtotal and display it
        $subtotal=$arrayProd['prodPrice']*$value;
        echo "<td>LKR ".number_format($subtotal,2)."</td>";

        //create HTML form made of one remove button 
        //the value captured through the form will be posted back to the basket.php to be processed 
        echo"<form action='basket.php' method=post>";

        //remove button
        echo"<td>";
        echo"<input class='btn' type='submit' value='Remove' id='submitbtn'>";
        echo"</td>" ;

        //hidden field to capture id.
        echo"<input type='hidden' name='del_prodid' value=".$arrayProd['prodId'].">";
        echo"</form>";
        echo"</tr>";

        //increase total by adding the subtotal to the current total
        $total+=$subtotal;
        
    }
}
//else display message "empty basket"
else{
    echo"<p class='updateInfo'><b>Empty basket</b></p>";
}

//Display total
echo "<tr>";
echo "<td colspan='3'> <b>TOTAL</b> </td>";
echo "<td><b> LKR ".number_format($total,2)."</b></td>";
echo "<td>&nbsp;</td>";
echo "<tr>";
echo "</table>";


//close database connection
mysqli_close($conn);

//if the basket session array is set and if the basket element counter is greater than zero
if(isset($_SESSION['basket']) && count($_SESSION['basket']) > 0)
{
    //create anchor to call clearbasket.php to clear basket
    echo "<p class='updateInfo'><a href='clearbasket.php'>Clear Basket</a></p>";

    //if the user id in the session associative array is set i.e. if the user has successfully logged in
    if(isset($_SESSION['email']))
    {
        //create anchor to call checkout.php for logged in members to check out and place their order
        echo "<p class='updateInfo'><a href='checkout.php'>Proceed to Checkout</a></p>";
    }
    //else, that is if the user id in the session array is not set i.e. if the user is not logged in
    else
    {
        //create anchor to call signup.php for new users to register
        echo "<p class='updateInfo'>New homteq customers <a href='signup.php'>Sign up</a></p>";
        //create anchor to call login.php for existing members to sign in
        echo "<p class='updateInfo'>Returning homteq customers <a href='login.php'>Login</a></p>";
    }
}

include("footfile.html");
echo"</body>";
?>
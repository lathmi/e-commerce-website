<?php
session_start();
include("db.php");

$pageName="login outcome";
echo "<link rel='stylesheet' type='text/css' href='mystylesheet.css'>";
echo "<title>".$pageName."</title>";
echo "<body>";
include("headfile.html");

echo "<h4>".$pageName."</h4>";

//retrieve the email and password passed by FORM from previous page using the POST method
//it uses the $_POST superglobal variable to collect the value of the 2 text fields login_email and login_pwd
//assign the value to 2 local variables called $email and $password
$email = $_POST['login_email'];
$password = $_POST['login_pwd'];

//display the passed email and password, for debugging. Hidden now.
//echo "<p class='updateInfo'>Email: ".$email."</p>";
//echo "<p class='updateInfo'>Password: ".$password."</p>";

//if either $email or $password is empty
if(empty($email) || empty($password))
{
    //display message "login failed"
    echo "<p class='updateInfo'><b>Login failed - please enter both email and password.</b></p>";
    //display anchor back to login
    echo "<p class='updateInfo'><a href='login.php'>Back to login</a></p>";
}
//else, that is if both $email and $password contain values
else
{
    //SQL query to retrieve details of users for which email in the login form matches email in the DB table Users
    //use single quotes as email is varchar
    $SQL = "SELECT * FROM Users WHERE userEmail='".$email."'";

    //run SQL query
    $exeSQL = mysqli_query($conn, $SQL) or die(mysqli_error($conn));

    //obtain the nb of records retrieved by query
    $numRows = mysqli_num_rows($exeSQL);

    //if nb of records is 0 i.e. if no records were located for which form email matches DB email
    if($numRows == 0)
    {
        //display message "login failed"
        echo "<p class='updateInfo'><b>Login failed - email address not recognised.</b></p>";
        //display anchor back to login
        echo "<p class='updateInfo'><a href='login.php'>Back to login</a></p>";
    }
    //else, that is if nb records is not 0, it has to be one since email is unique
    else
    {
        //create an associative array $arrayU, assign to it the result of the exec of the SQL query
        $arrayU = mysqli_fetch_assoc($exeSQL);

        //if password in the login form does not match password in associative arrayU
        if($arrayU['userPassword'] != $password)

        {
            //display message "login failed"
            echo "<p class='updateInfo'><b>Login failed - incorrect password.</b></p>";
            //display anchor back to login
            echo "<p class='updateInfo'><a href='login.php'>Back to login</a></p>";
        }

        else
        {
            // login successful - store email and userType in session
            $_SESSION['email'] = $arrayU['userEmail'];
            $_SESSION['userType'] = $arrayU['userType'];
            $_SESSION['userFName'] = $arrayU['userFName'];
            $_SESSION['userSName'] = $arrayU['userSName'];

            // check userType and respond accordingly
            if($arrayU['userType'] == 'C')
            {
                echo "<p class='updateInfo'><b>Welcome back ".$arrayU['userFName']." ".$arrayU['userSName']."!</b></p>";
                echo "<p class='updateInfo'><a href='index.php'>Continue shopping</a></p>";
            }
            else if($arrayU['userType'] == 'A')
            {
                echo "<p class='updateInfo'><b>Welcome back ".$arrayU['userFName']." ".$arrayU['userSName']."!</b></p>";
                echo "<p class='updateInfo'><a href='admin.php'>Go to admin panel</a></p>";
            }
        }
    }
}

mysqli_close($conn);
include("footfile.html");
echo"</body>";
?>
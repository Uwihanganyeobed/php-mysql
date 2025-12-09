<?php
$cookie_name= "id";
$cookie_value= "cmfhjewrhjw23y321";
setcookie($cookie_name,$cookie_value,time() + (86400 * 30),"/");//86400=1 day

session_start();
?>

<html>
    <body>
        <?php
        if(!isset($_COOKIE[$cookie_name])){
            echo "Cookie named '" . $cookie_name . "' is not set!";
        }
        else{
            echo "My Cookie '" . $cookie_name . "' is set!<br>";
            echo "Value is : " . $_COOKIE[$cookie_name];
        }

        //creating sessions
        $_SESSION['shoppingCart']= "Books, Electronics, Clothes";
        $_SESSION['user']="kaliza";

        //accessing session variables
        echo "<br>Session Shopping Cart : " . $_SESSION['shoppingCart'];
        echo "<br>Session User : " . $_SESSION['user'];
        ?>


    </body>
</html>
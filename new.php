<?php
$servername ="localhost";
$username="root";
$password="";

$myConnection = new mysqli($servername,$username,$password);
if($myConnection->connect_error){
    die("Connection failed: " . $myConnection->connect_error);
}

$sql = "CREATE DATABASE myDatabase";
if($myConnection->query($sql)=== TRUE){
    print("Db created successfully");

}
else{
    print("Error db connection " . $myConnection->error);

}
$myConnection->close();

?>

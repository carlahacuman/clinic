<?php
$servername ="localhost";
$username ="root";
$password="";
$database="clinic";

$conn = new mysqli ($servername, $username, $password, $database);
if($conn->connect_error){
    die("Connection Failed".$conn->connect_error);
}
$petID = $_POST['petID'];

$sql = "DELETE FROM pet  WHERE petID = '$petID'";
if($conn->query($sql)===TRUE){
    echo"Deleted Successfully!";
} else {    
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
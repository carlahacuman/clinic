<?php
$servername ="localhost";
$username ="root";
$password="";
$database="clinic";

$conn = new mysqli ($servername, $username, $password, $database);
if($conn->connect_error){
    die("Connection Failed".$conn->connect_error);
}

$petOwnerID = $_POST['petOwnerID'];

$sql = "DELETE FROM petowner WHERE petOwnerID = '$petOwnerID'";
if($conn->query($sql)===TRUE){
    echo"Deleted Successfully!";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
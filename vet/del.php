<?php
$servername ="localhost";
$username ="root";
$password="";
$database="clinic";

$conn = new mysqli ($servername, $username, $password, $database);
if($conn->connect_error){
    die("Connection Failed".$conn->connect_error);
}

$vetID = $_POST['vetID'];

$sql = "DELETE FROM vet WHERE vetID = '$vetID'";
if($conn->query($sql)===TRUE){
    echo"Deleted Successfully!";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
<?php
$servername ="localhost";
$username ="root";
$password="";
$database="clinic";

$conn = new mysqli ($servername, $username, $password, $database);
if($conn->connect_error){
    die("Connection Failed".$conn->connect_error);
}

$petFName = $_POST['petFName'];
$petLName = $_POST['petLName'];
$petOwnerBDate= $_POST['petOwnerBDate'];
$petOwnerTelNo= $_POST['petOwnerTelNo'];

$sql = "INSERT INTO petowner (petFName, petLName, petOwnerBDate, petOwnerTelNo) VALUES ('$petFName', '$petLName', '$petOwnerBDate', '$petOwnerTelNo')";
if($conn->query($sql)===TRUE){
    echo"Added Successfully!";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
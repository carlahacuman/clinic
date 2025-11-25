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
$petFName = $_POST['petFName'];
$petLName = $_POST['petLName'];
$petOwnerBDate= $_POST['petOwnerBDate'];
$petOwnerTelNo= $_POST['petOwnerTelNo'];

$sql = "UPDATE petowner set petFName = '$petFName', petLName = '$petLName', petOwnerBDate = '$petOwnerBDate', petOwnerTelNo = '$petOwnerTelNo' WHERE petOwnerID = '$petOwnerID'";
if($conn->query($sql)===TRUE){
    echo"Updated Successfully!";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
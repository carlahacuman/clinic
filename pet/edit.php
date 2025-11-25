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
$petName = $_POST['petName'];
$petType = $_POST['petType'];
$petBreed= $_POST['petBreed'];
$petBDate= $_POST['petBDate'];
$petOwnerID= $_POST['petOwnerID'];

$sql = "UPDATE pet SET petName = '$petName', petType = '$petType', petBreed = '$petBreed', petBDate = '$petBDate' , petOwnerID ='$petOwnerID' WHERE petID = '$petID'";
if($conn->query($sql)===TRUE){
    echo"Updated Successfully!";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
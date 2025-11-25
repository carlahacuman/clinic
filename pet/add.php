<?php
$servername ="localhost";
$username ="root";
$password="";
$database="clinic";

$conn = new mysqli ($servername, $username, $password, $database);
if($conn->connect_error){
    die("Connection Failed".$conn->connect_error);
}

$petName = $_POST['petName'];
$petType = $_POST['petType'];
$petBreed= $_POST['petBreed'];
$petBDate= $_POST['petBDate'];
$petOwnerID= $_POST['petOwnerID'];

$sql = "INSERT INTO pet (petName, petType, petBreed, petBDate, petOwnerID) VALUES ('$petName', '$petType', '$petBreed', '$petBDate', '$petOwnerID')";
if($conn->query($sql)===TRUE){
    echo"Added Successfully!";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
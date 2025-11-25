<?php
$servername ="localhost";
$username ="root";
$password="";
$database="clinic";

$conn = new mysqli ($servername, $username, $password, $database);
if($conn->connect_error){
    die("Connection Failed".$conn->connect_error);
}

$consultDate = $_POST['$consultDate'];
$diagnoses = $_POST['$diagnoses'];
$prescription = $_POST['$prescription'];
$petID= $_POST['$petID'];
$vetID= $_POST['$vetID'];

$sql = "INSERT INTO consultation (consultDate, diagnoses,prescription,petID,vetID) VALUES ('$consultDate', '$diagnoses', '$prescription', '$petID', '$vetID' )";
if($conn->query($sql)===TRUE){
    echo"Added Successfully!";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
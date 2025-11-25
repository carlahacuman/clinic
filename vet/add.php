<?php
$servername ="localhost";
$username ="root";
$password="";
$database="clinic";

$conn = new mysqli ($servername, $username, $password, $database);
if($conn->connect_error){
    die("Connection Failed".$conn->connect_error);
}

$vetFName = $_POST['vetFName'];
$vetLName = $_POST['vetLName'];
$vetAddress= $_POST['vetAddress'];
$vetSpecial= $_POST['vetSpecial'];

$sql = "INSERT INTO vet (vetFName, vetLName, vetAddress, vetSpecial) VALUES ('$vetFName', '$vetLName', '$vetAddress', '$vetSpecial')";
if($conn->query($sql)===TRUE){
    echo"Added Successfully!";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
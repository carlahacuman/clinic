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
$vetFName = $_POST['vetFName'];
$vetLName = $_POST['vetLName'];
$vetAddress= $_POST['vetAddress'];
$vetSpecial= $_POST['vetSpecial'];

$sql = "UPDATE vet set vetFName = '$vetFName', vetLName = '$vetLName', vetAddress = '$vetAddress', vetSpecial = '$vetSpecial' WHERE vetID = 'vetID'";
if($conn->query($sql)===TRUE){
    echo"Updated Successfully!";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>
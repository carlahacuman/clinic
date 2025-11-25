<?php 
$servername ="localhost";
$username = "root";
$password = "";
$database = "clinic";

$conn = new mysqli ($servername , $username , $password, $database);
if($conn->connect_error){
    die("Connection Failed!" .$conn->connect_error);
}

$sql = "SELECT * FROM vet";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View</title>
</head>
<body>

<style>
     nav {
        text-align: center;
        margin: 20px 0;
        padding: 20px 0;
        background: #f5f5f5; 
    }

    nav a {
        margin: 0 20px;       
        font-size: 18px;     
        text-decoration: none; 
        color: #333;
        font-weight: 600;
    }

    nav a:hover {
        color: #007bff;       
    }
    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        font-family: Arial, sans-serif;
    }
</style>

    <nav bar>
        <a href="../home.html">Home</a>
        <a href="../pet/view.php">Pet</a>
        <a href="../owner/view.php">Owner</a>
        <a href="">Consultation</a>
</nav>

    <h1>List of Vet</h1>
    <a href="add.html"><button>Add Vet</button></a><br><br>
    <table border = "1" cellpadding="10" cellspacing ="0" style="width:100% text-align:center;">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Specialty</th>
            <th>Action</th>
        </tr>
        <?php
        if($result->num_rows > 0 ){
            while($rows = $result->fetch_assoc ()){
                echo "<tr>";
                echo"<td>".htmlspecialchars($rows['vetID']) ."</td>";
                echo"<td>".htmlspecialchars($rows['vetLName']) . ",".$rows['vetFName']. "</td>";
                echo"<td>".htmlspecialchars($rows['vetAddress']) ."</td>";
                echo"<td>".htmlspecialchars($rows['vetSpecial']) ."</td>";
                echo "<td>
                     <a href='edit.html'><button>Edit</button></a>
                    <a href='de.html'><button>Delete</button></a>
                    
                    </td>";
                    "</tr>";
            }   
        } else {
            echo"<tr><td colspan = '5'>NO FOUND OWNER</td></tr>";
        }

?>
    </table>
</body>
</html>
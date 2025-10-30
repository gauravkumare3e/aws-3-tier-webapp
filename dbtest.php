<?php
$servername = "three-tier-db.c1ccoogoyxr4.ap-south-1.rds.amazonaws.com";
$username = "admin";
$password = "Gauravmrinamayee123";
$dbname = "company";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM employees";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "👨‍💻 Name: " . $row["name"]. " — Role: " . $row["role"]. "<br>";
    }
} else {
    echo "No data found";
}

$conn->close();
?>

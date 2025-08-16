<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ourDB";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die(" connection failed: " . $conn->connect_error);
}
// sql to delete a record
$sql = "DELETE FROM MyGuests WHERE  id=3";
if ($conn->query($sql) === TRUE) {
    echo "read deleted record: " . $conn->error;
}

$conn->close();
?> 
<?php
$servernmae = "localhost";
$username = "root";
$password = "";
$dbname = "ourDB";

//Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
//Check connection
if ($conn->connect_error) {
    die("connection failed: " . $conn->connect_error);

}

$sql = "INSERT INTO MyGuests (firstname, lastname, email)
VALUES ('Manoj', 'Nayak', 'nayakmanoj9095.com')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else { 
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
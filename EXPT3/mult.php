<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ourDB";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Combine all INSERT statements into one string
$sql = "
INSERT INTO MyGuests (firstname, lastname, email) VALUES ('Ankita', 'Mohanty', 'ankitamohanty2007@gmail.com');
INSERT INTO MyGuests (firstname, lastname, email) VALUES ('Nibedita', 'Panda', 'nibeditpanda2006@gmail.com');
INSERT INTO MyGuests (firstname, lastname, email) VALUES ('Faheem', 'Ahmed', 'faheemahmed2005@gamil.com');
INSERT INTO MyGuests (firstname, lastname, email) VALUES ('Abhilipsha', 'Sahoo', 'sahooabhilipsha2005@gmail.com');
INSERT INTO MyGuests (firstname, lastname, email) VALUES ('Dibya', 'Lenka', 'dibyaranjanlenka2006@gmail.com');
INSERT INTO MyGuests (firstname, lastname, email) VALUES ('Amit', 'Lenka', 'lenkaamit2006@gmail.com');
INSERT INTO MyGuests (firstname, lastname, email) VALUES ('Manoj', 'Nayak', 'nayakmanoj9095@gmail.com');

INSERT INTO MyGuests (firstname, lastname, email) VALUES ('Sourav', 'Pattnayak', 'souravpattnayak2005@gmail.com');
";

if ($conn->multi_query($sql) === TRUE) {
    echo "New records created successfully";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
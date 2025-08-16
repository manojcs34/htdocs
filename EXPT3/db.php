<?php
$servername = "localhost";
$username = "root";
$password = "";

//Create connection
$conn = new mysqli($servername, $username, $password);
//check connection
if($conn->connect_error){
    die("Connection failed:" . $conn->conect_error);
}


//Create database
$sql = "CREATE DATABASE ourDB";
if ($conn->query($sql) === TRUE){
    echo "Database created sucessful";
} else {
    echo "Error creating database: " . $conn->error;
}
$conn->close();
?>
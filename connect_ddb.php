<?php
$host = "localhost";
$username = "root"; // Replace with your username if necessary
$password = ""; // Replace with your password if necessary
$dbname = "crud-php"; // Replace with your database name

// Create connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) { // Note the use of ->connect_error
    die("Connection failed: " . $conn->connect_error);
}
?>
<?php
$servername = "localhost";
$username = "risa@05";
$password = "SUMATRArisa2005";
$dbname = "obesity prediction";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

?>
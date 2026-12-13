<?php

//MySQLi 
$servername = "localhost";
$username = "root";
$password = "";
$dbname ="dimotiki_library";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
	die("Σφάλμα σύνδεσης: ". $conn->connect_error);
}
//echo "Επιτυχής σύνδεση με MySQL!";


?>
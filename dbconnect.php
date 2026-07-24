<?php
$servername = "localhost";
$dbusername = "funwithp_user";
$dbpassword = "kabir1971@@";
$dbname = "funwithp_database";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
<?php
require "dbconnect.php";
$searchString = isset($_POST["tagInput"])?$_POST["tagInput"]:"";
if($searchString=="") {echo ""; exit();}
$query = "SELECT * FROM tags_data WHERE ";

$searchString = $conn->real_escape_string($searchString);
$query .= "tag_name LIKE '%" . $searchString . "%'";
$result = $conn->query($query);

$dataString="";
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) $dataString.=($row["tag_name"]."|".$row["description"]."|".$row["tag_usage"])."|";
    echo $dataString;
} else echo "No matching records found.";

$conn->close();
?>
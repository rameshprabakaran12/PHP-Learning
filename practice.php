<?php
$servername = "localhost";
$username = "root";
$password = "Ramesh@1010";
$dbname = "school";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";

require_once 'Table.sql';

$result = $conn->query("SELECT * FROM students");

while ($row = $result->fetch_assoc()) {
 }
echo "Connected successfully";

?>
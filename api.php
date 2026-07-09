<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$host = "localhost";
$user = "root";
$password = "";
$dbname = "airline_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "Database connection failed"]);
  exit();
}

$sql = "SELECT id, airline, origin AS `from`, destination AS `to`, departure_time AS time, image_url AS image FROM flights";
$result = $conn->query($sql);

$flights = [];

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $flights[] = $row;
  }
}

echo json_encode($flights);
$conn->close();
?>

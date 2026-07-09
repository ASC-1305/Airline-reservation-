<?php
// Display all errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "airline_db";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect POST data safely
$id = $_POST['id'] ?? null;
$name = $_POST['name'] ?? null;
$email = $_POST['email'] ?? null;
$contact = $_POST['contact'] ?? null;
$seat_number = $_POST['seat_number'] ?? null;
$passengers = $_POST['passengers'] ?? null;


// DEBUG: Show what's being sent
echo "<pre>";
print_r($_POST);
echo "</pre>";

if ($id && $name && $email && $contact && $seat_number && $passengers) {
    $stmt = $conn->prepare("INSERT INTO bookings (id, name, email, contact, seat_number, passengers) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssi", $id, $name, $email, $contact, $seat_number, $passengers);

    if ($stmt->execute()) {
        echo "<h2>✅ Booking Successful!</h2><a href='booking.html'>Book Another</a>";
    } else {
        echo "<h3>❌ Database Error:</h3> " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "<h3>❌ Error: Missing form data.</h3>";
}

$conn->close();
?>
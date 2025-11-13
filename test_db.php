<?php
// Database connection settings
$servername = "localhost";
$username   = "root";   // default in XAMPP
$password   = "";       // default is empty
$dbname     = "kcos_cuts"; // replace with your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Test query: Fetch customers
$sql = "SELECT * FROM customers";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h3>Customers Table:</h3>";
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " - Name: " . $row["name"]. "<br>";
    }
} else {
    echo "No customers found";
}

echo "<hr>";

// Test query: Fetch barbers
$sql = "SELECT * FROM barbers";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h3>Barbers Table:</h3>";
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " - Name: " . $row["name"]. "<br>";
    }
} else {
    echo "No barbers found";
}

$conn->close();
?>

<?php
// Show errors (for development only)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "", "testdb");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user input safely
$id = $_GET['id'] ?? '';

// ✅ Input validation (must be integer)
if (!filter_var($id, FILTER_VALIDATE_INT)) {
    die("Invalid ID");
}

// ✅ Prepared statement (prevents SQL Injection)
$stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameter (i = integer)
$stmt->bind_param("i", $id);

// Execute query
$stmt->execute();

// Get result
$result = $stmt->get_result();

// Display results safely
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Username: " . htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') . "<br>";
    }
} else {
    echo "No user found";
}

// Close connections
$stmt->close();
$conn->close();
?>
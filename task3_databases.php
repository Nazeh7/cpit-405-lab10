<?php
// Student ID: YOUR_STUDENT_ID
// Student Name: Nazeh Kattan
// Lab 10 - Task 3: Database Connection and SHOW DATABASES

$host = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SHOW DATABASES;";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "Databases:\n";
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row["Database"] . "\n";
    }
} else {
    echo "No databases found.\n";
}

$conn->close();
?>

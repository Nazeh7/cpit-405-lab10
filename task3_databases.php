<?php
// Student ID: 2339832
// Student Name: Nazeh Kattan
// Lab 10 - Task 3: Database Connection and SHOW DATABASES

$host = "localhost";
$username = "root";
$password = "";

try {
    $conn = new mysqli($host, $username, $password);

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
} catch (mysqli_sql_exception $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
?>

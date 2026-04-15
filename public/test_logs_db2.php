<?php
$conn = new mysqli("127.0.0.1", "root", "", "school_laravel");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT * FROM activity_logs LIMIT 10");
if (!$result) {
    die("Error: " . $conn->error);
}
echo "Logs count: " . $result->num_rows . "\n";
while ($row = $result->fetch_assoc()) {
    print_r($row);
}
$conn->close();

<?php
$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$db   = "bee_order";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

// جلب السائقين المتاحين فقط (is_available = 1)
$result = $conn->query("SELECT id, driver_name AS name, lat, lng FROM drivers WHERE is_available = 1");

$drivers = [];
while($row = $result->fetch_assoc()) {
    $drivers[] = $row;
}

echo json_encode($drivers);
$conn->close();
?>
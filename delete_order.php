<?php
$conn = new mysqli("localhost", "root", "", "bee_order");
$conn->set_charset("utf8mb4");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Free the driver before deleting
    $driverResult = $conn->query("SELECT driver_name, order_status FROM orders WHERE id = $id");
    if ($driverResult) {
        $row = $driverResult->fetch_assoc();
        // Only free driver if order was still active (not completed/cancelled)
        if ($row && (int)$row['order_status'] < 2 && !empty($row['driver_name'])) {
            $driverName = $conn->real_escape_string($row['driver_name']);
            $conn->query("UPDATE drivers SET is_available = 1 WHERE driver_name = '$driverName'");
        }
    }

    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: delivery_table.php");
exit;
?>

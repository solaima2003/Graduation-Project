<?php
$conn = new mysqli("localhost", "root", "", "bee_order");
$conn->set_charset("utf8mb4");

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id     = (int)$_GET['id'];
    $status = (int)$_GET['status'];

    // Valid statuses: 1=inprogress, 2=completed, 3=cancelled
    if (in_array($status, [1, 2, 3])) {
        $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
        $stmt->bind_param("ii", $status, $id);
        $stmt->execute();

        // If completed or cancelled → free the driver
        if ($status === 2 || $status === 3) {
            $driverResult = $conn->query("SELECT driver_name FROM orders WHERE id = $id");
            if ($driverResult) {
                $row = $driverResult->fetch_assoc();
                if (!empty($row['driver_name'])) {
                    $driverName = $conn->real_escape_string($row['driver_name']);
                    $conn->query("UPDATE drivers SET is_available = 1 WHERE driver_name = '$driverName'");
                }
            }
        }
        $stmt->close();
    }
}

$conn->close();
header("Location: delivery_table.php");
exit;
?>

<?php
$host = "localhost"; $user = "root"; $pass = ""; $db = "bee_order";
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id   = $_POST['order_id'];
    $input_code = $_POST['delivery_code'];
    $driver_id  = $_POST['driver_id'];

    // الاستعلام عن الكود الخاص بالطلب النشط
    $stmt = $conn->prepare("SELECT delivery_code FROM orders WHERE id = ? AND order_status = 0");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result && $result['delivery_code'] == $input_code) {
        // 1. تحديث حالة الطلب إلى "تم التوصيل بنجاح" (1)
        $update_order = $conn->prepare("UPDATE orders SET order_status = 1 WHERE id = ?");
        $update_order->bind_param("i", $order_id);
        $update_order->execute();

        // 2. تحرير السائق وإعادته للحالة "متاح" (1) لاستلام طلبات الزبائن الآخرين
        $update_driver = $conn->prepare("UPDATE drivers SET is_available = 1 WHERE id = ?");
        $update_driver->bind_param("i", $driver_id);
        $update_driver->execute();

        echo "delivery_success";
    } else {
        echo "invalid_code";
    }
    $stmt->close();
}
$conn->close();
?>
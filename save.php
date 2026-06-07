<?php
$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$db   = "bee_order";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name      = $_POST['name'];
    $phone     = $_POST['phone'];
    $driver    = $_POST['driver_name'];
    $driver_id = $_POST['driver_id']; 
    $total     = $_POST['total'];
    $lat       = $_POST['lat'];
    $lng       = $_POST['lng'];
    $order     = $_POST['order']; 

    // توليد كود تحقق عشوائي من 4 أرقام
    $delivery_code = rand(1000, 9999);

    // تجهيز الاستعلام مع تحديد الحقول بوضوح لتجنب أي تعارض في البنية
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone_number, driver_name, order_content, total_price, latitude, longitude, order_status, delivery_code) VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?)");
    
    // التحقق من أن الـ prepare نجح ولم يعطِ خطأ (false)
    if ($stmt === false) {
        die("خطأ في تجهيز الاستعلام البرمجي: " . $conn->error);
    }

    // ربط البارامترات بالتفصيل: 
    // s: نصوص (name, phone, driver, order)
    // d: أرقام عشرية (total, lat, lng)
    // i: رقم صحيح (delivery_code)
    // الترتيب: name(s), phone(s), driver(s), order(s), total(d), lat(d), lng(d), delivery_code(i) -> "ssssdddi"
    $stmt->bind_param("ssssdddi", $name, $phone, $driver, $order, $total, $lat, $lng, $delivery_code);

    if ($stmt->execute()) {
        // تحديث حالة السائق فوراً ليصبح مشغولاً (0)
        $update_stmt = $conn->prepare("UPDATE drivers SET is_available = 0 WHERE id = ?");
        if ($update_stmt) {
            $update_stmt->bind_param("i", $driver_id);
            $update_stmt->execute();
            $update_stmt->close();
        }

        // إرسال كود النجاح مع الرقم السري للـ JavaScript
        echo "success|" . $delivery_code;
    } else {
        echo "error: " . $conn->error;
    }
    $stmt->close();
} else {
    echo "لا يمكن الوصول لهذا الملف مباشرة.";
}
$conn->close();
?>
<?php
session_start();
include('connection.php');

// Admin only
if (!isset($_SESSION['id']) || !$_SESSION['admin']) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: admin.php');
    exit;
}

$job_id = (int)$_GET['id'];

try {
    // 1. جيب بيانات الطلب من جدول job
    $stmt = $conn->prepare("SELECT * FROM job WHERE id = ?");
    $stmt->execute([$job_id]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        header('Location: admin.php?error=notfound');
        exit;
    }

    // 2. تحقق إذا الإيميل موجود بالفعل بجدول drivers
    $check = $conn->prepare("SELECT id FROM drivers WHERE email = ?");
    $check->execute([$job['email']]);
    if ($check->fetch()) {
        header('Location: admin.php?exists=1#driver-applications');
        exit;
    }

    // 3. حدد نوع الرحلة حسب اسم السيارة (بسيط)
    $car_lower = strtolower($job['car']);
    if (strpos($car_lower, 'bmw') !== false || strpos($car_lower, 'mercedes') !== false ||
        strpos($car_lower, 'audi') !== false || strpos($car_lower, 'lexus') !== false) {
        $car_type = 'uberblack';
    } elseif (strpos($car_lower, 'suburban') !== false || strpos($car_lower, 'xl') !== false ||
              strpos($car_lower, 'suv') !== false || strpos($car_lower, 'sportage') !== false ||
              strpos($car_lower, 'highlander') !== false) {
        $car_type = 'uberxl';
    } else {
        $car_type = 'uberx';
    }

    // 4. أدخله بجدول drivers
    $insert = $conn->prepare("
        INSERT INTO drivers (name, phone, email, car_model, car_type, plate, rating, total_trips, avatar_url, is_active)
        VALUES (?, ?, ?, ?, ?, ?, 5.0, 0, ?, 1)
    ");

    $avatar_url = 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($job['name']);
    $plate      = 'T-' . strtoupper(substr(md5($job['email']), 0, 5)); // plate مؤقت

    $insert->execute([
        $job['name'],
        $job['phone'],
        $job['email'],
        $job['car'],
        $car_type,
        $plate,
        $avatar_url
    ]);

    header('Location: admin.php?approved=1#driver-applications');
    exit;

} catch (Exception $e) {
    die('<p style="color:red;font-family:monospace;padding:20px;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>');
}
?>

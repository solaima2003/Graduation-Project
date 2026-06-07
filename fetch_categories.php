<?php
$conn = new mysqli("localhost", "root", "", "bee_order");

// التحقق من الاتصال
if ($conn->connect_error) { 
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error); 
}

// تحديد الترميز لمنع ظهور إشارات الاستفهام
$conn->set_charset("utf8mb4");

$sql = "SELECT * FROM items"; // تأكد أن اسم الجدول هو items كما أنشأناه
$result = $conn->query($sql);

// الفحص: هل الاستعلام نجح؟ وهل الجدول موجود؟
if ($result) {
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $activeClass = ($row['category'] == 'all') ? 'active' : '';
            echo "
            <div class='cat-item $activeClass' data-type='{$row['category']}'>
                <div class='icon-circle'>
                    <img src='{$row['image_url']}' alt='{$row['name']}' style='width:40px;'>
                </div>
                <span>{$row['name']}</span>
            </div>";
        }
    } else {
        echo "لا توجد بيانات حالياً.";
    }
} else {
    // هذا الجزء سيظهر إذا كان الجدول محذوفاً
    echo "خطأ في الاستعلام: الجدول غير موجود. يرجى إعادة إنشاء الجداول.";
}

$conn->close();
?>
<?php
// إعداد الاتصال بقاعدة البيانات
$host = 'localhost';
$dbname = 'Uber Management System';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<script>alert('Database connection failed: " . $e->getMessage() . "'); window.location.href='job.php';</script>");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $car = trim($_POST['car'] ?? '');
    $license = trim($_POST['license'] ?? '');

    if ($name && $phone && $email && $car && $license) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert('Invalid email address.'); window.location.href='job.php';</script>";
            exit;
        }

        $sql = "INSERT INTO job(name, phone, email, car, license)
                VALUES (:name, :phone, :email, :car, :license)";

        $stmt = $pdo->prepare($sql);

        try {
            $stmt->execute([
                ':name' => $name,
                ':phone' => $phone,
                ':email' => $email,
                ':car' => $car,
                ':license' => $license,
            ]);

            echo "<script>alert('Data saved successfully.'); window.location.href='job.php';</script>";
        } catch (PDOException $e) {
            echo "<script>alert('Error while saving data: " . $e->getMessage() . "'); window.location.href='job.php';</script>";
        }
    } else {
        echo "<script>alert('Please fill in all fields.'); window.location.href='job.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='job.php';</script>";
}
?>

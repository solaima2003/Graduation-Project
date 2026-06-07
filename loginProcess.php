<?php
session_start();

if (isset($_POST['login']) && !isset($_SESSION['id']) && !isset($_SESSION['driver_id']))
{
    include("connection.php");

    $user_email    = trim($_POST['email']);
    $user_password = trim($_POST['password']);

    if (!empty($user_email) && !empty($user_password))
    {
        // ── 1. دور بجدول users أول ──
        $query = "SELECT * FROM users WHERE email = ? AND password = ?";
        $stmt  = $conn->prepare($query);
        $stmt->execute([$user_email, sha1($user_password)]);
        $user  = $stmt->fetch();

        if ($user)
        {
            // مستخدم عادي أو أدمن
            $_SESSION['id']      = $user['id'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['admin']   = $user['type'] == 1 ? true : false;
            $_SESSION['user_id'] = $user['id'];

            $home_url  = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/main.php';
            $admin_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/admin.php';
            header('Location: ' . ($_SESSION['admin'] ? $admin_url : $home_url));
            exit();
        }

        // ── 2. ما لقيناه بـ users؟ دور بجدول drivers ──
        $query2 = "SELECT * FROM drivers WHERE email = ? AND password = ? AND is_active = 1";
        $stmt2  = $conn->prepare($query2);
        $stmt2->execute([$user_email, sha1($user_password)]);
        $driver = $stmt2->fetch();

        if ($driver)
        {
            // سائق مقبول
            $_SESSION['driver_id']    = $driver['id'];
            $_SESSION['driver_name']  = $driver['name'];
            $_SESSION['driver_email'] = $driver['email'];

            $driver_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/driver_dashboard.php';
            header('Location: ' . $driver_url);
            exit();
        }

        // ── 3. ما لقيناه بالجدولين ──
        header('Location: login.php?message=error');
    }
    else
    {
        header('Location: login.php?message=empty');
    }
}
else
{
    if (isset($_SESSION['driver_id'])) {
        header('Location: driver_dashboard.php');
    } else {
        echo '<p>You are logged in as ' . $_SESSION['name'] . '.</p>';
        echo "<a href='logout.php'>logout</a>";
    }
    exit();
}
?>
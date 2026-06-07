<?php
    session_start();

    include 'connection.php';

    if (isset($_POST['send'])) {

        $name  = trim($_POST['fname'] ?? '');
        $lname = trim($_POST['lname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pwd   = trim($_POST['pwd']   ?? '');
        $pwd2  = trim($_POST['pwd2']  ?? '');

        // passwords don't match
        if ($pwd !== $pwd2) {
            $msg = urlencode('Password and confirmation do not match');
            header("Location: signup.php?msg=$msg&type=error");
            exit;
        }

        // check duplicate email
        $sql  = "SELECT id FROM users WHERE email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $msg = urlencode('This email is already used');
            header("Location: signup.php?msg=$msg&type=error");
            exit;
        }

        // insert new user
        $fullName = trim("$name $lname");
        $sql  = "INSERT INTO users (`name`, `email`, `password`) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$fullName, $email, sha1($pwd)]);

        $msg = urlencode('Account created successfully! Welcome to vRide');
        header("Location: login.php?msg=$msg&type=success");
        exit;
    }

    // no POST → redirect back
    header("Location: signup.php");
    exit;
?>
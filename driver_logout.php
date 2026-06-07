<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .modal {
            background: rgba(15,23,42,0.97);
            border: 1px solid rgba(0,238,255,0.15);
            border-radius: 20px;
            padding: 40px 36px;
            width: 100%;
            max-width: 380px;
            text-align: center;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
        }
        .icon {
            width: 64px; height: 64px;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.6rem;
        }
        h2 {
            color: white;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 8px;
        }
        p {
            color: rgba(255,255,255,0.4);
            font-size: 0.88rem;
            margin-bottom: 28px;
        }
        .btn-row {
            display: flex;
            gap: 12px;
        }
        .btn {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .btn-cancel {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.6);
        }
        .btn-cancel:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .btn-logout {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            color: #ff6b6b;
        }
        .btn-logout:hover {
            background: rgba(239,68,68,0.25);
        }
    </style>
</head>
<body>
    <div class="modal">
        <div class="icon">🚗</div>
        <h2>Leaving so soon?</h2>
        <p>Are you sure you want to log out of your driver dashboard?</p>
        <div class="btn-row">
            <a href="driver_dashboard.php" class="btn btn-cancel">Cancel</a>
            <a href="driver_logout_confirm.php" class="btn btn-logout">Yes, Logout</a>
        </div>
    </div>
</body>
</html>
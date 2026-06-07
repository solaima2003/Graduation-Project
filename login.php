<?php
// ابدأ الجلسة
session_start();
// اذا متغير الجلسة لمعرّف الزبون غير موجود أي
//  الزبون غير مسجل الدخول حاليا في الموقع
// اذا لم يكن هناك جلسة أظهر فورم تسجيل الدخول
if (empty($_SESSION['id']))
{
    // toast from loginProcess or signup redirect
    $toast = '';
    $toast_type = '';
    if (isset($_GET['message'])) {
        if ($_GET['message'] == 'error') { $toast = 'Incorrect email or password'; $toast_type = 'error'; }
        else if ($_GET['message'] == 'empty') { $toast = 'Please fill in all fields'; $toast_type = 'error'; }
    }
    if (isset($_GET['msg']) && !empty($_GET['msg'])) {
        $toast = htmlspecialchars($_GET['msg']);
        $toast_type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : 'success';
    }
    // echo $_SERVER['HTTP_HOST']. '<br />'.$_SERVER['PHP_SELF'] .'<br />' . dirname($_SERVER['PHP_SELF']) . '<br />';
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOG IN</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        /* ── Toast notification ── */
        .toast {
            position: fixed;
            top: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(-20px);
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 22px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
            white-space: nowrap;
            box-shadow: 0 8px 30px rgba(0,0,0,0.35);
            backdrop-filter: blur(10px);
            font-family: 'Poppins', sans-serif;
            animation: toastIn 0.4s cubic-bezier(0.34,1.56,0.64,1) forwards;
        }
        .toast-error {
            background: rgba(220,53,69,0.15);
            border: 1px solid rgba(220,53,69,0.4);
            color: #ff6b7a;
        }
        .toast-error::before {
            content: '\2715';
            display: inline-flex; align-items: center; justify-content: center;
            width: 20px; height: 20px;
            background: rgba(220,53,69,0.2);
            border-radius: 50%; font-size: 0.65rem; font-weight: 700; flex-shrink: 0;
        }
        .toast-success {
            background: rgba(0,238,255,0.08);
            border: 1px solid rgba(0,238,255,0.25);
            color: #00eeff;
        }
        .toast-success::before {
            content: '\2713';
            display: inline-flex; align-items: center; justify-content: center;
            width: 20px; height: 20px;
            background: rgba(0,238,255,0.15);
            border-radius: 50%; font-size: 0.75rem; font-weight: 700; flex-shrink: 0;
        }
        .toast.hide { animation: toastOut 0.3s ease-in forwards; }
        @keyframes toastIn  { from { opacity:0; transform:translateX(-50%) translateY(-20px); } to { opacity:1; transform:translateX(-50%) translateY(0); } }
        @keyframes toastOut { from { opacity:1; transform:translateX(-50%) translateY(0); } to { opacity:0; transform:translateX(-50%) translateY(-20px); } }
    </style>

</head>
<body>
    <div class="container">
        <div class="login-box">
            <h2>Login</h2>
            <form method="post" action="loginProcess.php">
                <div class="input-box">
                    <input type="email" name="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <div class="forgot-pass">
                    <a href="#">Forgot your password?</a>
                </div>

                <button type="submit" value="Log In" name="login" class="btn">Login</button>
                
                <div class="signup-link">
                    <a href="signup.php">Signup</a>
                </div>
            </form>
        </div>
        <span style="--i:0;"></span>
        <span style="--i:1;"></span>
        <span style="--i:2;"></span>
        <span style="--i:3;"></span>
        <span style="--i:4;"></span>
        <span style="--i:5;"></span>
        <span style="--i:6;"></span>
        <span style="--i:7;"></span>
        <span style="--i:8;"></span>
        <span style="--i:9;"></span>
        <span style="--i:10;"></span>
        <span style="--i:11;"></span>
        <span style="--i:12;"></span>
        <span style="--i:13;"></span>
        <span style="--i:14;"></span>
        <span style="--i:15;"></span>
        <span style="--i:16;"></span>
        <span style="--i:17;"></span>
        <span style="--i:18;"></span>
        <span style="--i:19;"></span>
        <span style="--i:20;"></span>
        <span style="--i:21;"></span>
        <span style="--i:22;"></span>
        <span style="--i:23;"></span>
        <span style="--i:24;"></span>
        <span style="--i:25;"></span>
        <span style="--i:26;"></span>
        <span style="--i:27;"></span>
        <span style="--i:28;"></span>
        <span style="--i:29;"></span>
        <span style="--i:30;"></span>
        <span style="--i:31;"></span>
        <span style="--i:32;"></span>
        <span style="--i:33;"></span>
        <span style="--i:34;"></span>
        <span style="--i:35;"></span>
        <span style="--i:36;"></span>
        <span style="--i:37;"></span>
        <span style="--i:38;"></span>
        <span style="--i:39;"></span>
        <span style="--i:40;"></span>
        <span style="--i:41;"></span>
        <span style="--i:42;"></span>
        <span style="--i:43;"></span>
        <span style="--i:44;"></span>
        <span style="--i:45;"></span>
        <span style="--i:46;"></span>
        <span style="--i:47;"></span>
        <span style="--i:48;"></span>
        <span style="--i:49;"></span>
    </div>
<?php if (!empty($toast)): ?>
    <div class="toast toast-<?= $toast_type ?>" id="toastBox">
        <?= $toast ?>
    </div>
    <script>
        const t = document.getElementById('toastBox');
        if (t) {
            setTimeout(() => {
                t.classList.add('hide');
                setTimeout(() => t.remove(), 350);
            }, 3000);
        }
    </script>
<?php endif; ?>
</body>





<?php
}
else
{
    // والا أخبر المستخدم أنه مسجل الدخول فعلا
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Success</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: linear-gradient(135deg, #1f293a, #2c4766);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .message-box {
                background: #1a1a1a;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.5);
                flex: 1;
                max-width: 500px;
                text-align: center;
                transition: transform 0.3s ease;
            }
            .message-box h1 {
                color: #0ef;
                margin-bottom: 10px;
            }
            .btn {
                padding: 10px 15px;
                font-size: 0.9rem;
                color: white;
                background: #333333;
                border: none;
                border-radius: 5px;                    
                cursor: pointer;
                transition: background 0.3s ease, transform 0.2s ease;
            }
            .btn:hover{
                color: #1f293a;
                background: #0ef;
                transform: scale(1.05);
            }   
        </style>
    </head>
    <body>
        <div class="message-box">
            <h1>You are logged in as<br> ' . $_SESSION['name'] . '</h1>
            <br>
            <a href="main.php"><button class="btn"><b>Go Back Home</b></button></a></button>&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="logout.php"><button class="btn"><b>Log Out</b></button></a>
        </div>
    </body>
    </html>';
}
?>
</html>
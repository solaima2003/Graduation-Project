<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — vRide</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #0d1f38;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* ── Toast notification ── */
        .alert {
            position: fixed;
            top: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(-8px);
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
            animation: toastIn 0.4s cubic-bezier(0.34,1.56,0.64,1) forwards;
        }
        .alert-error {
            background: rgba(220,53,69,0.15);
            border: 1px solid rgba(220,53,69,0.4);
            color: #ff6b7a;
        }
        .alert-error::before {
            content: '\2715';
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px; height: 20px;
            background: rgba(220,53,69,0.2);
            border-radius: 50%;
            font-size: 0.65rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .alert-success {
            background: rgba(0,238,255,0.08);
            border: 1px solid rgba(0,238,255,0.25);
            color: #00eeff;
        }
        .alert-success::before {
            content: '\2713';
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px; height: 20px;
            background: rgba(0,238,255,0.15);
            border-radius: 50%;
            font-size: 0.75rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .alert.hide { animation: toastOut 0.3s ease-in forwards; }

        @keyframes toastIn  { from { opacity:0; transform:translateX(-50%) translateY(-20px); } to { opacity:1; transform:translateX(-50%) translateY(0); } }
        @keyframes toastOut { from { opacity:1; transform:translateX(-50%) translateY(0); } to { opacity:0; transform:translateX(-50%) translateY(-20px); } }

        /* ── Card wrapper ── */
        .card {
            display: flex;
            width: 100%;
            max-width: 940px;
            min-height: 560px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0,0,0,0.5);
            border: 1px solid rgba(0,238,255,0.1);
        }

        /* ── Left panel ── */
        .left {
            flex: 1.1;
            background: linear-gradient(145deg, #0d1f38 0%, #091628 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 44px 36px;
            gap: 28px;
            position: relative;
            overflow: hidden;
        }
        .left::before {
            content: '';
            position: absolute;
            top: -70px; right: -70px;
            width: 240px; height: 240px;
            border-radius: 50%;
            background: rgba(0,212,255,0.05);
            pointer-events: none;
        }
        .left::after {
            content: '';
            position: absolute;
            bottom: -50px; left: -50px;
            width: 180px; height: 180px;
            border-radius: 50%;
            background: rgba(11,45,158,0.15);
            pointer-events: none;
        }

        .logo-wrap { width: 100%; max-width: 300px; z-index: 1; }
        .logo-wrap svg { width: 100%; height: auto; }

        .tagline { text-align: center; z-index: 1; }
        .tagline h2 { color: #fff; font-size: 1.15rem; font-weight: 600; margin: 0 0 8px; line-height: 1.4; }
        .tagline p  { color: rgba(255,255,255,0.45); font-size: 0.8rem; line-height: 1.65; max-width: 230px; margin: 0 auto; }

        .pills { display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; z-index: 1; }
        .pill  {
            background: rgba(0,238,255,0.07);
            border: 1px solid rgba(0,238,255,0.18);
            color: #00eeff;
            font-size: 0.7rem;
            padding: 5px 13px;
            border-radius: 20px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        /* ── Right panel ── */
        .right {
            flex: 1;
            background: #1a2740;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 44px;
        }

        .form-header { margin-bottom: 28px; }
        .form-header h3 { color: #fff; font-size: 1.5rem; font-weight: 700; margin: 0 0 4px; }
        .form-header p  { color: rgba(255,255,255,0.4); font-size: 0.82rem; margin: 0; }

        /* ── Form fields ── */
        .row   { display: flex; gap: 14px; }
        .field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; flex: 1; }

        label {
            color: rgba(255,255,255,0.5);
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 11px 14px;
            color: #fff;
            font-size: 0.88rem;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
            width: 100%;
        }
        input:focus {
            border-color: rgba(0,238,255,0.5);
            background: rgba(0,238,255,0.04);
        }
        input::placeholder { color: rgba(255,255,255,0.2); }

        /* ── Submit button ── */
        .btn {
            width: 100%;
            padding: 13px;
            background: linear-gradient(90deg, #00d4ff, #0b56d4);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            margin-top: 6px;
            letter-spacing: 0.3px;
            transition: opacity 0.2s, transform 0.15s;
        }
        .btn:hover  { opacity: 0.88; transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }

        /* ── Divider + login link ── */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 18px 0 14px;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,0.08);
        }
        .divider span { color: rgba(255,255,255,0.25); font-size: 0.75rem; white-space: nowrap; }

        .login-link { text-align: center; color: rgba(255,255,255,0.35); font-size: 0.8rem; }
        .login-link a { color: #00d4ff; text-decoration: none; font-weight: 500; }
        .login-link a:hover { text-decoration: underline; }

        /* ── Responsive ── */
        @media (max-width: 700px) {
            .card  { flex-direction: column; min-height: unset; }
            .left  { padding: 32px 24px; gap: 20px; }
            .right { padding: 30px 24px; }
            .logo-wrap { max-width: 260px; }
            .row   { flex-direction: column; gap: 0; }
        }

        @media (max-width: 420px) {
            body  { padding: 12px; }
            .right { padding: 24px 18px; }
            .form-header h3 { font-size: 1.3rem; }
        }
    </style>
</head>

<body>

<?php
/* ── Show alert from redirect ── */
if (isset($_GET['msg']) && !empty($_GET['msg'])):
    $type = isset($_GET['type']) ? $_GET['type'] : 'error';
    $type = in_array($type, ['error','success']) ? $type : 'error';
?>
    <div class="alert alert-<?= htmlspecialchars($type) ?>" id="alertBox">
        <?= htmlspecialchars($_GET['msg']) ?>
    </div>
<?php endif; ?>

<div class="card">

    <!-- ── Left: branding ── -->
    <div class="left">

        <div class="logo-wrap">
            <svg viewBox="0 0 690 270" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="vRide logo">
                <defs>
                    <linearGradient id="bodyGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%"   stop-color="#1a9fd4"/>
                        <stop offset="100%" stop-color="#0b2d9e"/>
                    </linearGradient>
                    <linearGradient id="glassGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%"   stop-color="#7ee8ff" stop-opacity="0.7"/>
                        <stop offset="100%" stop-color="#2a9fc8" stop-opacity="0.4"/>
                    </linearGradient>
                    <linearGradient id="groundGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%"   stop-color="#00eeff" stop-opacity="0.18"/>
                        <stop offset="100%" stop-color="#00eeff" stop-opacity="0"/>
                    </linearGradient>
                </defs>

                <!-- ground glow + shadow -->
                <ellipse cx="270" cy="218" rx="180" ry="14" fill="url(#groundGrad)"/>
                <ellipse cx="255" cy="218" rx="148" ry="8"  fill="#000" opacity="0.35"/>

                <!-- car body -->
                <path d="M118 185 L118 165 Q118 158 124 155 L162 148
                          Q178 130 210 122 L295 118
                          Q325 118 345 128 L375 148 L388 150
                          Q396 152 398 160 L398 185 Z"
                      fill="url(#bodyGrad)" stroke="#1ab8e0" stroke-width="1.2"/>
                <path d="M175 148 Q200 128 245 121 L295 118 Q318 118 338 127 L365 148 Z"
                      fill="#1a9fd4" opacity="0.35"/>

                <!-- windshields -->
                <path d="M222 122 L207 148 L295 148 L295 120 Z"
                      fill="url(#glassGrad)" stroke="#7ee8ff" stroke-width="0.8" opacity="0.85"/>
                <path d="M295 148 L295 120 L330 120 L348 148 Z"
                      fill="url(#glassGrad)" stroke="#7ee8ff" stroke-width="0.8" opacity="0.75"/>

                <!-- underbody + lights -->
                <rect x="118" y="185" width="280" height="14" rx="3" fill="#0b2d9e"/>
                <rect x="113" y="182" width="8"   height="18" rx="2" fill="#00eeff" opacity="0.9"/>
                <rect x="390" y="182" width="8"   height="12" rx="2" fill="#ff4444" opacity="0.85"/>

                <!-- wheels -->
                <circle cx="163" cy="200" r="17" fill="#0d1f38" stroke="#1ab8e0" stroke-width="1.5"/>
                <circle cx="163" cy="200" r="10" fill="#1a2b3c" stroke="#1ab8e0" stroke-width="1"/>
                <circle cx="163" cy="200" r="4"  fill="#00eeff" opacity="0.7"/>

                <circle cx="352" cy="200" r="17" fill="#0d1f38" stroke="#1ab8e0" stroke-width="1.5"/>
                <circle cx="352" cy="200" r="10" fill="#1a2b3c" stroke="#1ab8e0" stroke-width="1"/>
                <circle cx="352" cy="200" r="4"  fill="#00eeff" opacity="0.7"/>

                <!-- antenna -->
                <circle cx="310" cy="116" r="4"   fill="#00eeff"/>
                <line   x1="310" y1="116" x2="310" y2="106" stroke="#00eeff" stroke-width="1.5" opacity="0.7"/>
                <circle cx="310" cy="104" r="2.5" fill="#00eeff" opacity="0.5"/>

                <!-- V2V signal waves -->
                <path d="M430 148 Q448 128 430 108" stroke="#00eeff" stroke-width="2.2" fill="none" stroke-linecap="round"/>
                <path d="M450 158 Q477 128 450 98"  stroke="#00eeff" stroke-width="2"   fill="none" stroke-linecap="round" opacity="0.7"/>
                <path d="M470 168 Q506 128 470 88"  stroke="#00eeff" stroke-width="1.8" fill="none" stroke-linecap="round" opacity="0.45"/>

                <!-- mesh nodes -->
                <circle cx="440" cy="128" r="3.5" fill="#00eeff" opacity="0.9"/>
                <circle cx="464" cy="128" r="3"   fill="#00eeff" opacity="0.65"/>
                <circle cx="488" cy="128" r="2.5" fill="#00eeff" opacity="0.4"/>

                <line x1="440" y1="128" x2="464" y2="128" stroke="#00eeff" stroke-width="1" stroke-dasharray="4 3" opacity="0.45"/>
                <line x1="464" y1="128" x2="488" y2="128" stroke="#00eeff" stroke-width="1" stroke-dasharray="4 3" opacity="0.3"/>

                <!-- brand name -->
                <text x="490" y="195" font-family="Poppins,sans-serif" font-weight="800" font-size="52"
                      fill="white" opacity="0.95" letter-spacing="-1">vRide</text>
                <text x="491" y="218" font-family="Poppins,sans-serif" font-weight="400" font-size="13"
                      fill="#00eeff" letter-spacing="3">VANET POWERED</text>
            </svg>
        </div>

        <div class="tagline">
            <h2>Smarter rides,<br>connected roads</h2>
            <p>Join a network of vehicles communicating in real time for safer, faster journeys.</p>
        </div>

        <div class="pills">
            <span class="pill">V2V Technology</span>
            <span class="pill">Real-time routing</span>
            <span class="pill">Secure</span>
        </div>

    </div><!-- /left -->

    <!-- ── Right: form ── -->
    <div class="right">

        <div class="form-header">
            <h3>Create your account</h3>
            <p>Start riding smarter in minutes</p>
        </div>

        <form action="insertdata.php" method="post" novalidate>

            <div class="row">
                <div class="field">
                    <label for="fname">First name</label>
                    <input type="text" id="fname" name="fname" placeholder="Ahmad" required autocomplete="given-name">
                </div>
                <div class="field">
                    <label for="lname">Last name</label>
                    <input type="text" id="lname" name="lname" placeholder="Al-Rashid" required autocomplete="family-name">
                </div>
            </div>

            <div class="field">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email">
            </div>

            <div class="field">
                <label for="pwd">Password</label>
                <input type="password" id="pwd" name="pwd" placeholder="Min. 8 characters" required autocomplete="new-password" minlength="8">
            </div>

            <div class="field">
                <label for="pwd2">Confirm password</label>
                <input type="password" id="pwd2" name="pwd2" placeholder="Repeat your password" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn" name="send" value="sign_up">
                Create account &rarr;
            </button>

        </form>

        <div class="divider"><span>already have an account?</span></div>
        <p class="login-link"><a href="login.php">Log in to vRide</a></p>

    </div><!-- /right -->

</div><!-- /card -->

<script>
    /* Auto-dismiss alert after 2.5 s */
    const alertBox = document.getElementById('alertBox');
    if (alertBox) {
        setTimeout(() => {
            alertBox.classList.add('hide');
            setTimeout(() => alertBox.remove(), 350);
        }, 2500);
    }

    /* Client-side password match check */
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function (e) {
            const pwd  = document.getElementById('pwd').value;
            const pwd2 = document.getElementById('pwd2').value;
            if (pwd !== pwd2) {
                e.preventDefault();
                document.getElementById('pwd2').style.borderColor = 'rgba(220,53,69,0.7)';
                document.getElementById('pwd2').focus();
            }
        });
    }
</script>

</body>
</html>
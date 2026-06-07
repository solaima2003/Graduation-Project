<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vOrder — Smart Delivery</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        /* ── Index-page overrides & extras ── */
        body {
            padding-top: 72px;
            padding-bottom: 0;
            overflow-x: hidden;
        }

        /* ── GPS Hero ── */
        .delivery-hero {
            background: linear-gradient(135deg, rgba(15,23,42,0.92) 0%, rgba(44,71,102,0.88) 100%),
                        url('dana/pexels-aleksandr-sochnev-2149104692-30463342.jpg') center/cover no-repeat;
            min-height: 460px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(0,238,255,0.1);
            position: relative;
            overflow: hidden;
        }
        .delivery-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 70% 60% at 80% 50%, rgba(0,212,255,0.07), transparent);
            pointer-events: none;
        }

        .gps-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #00eeff, #0b2d9e);
            color: #fff;
            border: none;
            padding: 14px 36px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            box-shadow: 0 4px 24px rgba(0,238,255,0.3);
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
        }
        .gps-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0,238,255,0.45);
        }

        #status-msg {
            font-size: 0.88rem;
            color: rgba(0,238,255,0.75);
            min-height: 20px;
            margin-top: 12px;
            font-family: 'Poppins', sans-serif;
        }

        /* ── Map ── */
        #map {
            height: 260px;
            width: 100%;
            border-radius: 0;
            border-top: 1px solid rgba(0,238,255,0.12);
            border-bottom: 1px solid rgba(0,238,255,0.12);
            display: none;
        }

        /* ── App content ── */
        #app-content { display: none; }

        .app-wrapper {
            background: #1e3450;
            min-height: 100vh;
        }

        /* ── Category strip ── */
        .cats-strip {
            background: rgba(15,23,42,0.7);
            border-bottom: 1px solid rgba(0,238,255,0.1);
            padding: 14px 0;
            position: sticky;
            top: 72px;
            z-index: 100;
            backdrop-filter: blur(12px);
        }
        .cats-inner {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding: 0 16px;
            scrollbar-width: none;
        }
        .cats-inner::-webkit-scrollbar { display: none; }

        .cat-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 18px;
            border-radius: 50px;
            border: 1px solid rgba(0,238,255,0.15);
            background: rgba(255,255,255,0.04);
            color: rgba(255,255,255,0.7);
            font-size: 0.82rem;
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.25s ease;
            flex-shrink: 0;
        }
        .cat-pill .cat-emoji { font-size: 1rem; }
        .cat-pill:hover {
            border-color: rgba(0,238,255,0.35);
            background: rgba(0,238,255,0.06);
            color: #fff;
        }
        .cat-pill.active {
            background: linear-gradient(135deg, rgba(0,238,255,0.18), rgba(11,45,158,0.25));
            border-color: rgba(0,238,255,0.5);
            color: #00eeff;
            font-weight: 600;
            box-shadow: 0 2px 12px rgba(0,238,255,0.2);
        }

        /* ── Shops grid ── */
        .shops-section {
            padding: 28px 0 200px;
        }

        .section-eyebrow {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #00eeff;
            margin-bottom: 6px;
        }
        .section-heading {
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
        }

        /* ── Shop card ── */
        .shop-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(0,238,255,0.1);
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            height: 100%;
        }
        .shop-card:hover {
            border-color: rgba(0,238,255,0.3);
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.3);
            background: rgba(0,238,255,0.05);
        }
        .shop-thumb {
            width: 100%;
            height: 160px;
            object-fit: cover;
            display: block;
        }
        .shop-body { padding: 14px 16px; }
        .shop-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 4px;
        }
        .shop-tags {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.45);
            margin-bottom: 8px;
        }
        .shop-rating {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(0,238,255,0.1);
            border: 1px solid rgba(0,238,255,0.2);
            color: #00eeff;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 50px;
        }

        /* ── Product list ── */
        .prod-list {
            display: none;
            border-top: 1px solid rgba(0,238,255,0.1);
            background: rgba(0,0,0,0.2);
        }
        .prod-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 0.85rem;
            color: rgba(255,255,255,0.8);
        }
        .prod-row:last-child { border-bottom: none; }
        .prod-price { color: #00eeff; font-weight: 600; font-size: 0.8rem; }
        .btn-add {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00eeff, #0b2d9e);
            border: none; color: #fff;
            font-size: 1.1rem; line-height: 1;
            cursor: pointer;
            flex-shrink: 0;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex; align-items: center; justify-content: center;
        }
        .btn-add:hover {
            transform: scale(1.15);
            box-shadow: 0 3px 10px rgba(0,238,255,0.4);
        }

        /* ── Cart bottom sheet ── */
        .cart-sheet {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: rgba(10,18,35,0.97);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(0,238,255,0.2);
            border-radius: 24px 24px 0 0;
            box-shadow: 0 -8px 40px rgba(0,0,0,0.4);
            z-index: 1000;
            display: none;
            padding: 20px 20px 28px;
            max-width: 100%;
        }
        .cart-handle {
            width: 40px; height: 4px;
            background: rgba(0,238,255,0.3);
            border-radius: 2px;
            margin: 0 auto 16px;
        }
        .cart-title {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        #cart-items {
            max-height: 90px;
            overflow-y: auto;
            margin-bottom: 10px;
            scrollbar-width: none;
        }
        #cart-items::-webkit-scrollbar { display: none; }
        .cart-item-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.6);
            padding: 2px 0;
        }
        .cart-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-top: 1px solid rgba(0,238,255,0.1);
            margin-bottom: 14px;
        }
        .cart-total-label { color: rgba(255,255,255,0.6); font-size: 0.85rem; }
        .cart-total-val { color: #00eeff; font-size: 1.1rem; font-weight: 800; }

        .form-row { display: flex; gap: 10px; margin-bottom: 12px; }
        .cart-input {
            flex: 1;
            padding: 11px 16px;
            border-radius: 50px;
            border: 1px solid rgba(0,238,255,0.2);
            background: rgba(255,255,255,0.05);
            color: #fff;
            font-size: 0.85rem;
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: border-color 0.3s;
        }
        .cart-input::placeholder { color: rgba(255,255,255,0.3); }
        .cart-input:focus { border-color: rgba(0,238,255,0.5); }

        .confirm-btn {
            width: 100%;
            padding: 14px;
            border-radius: 50px;
            border: none;
            background: linear-gradient(90deg, #00eeff, #0b2d9e);
            color: #fff;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0,238,255,0.3);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .confirm-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(0,238,255,0.45);
        }

        /* ── Success overlay modal ── */
        .success-overlay {
            position: fixed;
            inset: 0;
            background: rgba(5,12,28,0.92);
            backdrop-filter: blur(12px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .success-overlay.show { display: flex; }
        .success-modal {
            background: linear-gradient(145deg, rgba(15,23,42,0.98), rgba(30,52,80,0.98));
            border: 1px solid rgba(0,238,255,0.25);
            border-radius: 24px;
            padding: 36px 28px;
            max-width: 360px;
            width: 100%;
            text-align: center;
            animation: modalSlideUp 0.4s ease;
        }
        @keyframes modalSlideUp {
            from { opacity:0; transform: translateY(30px) scale(0.96); }
            to   { opacity:1; transform: translateY(0) scale(1); }
        }
        .success-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, rgba(0,238,255,0.15), rgba(11,45,158,0.25));
            border: 2px solid rgba(0,238,255,0.4);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
        }
        .success-title {
            font-size: 1.3rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 6px;
        }
        .success-sub {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.55);
            margin-bottom: 24px;
        }
        .code-box {
            background: rgba(0,238,255,0.08);
            border: 1px solid rgba(0,238,255,0.3);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 20px;
        }
        .code-label {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(0,238,255,0.7);
            margin-bottom: 8px;
        }
        .code-digits {
            font-size: 2.2rem;
            font-weight: 800;
            color: #00eeff;
            letter-spacing: 6px;
        }
        .code-hint {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.4);
            margin-top: 8px;
        }
        .driver-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(0,238,255,0.15);
            border-radius: 50px;
            padding: 8px 16px;
            font-size: 0.82rem;
            color: rgba(255,255,255,0.7);
            margin-bottom: 20px;
        }
        .driver-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #2ecc71;
            flex-shrink: 0;
        }
        .ok-btn {
            width: 100%;
            padding: 13px;
            border-radius: 50px;
            border: none;
            background: linear-gradient(90deg, #00eeff, #0b2d9e);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .ok-btn:hover { opacity: 0.9; transform: translateY(-1px); }

        /* Responsive */
        @media (max-width: 576px) {
            .delivery-hero { min-height: 320px; }
            .gps-btn { padding: 12px 26px; font-size: 0.9rem; }
            .form-row { flex-direction: column; }
        }
    </style>
</head>
<body>

<!-- ═══ NAVBAR (same as main.php) ═══ -->
<nav class="navbar navbar-expand-lg fixed-top custom-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="main.php">
            <img src="favicon.svg" width="38" height="38"
                style="border-radius:10px; background:none; margin-right:-6px; margin-bottom:6px;"
                alt="vRide">
            <span class="brand-text">Ride</span>
        </a>
        <button class="navbar-toggler custom-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="toggler-line"></span>
            <span class="toggler-line"></span>
            <span class="toggler-line"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="main.php">
                        <i class="fas fa-home nav-icon"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="learn_more.php">
                        <i class="fas fa-info-circle nav-icon"></i>Learn More
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="book_trip.php">
                        <i class="fas fa-route nav-icon"></i>Book Trip
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="fas fa-motorcycle nav-icon"></i>Delivery
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="job.php">
                        <i class="fas fa-car nav-icon"></i>Drive
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle account-btn" href="#"
                       role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle nav-icon"></i>Account
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="my_account.php"><i class="fas fa-user"></i> My Account</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ═══ HERO ═══ -->
<section class="delivery-hero">
    <div class="container">
        <div class="row align-items-center gy-4">

            <!-- Left: text + stats + button -->
            <div class="col-lg-6">
                <div class="hero-tag" style="margin-bottom:1.2rem;">
                    <i class="fas fa-motorcycle"></i>
                    <span>Smart Delivery — vOrder</span>
                </div>

                <h1 class="hero-title" style="margin-bottom:1.2rem;">
                    <span class="title-line-1" style="font-size:clamp(1.4rem,3.5vw,2.8rem);">Order Anything,</span>
                    <span class="title-line-2" style="font-size:clamp(1.4rem,3.5vw,2.8rem);">Delivered Fast,</span>
                    <span class="title-line-3" style="font-size:clamp(1.4rem,3.5vw,2.8rem);">Track in Real Time.</span>
                </h1>

                <p style="color:rgba(255,255,255,0.55); font-size:0.88rem; margin-bottom:1.4rem; max-width:420px;">
                    Share your GPS location and we'll match you with the nearest available driver instantly.
                </p>

                <!-- Stats row — same pattern as main.php hero-stats -->
                <div class="hero-stats" style="margin-bottom:1.6rem;">
                    <div class="stat-item">
                        <span class="stat-number">2<span style="font-size:1rem;font-weight:600;">min</span></span>
                        <span class="stat-label">Avg Pickup</span>
                    </div>
                    <div class="stat-divider">|</div>
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Available</span>
                    </div>
                    <div class="stat-divider">|</div>
                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Tracked</span>
                    </div>
                </div>

                <button class="gps-btn" onclick="activateGPS()">
                    <i class="fas fa-map-marker-alt"></i>
                    Share My Location
                </button>
                <p id="status-msg"></p>
            </div>

            <!-- Right: delivery illustration SVG -->
            <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center">
                <svg viewBox="0 0 420 320" xmlns="http://www.w3.org/2000/svg"
                     style="width:100%;max-width:420px;filter:drop-shadow(0 20px 40px rgba(0,212,255,0.12));">
                    <defs>
                        <linearGradient id="gCyan" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#00eeff" stop-opacity="0.9"/>
                            <stop offset="100%" stop-color="#0b2d9e" stop-opacity="0.9"/>
                        </linearGradient>
                        <linearGradient id="gDark" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#1e3a5f"/>
                            <stop offset="100%" stop-color="#0f1e35"/>
                        </linearGradient>
                        <linearGradient id="gBox" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#00eeff" stop-opacity="0.25"/>
                            <stop offset="100%" stop-color="#0b2d9e" stop-opacity="0.35"/>
                        </linearGradient>
                    </defs>

                    <!-- Road / ground -->
                    <ellipse cx="210" cy="295" rx="170" ry="14" fill="rgba(0,212,255,0.06)" />
                    <rect x="40" y="282" width="340" height="6" rx="3" fill="rgba(0,212,255,0.12)"/>
                    <!-- Road dashes -->
                    <rect x="80"  y="284" width="30" height="2" rx="1" fill="rgba(0,238,255,0.3)"/>
                    <rect x="130" y="284" width="30" height="2" rx="1" fill="rgba(0,238,255,0.3)"/>
                    <rect x="180" y="284" width="30" height="2" rx="1" fill="rgba(0,238,255,0.3)"/>
                    <rect x="230" y="284" width="30" height="2" rx="1" fill="rgba(0,238,255,0.3)"/>
                    <rect x="280" y="284" width="30" height="2" rx="1" fill="rgba(0,238,255,0.3)"/>

                    <!-- ── MOTORCYCLE BODY ── -->
                    <!-- Rear wheel -->
                    <circle cx="130" cy="258" r="30" fill="none" stroke="rgba(0,238,255,0.25)" stroke-width="8"/>
                    <circle cx="130" cy="258" r="22" fill="url(#gDark)" stroke="rgba(0,238,255,0.4)" stroke-width="2"/>
                    <circle cx="130" cy="258" r="6"  fill="url(#gCyan)"/>
                    <!-- Spokes rear -->
                    <line x1="130" y1="236" x2="130" y2="248" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="130" y1="268" x2="130" y2="280" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="108" y1="258" x2="120" y2="258" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="140" y1="258" x2="152" y2="258" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="114" y1="242" x2="122" y2="250" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="138" y1="266" x2="146" y2="274" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>

                    <!-- Front wheel -->
                    <circle cx="295" cy="258" r="30" fill="none" stroke="rgba(0,238,255,0.25)" stroke-width="8"/>
                    <circle cx="295" cy="258" r="22" fill="url(#gDark)" stroke="rgba(0,238,255,0.4)" stroke-width="2"/>
                    <circle cx="295" cy="258" r="6"  fill="url(#gCyan)"/>
                    <!-- Spokes front -->
                    <line x1="295" y1="236" x2="295" y2="248" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="295" y1="268" x2="295" y2="280" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="273" y1="258" x2="285" y2="258" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="305" y1="258" x2="317" y2="258" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="279" y1="242" x2="287" y2="250" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <line x1="303" y1="266" x2="311" y2="274" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>

                    <!-- Chassis / frame -->
                    <polygon points="155,228 265,220 290,240 270,252 155,252" fill="url(#gDark)" stroke="rgba(0,238,255,0.3)" stroke-width="1.5"/>
                    <!-- Fuel tank -->
                    <ellipse cx="218" cy="228" rx="46" ry="14" fill="#112240" stroke="rgba(0,238,255,0.4)" stroke-width="1.5"/>
                    <!-- Seat -->
                    <rect x="150" y="218" width="70" height="12" rx="6" fill="#0a1628" stroke="rgba(0,238,255,0.25)" stroke-width="1"/>
                    <!-- Engine block -->
                    <rect x="180" y="238" width="50" height="20" rx="4" fill="#0d1f3c" stroke="rgba(0,238,255,0.3)" stroke-width="1"/>
                    <!-- Exhaust -->
                    <path d="M180 255 Q160 262 145 258" fill="none" stroke="rgba(0,238,255,0.4)" stroke-width="3" stroke-linecap="round"/>
                    <!-- Headlight -->
                    <ellipse cx="288" cy="232" rx="10" ry="7" fill="url(#gCyan)" opacity="0.85"/>
                    <ellipse cx="290" cy="232" rx="4"  ry="3" fill="#fff" opacity="0.6"/>
                    <!-- Headlight beam -->
                    <path d="M298 228 L330 218 M298 232 L332 232 M298 236 L330 246" stroke="rgba(0,238,255,0.2)" stroke-width="1.5" stroke-linecap="round"/>
                    <!-- Handlebar -->
                    <line x1="278" y1="218" x2="300" y2="210" stroke="rgba(0,238,255,0.5)" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="300" cy="210" r="4" fill="url(#gCyan)"/>
                    <!-- Fork -->
                    <line x1="290" y1="228" x2="295" y2="258" stroke="rgba(0,238,255,0.4)" stroke-width="2.5"/>

                    <!-- ── DELIVERY BOX on rear ── -->
                    <rect x="88" y="188" width="60" height="48" rx="6" fill="url(#gBox)" stroke="rgba(0,238,255,0.5)" stroke-width="1.5"/>
                    <!-- Box lid line -->
                    <line x1="88" y1="204" x2="148" y2="204" stroke="rgba(0,238,255,0.4)" stroke-width="1.5"/>
                    <!-- Box strap -->
                    <line x1="118" y1="188" x2="118" y2="236" stroke="rgba(0,238,255,0.35)" stroke-width="1.5"/>
                    <!-- BeeOrder label on box -->
                    <rect x="94" y="208" width="48" height="20" rx="3" fill="rgba(0,238,255,0.1)"/>
                    <text x="118" y="221" text-anchor="middle" fill="#00eeff" font-family="Poppins,sans-serif" font-size="7" font-weight="700" letter-spacing="0.5">BEEORDER</text>
                    <!-- Bee icon on box -->
                    <circle cx="118" cy="198" r="5" fill="rgba(0,238,255,0.2)" stroke="rgba(0,238,255,0.5)" stroke-width="1"/>
                    <text x="118" y="201" text-anchor="middle" fill="#00eeff" font-family="sans-serif" font-size="6">🐝</text>

                    <!-- ── RIDER ── -->
                    <!-- Body/jacket -->
                    <ellipse cx="210" cy="220" rx="18" ry="24" fill="#0d1f3c" stroke="rgba(0,238,255,0.3)" stroke-width="1.5"/>
                    <!-- Jacket highlight -->
                    <path d="M196 212 Q210 205 224 212" fill="none" stroke="rgba(0,238,255,0.25)" stroke-width="1.5"/>
                    <!-- Helmet -->
                    <ellipse cx="210" cy="196" rx="18" ry="16" fill="#112240" stroke="rgba(0,238,255,0.5)" stroke-width="2"/>
                    <!-- Visor -->
                    <path d="M196 196 Q210 188 224 196 Q222 204 198 204 Z" fill="url(#gCyan)" opacity="0.7"/>
                    <!-- Helmet stripe -->
                    <path d="M194 194 Q210 184 226 194" fill="none" stroke="rgba(0,238,255,0.6)" stroke-width="1.5"/>
                    <!-- Arms -->
                    <line x1="224" y1="218" x2="252" y2="224" stroke="rgba(0,238,255,0.3)" stroke-width="6" stroke-linecap="round"/>
                    <line x1="252" y1="224" x2="278" y2="218" stroke="rgba(0,238,255,0.3)" stroke-width="4" stroke-linecap="round"/>
                    <!-- Gloves -->
                    <circle cx="279" cy="217" r="5" fill="#0d1f3c" stroke="rgba(0,238,255,0.4)" stroke-width="1.5"/>

                    <!-- ── FLOATING ELEMENTS ── -->
                    <!-- Location pin -->
                    <g transform="translate(320, 100)">
                        <circle cx="0" cy="0" r="18" fill="rgba(0,238,255,0.1)" stroke="rgba(0,238,255,0.3)" stroke-width="1.5"/>
                        <path d="M0 -10 C-7 -10 -12 -5 -12 1 C-12 8 0 18 0 18 C0 18 12 8 12 1 C12 -5 7 -10 0 -10Z" fill="url(#gCyan)" opacity="0.85"/>
                        <circle cx="0" cy="1" r="4" fill="#fff" opacity="0.8"/>
                    </g>
                    <!-- Ping rings around pin -->
                    <circle cx="320" cy="100" r="26" fill="none" stroke="rgba(0,238,255,0.15)" stroke-width="1">
                        <animate attributeName="r" values="18;34" dur="2s" repeatCount="indefinite"/>
                        <animate attributeName="opacity" values="0.4;0" dur="2s" repeatCount="indefinite"/>
                    </circle>
                    <circle cx="320" cy="100" r="26" fill="none" stroke="rgba(0,238,255,0.1)" stroke-width="1">
                        <animate attributeName="r" values="18;44" dur="2s" begin="0.6s" repeatCount="indefinite"/>
                        <animate attributeName="opacity" values="0.3;0" dur="2s" begin="0.6s" repeatCount="indefinite"/>
                    </circle>

                    <!-- Speed lines (motion blur effect) -->
                    <line x1="42" y1="245" x2="72"  y2="245" stroke="rgba(0,238,255,0.18)" stroke-width="1.5" stroke-linecap="round"/>
                    <line x1="30" y1="252" x2="68"  y2="252" stroke="rgba(0,238,255,0.12)" stroke-width="1"   stroke-linecap="round"/>
                    <line x1="50" y1="238" x2="74"  y2="238" stroke="rgba(0,238,255,0.10)" stroke-width="1"   stroke-linecap="round"/>

                    <!-- Small floating package top-left -->
                    <g transform="translate(58,130)" opacity="0.7">
                        <rect x="-14" y="-12" width="28" height="24" rx="4" fill="url(#gBox)" stroke="rgba(0,238,255,0.4)" stroke-width="1.2"/>
                        <line x1="-14" y1="-3" x2="14" y2="-3" stroke="rgba(0,238,255,0.3)" stroke-width="1"/>
                        <line x1="0" y1="-12" x2="0" y2="12" stroke="rgba(0,238,255,0.3)" stroke-width="1"/>
                        <animate attributeName="opacity" values="0.7;1;0.7" dur="3s" repeatCount="indefinite"/>
                    </g>

                    <!-- Dotted route path -->
                    <path d="M118 130 Q200 90 320 100" fill="none" stroke="rgba(0,238,255,0.2)" stroke-width="1.5" stroke-dasharray="5,5"/>
                </svg>
            </div>

        </div>
    </div>
</section>

<!-- ═══ MAP ═══ -->
<div id="map"></div>

<!-- ═══ APP CONTENT ═══ -->
<div id="app-content">
    <div class="app-wrapper">

        <!-- Category strip -->
        <div class="cats-strip">
            <div class="cats-inner" id="cats-nav"></div>
        </div>

        <!-- Shops -->
        <section class="shops-section">
            <div class="container">
                <div id="shops-header" style="margin-bottom:20px;">
                    <p class="section-eyebrow">Browse</p>
                    <h2 class="section-heading" id="section-cat-title">Restaurants</h2>
                </div>
                <div class="row g-3" id="shops-container"></div>
            </div>
        </section>

    </div>
</div>

<!-- ═══ CART BOTTOM SHEET ═══ -->
<div id="cart-section" class="cart-sheet">
    <div class="cart-handle"></div>
    <div class="cart-title">
        <i class="fas fa-shopping-basket" style="color:#00eeff;"></i>
        Your Order
    </div>
    <div id="cart-items"></div>
    <div class="cart-total-row">
        <span class="cart-total-label">Total</span>
        <span class="cart-total-val"><span id="total-val">0</span> S.P</span>
    </div>
    <div class="form-row">
        <input class="cart-input" type="text" id="user-name" placeholder="Full name">
        <input class="cart-input" type="tel" id="user-phone" placeholder="Phone number">
    </div>
    <button class="confirm-btn" onclick="finalSubmit()">
        <i class="fas fa-check-circle"></i>
        Confirm Order
    </button>
</div>

<!-- ═══ SUCCESS MODAL ═══ -->
<div id="success-overlay" class="success-overlay">
    <div class="success-modal">
        <div class="success-icon">✅</div>
        <h2 class="success-title">Order Confirmed!</h2>
        <p class="success-sub">Your driver is on the way.</p>
        <div class="driver-chip">
            <span class="driver-dot"></span>
            <span id="modal-driver-name">Driver</span>
            <span style="color:rgba(255,255,255,0.35);">· En route</span>
        </div>
        <div class="code-box">
            <p class="code-label">Delivery Verification Code</p>
            <div class="code-digits" id="modal-code">——</div>
            <p class="code-hint">Show this code to your driver to complete delivery</p>
        </div>
        <button class="ok-btn" onclick="closeSuccessModal()">
            <i class="fas fa-map-marker-alt"></i> Track on Map
        </button>
    </div>
</div>

<!-- ═══════════════════ FOOTER ═══════════════════ -->
<footer class="custom-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="footer-section">
                    <div class="footer-brand mb-3">
                        <a class="navbar-brand d-flex align-items-center" href="main.php">
                            <img src="favicon.svg" width="38" height="38" 
                                style="border-radius:10px; background:none; margin-right:-6px; margin-bottom:6px;" 
                                alt="vRide">
                            <span class="brand-text">Ride</span>
                        </a>
                    </div>
                    <p class="footer-text">Premium smart transportation powered by VANET technology. Your safety and comfort, always first.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-section">
                    <h5 class="footer-title">Authors</h5>
                    <p class="footer-text">
                        Solaima Ismander<br>
                        Dana Hassek<br>
                        Yara Nibhan<br>
                        Randh Abd-Alhadi<br>
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-section">
                    <h5 class="footer-title">Contact Us</h5>
                    <p class="footer-text">
                        <a href="mailto:uber@email.com" class="footer-link">
                            <i class="fas fa-envelope me-2"></i>vride@email.com
                        </a>
                    </p>
                    <div class="social-icons">
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-section">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="main.php" class="footer-link"><i class="fas fa-home me-2"></i>Home</a></li>
                        <li><a href="learn_more.php" class="footer-link"><i class="fas fa-info-circle me-2"></i>Learn More</a></li>
                        <li><a href="book_trip.php" class="footer-link"><i class="fas fa-route me-2"></i>Book Trip</a></li>
                        <li><a href="job.php" class="footer-link"><i class="fas fa-car me-2"></i>Drive with Us</a></li>
                        <li><a href="index.php" class="footer-link"><i class="fas fa-motorcycle me-2"></i>Delivery</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="text-center">
            <p class="footer-copyright">&copy; 2026 vRide. All Rights Reserved. · Powered by VANET</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
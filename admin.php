<?php
    include("connection.php");
    session_start();
    if (isset($_SESSION['id']) && $_SESSION['admin']) {
        // Admin is logged in, show the dashboard
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — Admin Dashboard</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        .admin-hero {
            background: linear-gradient(135deg, rgba(31, 41, 58, 0.95), rgba(44, 71, 102, 0.95));
            min-height: 60vh;
            display: flex;
            align-items: center;
            position: relative;
            margin-top: 80px;
        }

        .admin-dashboard-section {
            padding: 80px 0;
            background-color: #2c4766;
        }

        .dashboard-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
            border: white solid 5px;
        }

        .dashboard-card:hover {
            transform: translateY(-10px);
            border: #00bcd4 solid 5px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.15);
        }

        .dashboard-card .card-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            color: white;
        }

        .dashboard-card h3 {
            color: #1f293a;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .dashboard-card p {
            color: #666;
            font-family: 'Poppins', sans-serif;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .dashboard-btn {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-family: 'Poppins', sans-serif;
        }

        .dashboard-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 188, 212, 0.3);
            color: white;
            text-decoration: none;
        }

        .stats-section {
            padding: 60px 0;
            background: #1f293a;
        }

        .stat-card {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }


        .stat-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: #00bcd4;
            display: block;
            margin-bottom: 10px;
        }

        .stat-label {
            font-family: 'Poppins', sans-serif;
            color: rgba(255,255,255,0.9);
            font-size: 1rem;
            font-weight: 500;
        }

        .hero-content-admin h1 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            color: white;
            font-size: 3.5rem;
            margin-bottom: 20px;
        }

        .hero-content-admin p {
            font-family: 'Poppins', sans-serif;
            color: rgba(255,255,255,0.9);
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .admin-welcome {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 40px;
            text-align: center;
        }

        .admin-welcome h2 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .admin-welcome p {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .hero-content-admin h1 {
                font-size: 2.5rem;
            }
            
            .dashboard-card {
                padding: 30px 20px;
                margin-bottom: 30px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <!-- ═══════════════════ NAVBAR ═══════════════════ -->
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
                    <a class="nav-link active" href="main.php">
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
                    <a class="nav-link" href="index.php">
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
                        <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>
                        <li><a class="dropdown-item" href="admin.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <!-- Hero Section -->
    <section class="admin-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content-admin">
                        <h1>Admin Dashboard</h1>
                        <p>
                            <i class="fas fa-shield-alt pulse-icon me-2"></i>
                            Manage your platform with complete control and oversight
                        </p>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <span class="stat-number">Total</span>
                                <span class="stat-label">Control</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">Real-time</span>
                                <span class="stat-label">Data</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">Secure</span>
                                <span class="stat-label">Access</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Welcome Section -->
    <section class="admin-dashboard-section">
        <div class="container">
            <div class="admin-welcome">
                <h2>
                    <i class="fas fa-user-shield me-3"></i>
                    Welcome, Administrator!
                </h2>
                <p>Your dashboard is ready. Manage and monitor with ease.</p>
            </div>

            <!-- Dashboard Cards -->
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Users Management</h3>
                        <p>View and manage all registered users in the system. Monitor user activity and manage accounts.</p>
                        <a href="user_table.php" class="dashboard-btn">
                            <i class="fas fa-eye me-2"></i>
                            View Details
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <h3>Passengers</h3>
                        <p>Monitor passenger data, trip history, and manage passenger-related issues and requests.</p>
                        <a href="passenger_table.php" class="dashboard-btn">
                            <i class="fas fa-chart-line me-2"></i>
                            View Details
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card">
                        <div class="card-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <h3>Drivers</h3>
                        <p>Manage driver profiles, verify documents, monitor performance, and handle driver applications.</p>
                        <a href="driver_table.php" class="dashboard-btn">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            View Details
                        </a>
                    </div>
                </div>

                <!-- Emergency Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card" style="border:2px solid #ef4444;">
                        <div class="card-icon" style="background:linear-gradient(135deg,#ef4444,#dc2626);">
                            <i class="fas fa-ambulance"></i>
                        </div>
                        <h3>Accident & Emergency</h3>
                        <p>Monitor driver emergency status, track nearby hospitals, and simulate accident alerts in real time.</p>
                        <a href="accident_emergency.php" class="dashboard-btn" style="background:linear-gradient(135deg,#ef4444,#dc2626);">
                            <i class="fas fa-ambulance me-2"></i>
                            View Emergency
                        </a>
                    </div>
                </div>

                <!-- Delivery Orders Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card" style="border: 2px solid #00eeff;">
                        <div class="card-icon" style="background: linear-gradient(135deg, #00eeff, #0b5fcf);">
                            <i class="fas fa-motorcycle"></i>
                        </div>
                        <h3>Delivery Orders</h3>
                        <p>Monitor and manage all vOrder delivery requests, track order status, assign drivers, and view delivery history.</p>
                        <?php
                        // Quick live badge from orders table
                        try {
                            $dConn = new mysqli("localhost","root","","bee_order");
                            $dConn->set_charset("utf8mb4");
                            $pendingCount = 0;
                            $r = $dConn->query("SELECT COUNT(*) AS cnt FROM orders WHERE order_status = 0");
                            if ($r) $pendingCount = (int)$r->fetch_assoc()['cnt'];
                            $dConn->close();
                        } catch(Exception $ex) { $pendingCount = 0; }
                        ?>
                        <?php if ($pendingCount > 0): ?>
                        <div style="background:rgba(0,238,255,0.08); border:1px solid rgba(0,238,255,0.2); border-radius:10px; padding:10px 16px; margin-bottom:18px; display:flex; align-items:center; justify-content:center; gap:10px;">
                            <span style="width:8px;height:8px;border-radius:50%;background:#00eeff;display:inline-block;box-shadow:0 0 6px #00eeff;"></span>
                            <span style="font-family:'Poppins',sans-serif; font-size:0.82rem; color:#00eeff; font-weight:600;"><?= $pendingCount ?> pending order<?= $pendingCount > 1 ? 's' : '' ?></span>
                        </div>
                        <?php endif; ?>
                        <a href="delivery_table.php" class="dashboard-btn" style="background: linear-gradient(135deg, #00eeff, #0b5fcf);">
                            <i class="fas fa-clipboard-list me-2"></i>
                            View Orders
                        </a>
                    </div>
                </div>

                <!-- VANET Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="dashboard-card" style="border:2px solid #00bcd4">
                        <div class="card-icon" style="background:linear-gradient(135deg,#00bcd4,#004d80)">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <h3>VANET Network</h3>
                        <p>Monitor V2V communication network, vehicle positions, signal quality, and real-time simulation on Tartus map.</p>
                        <?php
                        // قراءة إحصائيات VANET من CSV
                        $vanet_stats = [];
                        $csv_path = __DIR__ . '/network_stats.csv';
                        if (file_exists($csv_path)) {
                            $f = fopen($csv_path, 'r');
                            fgetcsv($f);
                            while (($row = fgetcsv($f)) !== false) {
                                if (count($row) >= 2) $vanet_stats[trim($row[0])] = trim($row[1]);
                            }
                            fclose($f);
                        }
                        $total_v = $vanet_stats['total_vehicles'] ?? '—';
                        $total_l = $vanet_stats['total_v2v_links'] ?? '—';
                        $avg_d   = $vanet_stats['avg_delay_ms']    ?? '—';
                        ?>
                        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:8px; margin-bottom:20px">
                            <div style="background:#f0fbff; border-radius:10px; padding:10px; text-align:center">
                                <div style="font-size:1.3rem; font-weight:800; color:#00bcd4"><?= $total_v ?></div>
                                <div style="font-size:0.7rem; color:#666">Vehicles</div>
                            </div>
                            <div style="background:#f0fbff; border-radius:10px; padding:10px; text-align:center">
                                <div style="font-size:1.3rem; font-weight:800; color:#00bcd4"><?= $total_l ?></div>
                                <div style="font-size:0.7rem; color:#666">V2V Links</div>
                            </div>
                            <div style="background:#f0fbff; border-radius:10px; padding:10px; text-align:center">
                                <div style="font-size:1.3rem; font-weight:800; color:#00bcd4"><?= $avg_d ?><?= is_numeric($avg_d) ? 'ms' : '' ?></div>
                                <div style="font-size:0.7rem; color:#666">Avg Delay</div>
                            </div>
                        </div>
                        <a href="vanet_simulation.php" class="dashboard-btn" style="background:linear-gradient(135deg,#00bcd4,#004d80)">
                            <i class="fas fa-map me-2"></i>
                            Open VANET Map
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">System Monitoring</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Secure Access</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <span class="stat-number">Real-time</span>
                        <span class="stat-label">Data Updates</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card">
                        <span class="stat-number">Complete</span>
                        <span class="stat-label">Platform Control</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ═══════════ VANET LIVE STATS SECTION ═══════════ -->
    <?php
    $vanet_rows = [];
    $vanet_last = null;
    $vanet_csv  = __DIR__ . '/vanet_stats.csv';
    if (file_exists($vanet_csv)) {
        $fh = fopen($vanet_csv, 'r');
        fgetcsv($fh);
        while (($r = fgetcsv($fh)) !== false) {
            if (count($r) >= 6) {
                $vanet_rows[] = [
                    'time'            => trim($r[0]),
                    'active_vehicles' => trim($r[1]),
                    'avg_speed_kmh'   => trim($r[2]),
                    'pdr'             => trim($r[3]),
                    'avg_delay_ms'    => trim($r[4]),
                    'v2v_links'       => trim($r[5]),
                ];
            }
        }
        fclose($fh);
        $vanet_last = end($vanet_rows);
    }
    $vt   = json_encode(array_column($vanet_rows, 'time'));
    $vpdr = json_encode(array_column($vanet_rows, 'pdr'));
    $vdel = json_encode(array_column($vanet_rows, 'avg_delay_ms'));
    $vv2v = json_encode(array_column($vanet_rows, 'v2v_links'));
    ?>
    <section style="padding:60px 0; background:linear-gradient(180deg,#1a2540 0%,#1f293a 100%);">
        <div class="container">
            <div style="text-align:center; margin-bottom:40px;">
                <h2 style="font-family:'Orbitron',sans-serif; color:#00bcd4; font-size:2rem; font-weight:800;">
                    <i class="fas fa-satellite-dish me-3"></i>VANET Live Statistics
                </h2>
                <p style="color:rgba(255,255,255,0.6); font-family:'Poppins',sans-serif;">
                    Real-time V2V Network — Tartus, Syria
                    <?php if($vanet_last): ?>
                        &nbsp;|&nbsp; Last update: second <?= htmlspecialchars($vanet_last['time']) ?>
                    <?php endif; ?>
                </p>
            </div>

            <?php if (!$vanet_last): ?>
            <div style="background:rgba(255,193,7,0.15); border:1px solid #ffc107; border-radius:12px; padding:20px; text-align:center; color:#ffc107; font-family:'Poppins',sans-serif;">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>vanet_stats.csv not found.</strong>
                Run NS-3 first, then: <code>cp ~/ns-3.47/vanet_stats.csv /mnt/c/xampp/htdocs/uber/</code>
            </div>
            <?php else: ?>

            <!-- بطاقات -->
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:15px; margin-bottom:40px;">
                <div style="background:rgba(46,204,113,0.12); border:1px solid rgba(46,204,113,0.4); border-radius:15px; padding:22px; text-align:center;">
                    <div style="font-family:'Orbitron',sans-serif; font-size:1.8rem; font-weight:800; color:#2ecc71;"><?= number_format((float)$vanet_last['pdr']*100,1) ?>%</div>
                    <div style="color:rgba(255,255,255,0.7); font-family:'Poppins',sans-serif; font-size:0.85rem; margin-top:6px;"><i class="fas fa-wifi me-1"></i>PDR</div>
                </div>
                <div style="background:rgba(231,76,60,0.12); border:1px solid rgba(231,76,60,0.4); border-radius:15px; padding:22px; text-align:center;">
                    <div style="font-family:'Orbitron',sans-serif; font-size:1.8rem; font-weight:800; color:#e74c3c;"><?= number_format((float)$vanet_last['avg_delay_ms'],1) ?></div>
                    <div style="color:rgba(255,255,255,0.7); font-family:'Poppins',sans-serif; font-size:0.85rem; margin-top:6px;"><i class="fas fa-clock me-1"></i>Delay (ms)</div>
                </div>
                <div style="background:rgba(0,188,212,0.12); border:1px solid rgba(0,188,212,0.4); border-radius:15px; padding:22px; text-align:center;">
                    <div style="font-family:'Orbitron',sans-serif; font-size:1.8rem; font-weight:800; color:#00bcd4;"><?= htmlspecialchars($vanet_last['active_vehicles']) ?></div>
                    <div style="color:rgba(255,255,255,0.7); font-family:'Poppins',sans-serif; font-size:0.85rem; margin-top:6px;"><i class="fas fa-car me-1"></i>Vehicles</div>
                </div>
                <div style="background:rgba(243,156,18,0.12); border:1px solid rgba(243,156,18,0.4); border-radius:15px; padding:22px; text-align:center;">
                    <div style="font-family:'Orbitron',sans-serif; font-size:1.8rem; font-weight:800; color:#f39c12;"><?= htmlspecialchars($vanet_last['v2v_links']) ?></div>
                    <div style="color:rgba(255,255,255,0.7); font-family:'Poppins',sans-serif; font-size:0.85rem; margin-top:6px;"><i class="fas fa-project-diagram me-1"></i>V2V Links</div>
                </div>
                <div style="background:rgba(155,89,182,0.12); border:1px solid rgba(155,89,182,0.4); border-radius:15px; padding:22px; text-align:center;">
                    <div style="font-family:'Orbitron',sans-serif; font-size:1.8rem; font-weight:800; color:#9b59b6;"><?= number_format((float)$vanet_last['avg_speed_kmh'],1) ?></div>
                    <div style="color:rgba(255,255,255,0.7); font-family:'Poppins',sans-serif; font-size:0.85rem; margin-top:6px;"><i class="fas fa-tachometer-alt me-1"></i>Avg Speed km/h</div>
                </div>
            </div>

            <!-- Charts -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">
                <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:15px; padding:25px;">
                    <h5 style="color:#2ecc71; font-family:'Poppins',sans-serif; margin-bottom:15px;"><i class="fas fa-wifi me-2"></i>PDR Over Time</h5>
                    <canvas id="vanetPdrChart" height="130"></canvas>
                </div>
                <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:15px; padding:25px;">
                    <h5 style="color:#e74c3c; font-family:'Poppins',sans-serif; margin-bottom:15px;"><i class="fas fa-clock me-2"></i>Avg Delay (ms)</h5>
                    <canvas id="vanetDelayChart" height="130"></canvas>
                </div>
            </div>
            <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:15px; padding:25px;">
                <h5 style="color:#f39c12; font-family:'Poppins',sans-serif; margin-bottom:15px;"><i class="fas fa-project-diagram me-2"></i>V2V Links Over Time</h5>
                <canvas id="vanetV2vChart" height="70"></canvas>
            </div>

            <script>
            const _vt=<?= $vt ?>, _vpdr=<?= $vpdr ?>, _vdel=<?= $vdel ?>, _vv2v=<?= $vv2v ?>;
            const _opt={responsive:true,plugins:{legend:{display:false}},scales:{x:{ticks:{color:'rgba(255,255,255,0.5)',maxTicksLimit:10},grid:{color:'rgba(255,255,255,0.05)'}},y:{ticks:{color:'rgba(255,255,255,0.5)'},grid:{color:'rgba(255,255,255,0.08)'}}}};
            new Chart(document.getElementById('vanetPdrChart'),{type:'line',data:{labels:_vt,datasets:[{data:_vpdr,borderColor:'#2ecc71',backgroundColor:'rgba(46,204,113,0.1)',fill:true,tension:0.4,pointRadius:1}]},options:{..._opt,scales:{..._opt.scales,y:{..._opt.scales.y,min:0,max:1}}}});
            new Chart(document.getElementById('vanetDelayChart'),{type:'line',data:{labels:_vt,datasets:[{data:_vdel,borderColor:'#e74c3c',backgroundColor:'rgba(231,76,60,0.1)',fill:true,tension:0.4,pointRadius:1}]},options:_opt});
            new Chart(document.getElementById('vanetV2vChart'),{type:'bar',data:{labels:_vt,datasets:[{data:_vv2v,backgroundColor:'rgba(243,156,18,0.6)',borderColor:'#f39c12',borderWidth:1}]},options:_opt});
            </script>

            <?php endif; ?>
        </div>
    </section>
    <!-- ═══════════ END VANET SECTION ═══════════ -->


    <!-- ═══════════ VANET TRIPS ANALYSIS SECTION ═══════════ -->
    <?php
    // ── Quick Stats ──────────────────────────────────────────────
    $stmt = $conn->query("SELECT COUNT(*) AS total_trips,
                                 AVG(vanet_delay) AS avg_delay
                          FROM passengers");
    $trips_stats = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt2 = $conn->query("SELECT network_quality, COUNT(*) AS cnt
                           FROM passengers
                           GROUP BY network_quality
                           ORDER BY cnt DESC
                           LIMIT 1");
    $top_quality = $stmt2->fetch(PDO::FETCH_ASSOC);

    $stmt3 = $conn->query("SELECT nearest_car, COUNT(*) AS cnt
                           FROM passengers
                           WHERE nearest_car IS NOT NULL AND nearest_car != ''
                           GROUP BY nearest_car
                           ORDER BY cnt DESC
                           LIMIT 1");
    $top_car = $stmt3->fetch(PDO::FETCH_ASSOC);

    // ── Pie Chart Data: quality distribution ─────────────────────
    $stmt4 = $conn->query("SELECT network_quality, COUNT(*) AS cnt
                           FROM passengers
                           GROUP BY network_quality
                           ORDER BY FIELD(network_quality,'Excellent','Good','Fair','Poor')");
    $quality_rows = $stmt4->fetchAll(PDO::FETCH_ASSOC);
    $quality_labels = json_encode(array_column($quality_rows, 'network_quality'));
    $quality_data   = json_encode(array_column($quality_rows, 'cnt'));

    // ── Bar Chart Data: avg delay per booking_date ────────────────
    $stmt5 = $conn->query("SELECT booking_date, AVG(vanet_delay) AS avg_delay
                           FROM passengers
                           GROUP BY booking_date
                           ORDER BY booking_date ASC");
    $delay_rows   = $stmt5->fetchAll(PDO::FETCH_ASSOC);
    $delay_labels = json_encode(array_column($delay_rows, 'booking_date'));
    $delay_data   = json_encode(array_column($delay_rows, 'avg_delay'));

    // ── Last 10 Trips ─────────────────────────────────────────────
    $stmt6 = $conn->query("SELECT name, booking_date, nearest_car,
                                  network_quality, vanet_delay
                           FROM passengers
                           ORDER BY booking_date DESC, id DESC
                           LIMIT 10");
    $last_trips = $stmt6->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <section style="padding:60px 0; background:linear-gradient(180deg,#1f293a 0%,#151e2d 100%);">
        <div class="container">

            <!-- Section Header -->
            <div style="text-align:center; margin-bottom:45px;">
                <h2 style="font-family:'Orbitron',sans-serif; color:#00bcd4; font-size:2rem; font-weight:800; letter-spacing:1px;">
                    <i class="fas fa-route me-3"></i>VANET Trips Analysis
                </h2>
                <p style="color:rgba(255,255,255,0.55); font-family:'Poppins',sans-serif; font-size:0.95rem;">
                    Passenger trips enriched with VANET metrics from the <code style="color:#00bcd4;">passengers</code> table
                </p>
            </div>

            <!-- Quick Stat Cards -->
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px; margin-bottom:45px;">

                <div style="background:rgba(0,188,212,0.10); border:1px solid rgba(0,188,212,0.35); border-radius:16px; padding:26px; text-align:center; transition:transform .3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size:2rem; margin-bottom:8px;"><i class="fas fa-map-marked-alt" style="color:#00bcd4;"></i></div>
                    <div style="font-family:'Orbitron',sans-serif; font-size:1.7rem; font-weight:800; color:#00bcd4;"><?= number_format((int)($trips_stats['total_trips'] ?? 0)) ?></div>
                    <div style="color:rgba(255,255,255,0.65); font-family:'Poppins',sans-serif; font-size:0.82rem; margin-top:6px;">Total Trips</div>
                </div>

                <div style="background:rgba(231,76,60,0.10); border:1px solid rgba(231,76,60,0.35); border-radius:16px; padding:26px; text-align:center; transition:transform .3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size:2rem; margin-bottom:8px;"><i class="fas fa-hourglass-half" style="color:#e74c3c;"></i></div>
                    <div style="font-family:'Orbitron',sans-serif; font-size:1.7rem; font-weight:800; color:#e74c3c;"><?= number_format((float)($trips_stats['avg_delay'] ?? 0), 2) ?></div>
                    <div style="color:rgba(255,255,255,0.65); font-family:'Poppins',sans-serif; font-size:0.82rem; margin-top:6px;">Avg VANET Delay (ms)</div>
                </div>

                <div style="background:rgba(46,204,113,0.10); border:1px solid rgba(46,204,113,0.35); border-radius:16px; padding:26px; text-align:center; transition:transform .3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size:2rem; margin-bottom:8px;"><i class="fas fa-signal" style="color:#2ecc71;"></i></div>
                    <div style="font-family:'Orbitron',sans-serif; font-size:1.4rem; font-weight:800; color:#2ecc71;"><?= htmlspecialchars($top_quality['network_quality'] ?? '—') ?></div>
                    <div style="color:rgba(255,255,255,0.65); font-family:'Poppins',sans-serif; font-size:0.82rem; margin-top:6px;">Top Network Quality</div>
                </div>

                <div style="background:rgba(243,156,18,0.10); border:1px solid rgba(243,156,18,0.35); border-radius:16px; padding:26px; text-align:center; transition:transform .3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="font-size:2rem; margin-bottom:8px;"><i class="fas fa-car-side" style="color:#f39c12;"></i></div>
                    <div style="font-family:'Orbitron',sans-serif; font-size:1.1rem; font-weight:800; color:#f39c12; word-break:break-word;">
                        <?= htmlspecialchars($top_car['nearest_car'] ?? '—') ?: '—' ?>
                    </div>
                    <div style="color:rgba(255,255,255,0.65); font-family:'Poppins',sans-serif; font-size:0.82rem; margin-top:6px;">Most Used Car</div>
                </div>

            </div>

            <!-- Charts Row -->
            <div style="display:grid; grid-template-columns:1fr 1.8fr; gap:24px; margin-bottom:40px; align-items:start;">

                <!-- Pie Chart -->
                <div style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); border-radius:18px; padding:28px;">
                    <h5 style="color:#00bcd4; font-family:'Poppins',sans-serif; font-weight:600; margin-bottom:20px; font-size:0.95rem;">
                        <i class="fas fa-chart-pie me-2"></i>Trips by Network Quality
                    </h5>
                    <canvas id="tripsQualityPie" height="230"></canvas>
                </div>

                <!-- Bar Chart -->
                <div style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); border-radius:18px; padding:28px;">
                    <h5 style="color:#00bcd4; font-family:'Poppins',sans-serif; font-weight:600; margin-bottom:20px; font-size:0.95rem;">
                        <i class="fas fa-chart-bar me-2"></i>Avg VANET Delay per Day (ms)
                    </h5>
                    <canvas id="tripsDelayBar" height="230"></canvas>
                </div>

            </div>

            <!-- Last 10 Trips Table -->
            <div style="background:rgba(255,255,255,0.04); border:1px solid rgba(0,188,212,0.25); border-radius:18px; padding:28px;">
                <h5 style="color:#00bcd4; font-family:'Poppins',sans-serif; font-weight:600; margin-bottom:20px; font-size:0.95rem;">
                    <i class="fas fa-list-alt me-2"></i>Last 10 Trips
                </h5>
                <div style="overflow-x:auto;">
                    <table style="width:100%; border-collapse:collapse; font-family:'Poppins',sans-serif; font-size:0.88rem;">
                        <thead>
                            <tr style="background:rgba(0,188,212,0.15); border-bottom:1px solid rgba(0,188,212,0.3);">
                                <th style="padding:12px 16px; text-align:left; color:#00bcd4; font-weight:600; white-space:nowrap;"><i class="fas fa-user me-1"></i> Name</th>
                                <th style="padding:12px 16px; text-align:left; color:#00bcd4; font-weight:600; white-space:nowrap;"><i class="fas fa-calendar-alt me-1"></i> Booking Date</th>
                                <th style="padding:12px 16px; text-align:left; color:#00bcd4; font-weight:600; white-space:nowrap;"><i class="fas fa-car me-1"></i> Nearest Car</th>
                                <th style="padding:12px 16px; text-align:left; color:#00bcd4; font-weight:600; white-space:nowrap;"><i class="fas fa-signal me-1"></i> Network Quality</th>
                                <th style="padding:12px 16px; text-align:left; color:#00bcd4; font-weight:600; white-space:nowrap;"><i class="fas fa-clock me-1"></i> VANET Delay (ms)</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($last_trips as $i => $trip): ?>
                            <?php
                                $row_bg = $i % 2 === 0 ? 'rgba(255,255,255,0.03)' : 'transparent';
                                $q = $trip['network_quality'];
                                switch($q) {
                                    case 'Excellent': $q_color = '#2ecc71'; break;
                                    case 'Good':      $q_color = '#00bcd4'; break;
                                    case 'Fair':      $q_color = '#f39c12'; break;
                                    case 'Poor':      $q_color = '#e74c3c'; break;
                                    default:          $q_color = '#aaa';    break;
                                }
                            ?>
                            <tr style="background:<?= $row_bg ?>; border-bottom:1px solid rgba(255,255,255,0.05); transition:background .2s;"
                                onmouseover="this.style.background='rgba(0,188,212,0.07)'"
                                onmouseout="this.style.background='<?= $row_bg ?>'">
                                <td style="padding:11px 16px; color:rgba(255,255,255,0.9);"><?= htmlspecialchars($trip['name']) ?></td>
                                <td style="padding:11px 16px; color:rgba(255,255,255,0.7);"><?= htmlspecialchars($trip['booking_date']) ?></td>
                                <td style="padding:11px 16px; color:rgba(255,255,255,0.7);"><?= htmlspecialchars($trip['nearest_car'] ?: '—') ?></td>
                                <td style="padding:11px 16px;">
                                    <span style="background:<?= $q_color ?>22; color:<?= $q_color ?>; border:1px solid <?= $q_color ?>55; border-radius:20px; padding:3px 12px; font-size:0.8rem; font-weight:600;">
                                        <?= htmlspecialchars($q) ?>
                                    </span>
                                </td>
                                <td style="padding:11px 16px; color:rgba(255,255,255,0.8); font-family:'Orbitron',sans-serif; font-size:0.85rem;">
                                    <?= number_format((float)$trip['vanet_delay'], 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
    <!-- ═══════════ END VANET TRIPS ANALYSIS ═══════════ -->

    <script>
    (function(){
        // ── Pie Chart ────────────────────────────────────────────
        const pieLabels = <?= $quality_labels ?>;
        const pieData   = <?= $quality_data ?>;
        const pieColors = {
            'Excellent': 'rgba(46,204,113,0.8)',
            'Good':      'rgba(0,188,212,0.8)',
            'Fair':      'rgba(243,156,18,0.8)',
            'Poor':      'rgba(231,76,60,0.8)',
        };
        const pickedColors = pieLabels.map(l => pieColors[l] || 'rgba(150,150,150,0.7)');

        new Chart(document.getElementById('tripsQualityPie'), {
            type: 'doughnut',
            data: {
                labels: pieLabels,
                datasets: [{
                    data: pieData,
                    backgroundColor: pickedColors,
                    borderColor: 'rgba(0,0,0,0.3)',
                    borderWidth: 2,
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: 'rgba(255,255,255,0.7)', font: { family: 'Poppins', size: 12 }, padding: 16 }
                    },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` ${ctx.label}: ${ctx.parsed} trips`
                        }
                    }
                }
            }
        });

        // ── Bar Chart ─────────────────────────────────────────────
        const barLabels = <?= $delay_labels ?>;
        const barData   = <?= $delay_data ?>;

        new Chart(document.getElementById('tripsDelayBar'), {
            type: 'bar',
            data: {
                labels: barLabels,
                datasets: [{
                    label: 'Avg Delay (ms)',
                    data: barData,
                    backgroundColor: 'rgba(0,188,212,0.55)',
                    borderColor: '#00bcd4',
                    borderWidth: 1,
                    borderRadius: 6,
                    hoverBackgroundColor: 'rgba(0,188,212,0.85)',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ` Avg Delay: ${parseFloat(ctx.parsed.y).toFixed(2)} ms`
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: 'rgba(255,255,255,0.5)', font: { family: 'Poppins', size: 11 }, maxRotation: 35 },
                        grid:  { color: 'rgba(255,255,255,0.04)' }
                    },
                    y: {
                        ticks: { color: 'rgba(255,255,255,0.5)', font: { family: 'Poppins', size: 11 } },
                        grid:  { color: 'rgba(255,255,255,0.07)' },
                        beginAtZero: true,
                    }
                }
            }
        });
    })();
    </script>

    <!-- ═══════════ JOB APPLICATIONS → DRIVERS ═══════════ -->
    <?php
    // جيب كل طلبات التوظيف
    $jobApps = [];
    try {
        $jStmt = $conn->query("SELECT * FROM job ORDER BY id DESC");
        $rawJobs = $jStmt->fetchAll(PDO::FETCH_ASSOC);

        // جيب إيميلات السائقين الموجودين (إذا الجدول موجود)
        $approvedEmails = [];
        try {
            $dStmt = $conn->query("SELECT email FROM drivers");
            foreach ($dStmt->fetchAll(PDO::FETCH_ASSOC) as $d) {
                $approvedEmails[] = $d['email'];
            }
        } catch(Exception $e2) { /* drivers table not created yet */ }

        // أضف حقل already_approved لكل طلب
        foreach ($rawJobs as $j) {
            $j['already_approved'] = in_array($j['email'], $approvedEmails) ? 1 : 0;
            $jobApps[] = $j;
        }
    } catch(Exception $e) { $jobApps = []; }

    // إشعار نجاح/خطأ
    $approve_msg = '';
    if (isset($_GET['approved'])) {
        $approve_msg = '<div style="background:rgba(46,204,113,0.2);border:1px solid #2ecc71;color:#2ecc71;padding:12px 20px;border-radius:10px;margin-bottom:20px;font-family:Poppins,sans-serif;">
            <i class="fas fa-check-circle me-2"></i> Driver approved successfully!
        </div>';
    } elseif (isset($_GET['exists'])) {
        $approve_msg = '<div style="background:rgba(243,156,18,0.2);border:1px solid #f39c12;color:#f39c12;padding:12px 20px;border-radius:10px;margin-bottom:20px;font-family:Poppins,sans-serif;">
            <i class="fas fa-exclamation-triangle me-2"></i> This driver is already approved.
        </div>';
    }
    ?>
    <section style="padding:60px 0; background:linear-gradient(180deg,#151e2d 0%,#1a2540 100%);">
        <div class="container">
            <div style="text-align:center; margin-bottom:40px;">
                <h2 style="font-family:'Orbitron',sans-serif; color:#00bcd4; font-size:2rem; font-weight:800;">
                    <i class="fas fa-user-check me-3"></i>Driver Applications
                </h2>
                <p style="color:rgba(255,255,255,0.55); font-family:'Poppins',sans-serif; font-size:0.95rem;">
                    Review job applications and promote applicants to active drivers
                </p>
            </div>

            <?= $approve_msg ?>

            <?php if (empty($jobApps)): ?>
            <div style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.1); border-radius:14px; padding:30px; text-align:center; color:rgba(255,255,255,0.5); font-family:'Poppins',sans-serif;">
                <i class="fas fa-inbox" style="font-size:2.5rem; margin-bottom:12px; display:block; color:#00bcd4;"></i>
                No job applications found.
            </div>
            <?php else: ?>
            <div style="overflow-x:auto; background:rgba(255,255,255,0.03); border:1px solid rgba(0,188,212,0.2); border-radius:18px; padding:8px;">
                <table style="width:100%; border-collapse:collapse; font-family:'Poppins',sans-serif; font-size:0.88rem;">
                    <thead>
                        <tr style="background:rgba(0,188,212,0.12); border-bottom:1px solid rgba(0,188,212,0.25);">
                            <th style="padding:13px 16px; color:#00bcd4; text-align:left; font-weight:600;">#</th>
                            <th style="padding:13px 16px; color:#00bcd4; text-align:left; font-weight:600;"><i class="fas fa-user me-1"></i> Name</th>
                            <th style="padding:13px 16px; color:#00bcd4; text-align:left; font-weight:600;"><i class="fas fa-phone me-1"></i> Phone</th>
                            <th style="padding:13px 16px; color:#00bcd4; text-align:left; font-weight:600;"><i class="fas fa-envelope me-1"></i> Email</th>
                            <th style="padding:13px 16px; color:#00bcd4; text-align:left; font-weight:600;"><i class="fas fa-car me-1"></i> Car</th>
                            <th style="padding:13px 16px; color:#00bcd4; text-align:left; font-weight:600;"><i class="fas fa-id-card me-1"></i> License</th>
                            <th style="padding:13px 16px; color:#00bcd4; text-align:center; font-weight:600;">Status</th>
                            <th style="padding:13px 16px; color:#00bcd4; text-align:center; font-weight:600;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($jobApps as $i => $j):
                        $approved = (bool)$j['already_approved'];
                        $rowBg    = $i % 2 === 0 ? 'rgba(255,255,255,0.02)' : 'transparent';
                    ?>
                        <tr style="background:<?= $rowBg ?>; border-bottom:1px solid rgba(255,255,255,0.04);"
                            onmouseover="this.style.background='rgba(0,188,212,0.06)'"
                            onmouseout="this.style.background='<?= $rowBg ?>'">
                            <td style="padding:12px 16px; color:rgba(255,255,255,0.5);"><?= $j['id'] ?></td>
                            <td style="padding:12px 16px; color:rgba(255,255,255,0.9); font-weight:500;"><?= htmlspecialchars($j['name']) ?></td>
                            <td style="padding:12px 16px; color:rgba(255,255,255,0.7);"><?= htmlspecialchars($j['phone']) ?></td>
                            <td style="padding:12px 16px; color:rgba(255,255,255,0.7);"><?= htmlspecialchars($j['email']) ?></td>
                            <td style="padding:12px 16px; color:rgba(255,255,255,0.7);"><?= htmlspecialchars($j['car']) ?></td>
                            <td style="padding:12px 16px; color:rgba(255,255,255,0.6);"><?= htmlspecialchars($j['license']) ?></td>
                            <td style="padding:12px 16px; text-align:center;">
                                <?php if ($approved): ?>
                                    <span style="background:rgba(46,204,113,0.15); color:#2ecc71; border:1px solid rgba(46,204,113,0.4); padding:4px 12px; border-radius:20px; font-size:0.78rem; font-weight:600;">
                                        <i class="fas fa-check me-1"></i> Active Driver
                                    </span>
                                <?php else: ?>
                                    <span style="background:rgba(243,156,18,0.15); color:#f39c12; border:1px solid rgba(243,156,18,0.4); padding:4px 12px; border-radius:20px; font-size:0.78rem; font-weight:600;">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td style="padding:12px 16px; text-align:center;">
                                <?php if (!$approved): ?>
                                    <a href="approve_driver.php?id=<?= $j['id'] ?>"
                                       onclick="return confirm('Approve <?= htmlspecialchars(addslashes($j['name'])) ?> as a driver?')"
                                       style="background:linear-gradient(135deg,#2ecc71,#27ae60); color:white; padding:7px 16px; border-radius:20px; text-decoration:none; font-size:0.8rem; font-weight:600; transition:all .2s; display:inline-flex; align-items:center; gap:6px;"
                                       onmouseover="this.style.boxShadow='0 4px 12px rgba(46,204,113,0.4)'"
                                       onmouseout="this.style.boxShadow='none'">
                                        <i class="fas fa-user-check"></i> Approve
                                    </a>
                                <?php else: ?>
                                    <span style="color:rgba(255,255,255,0.3); font-size:0.8rem;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- ═══════════ END JOB APPLICATIONS ═══════════ -->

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
</body>
</html>

<?php
    } else {
        // Show "Not Authorized" message with main page styling
        echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Access Denied - Uber Service</title>
            <link rel="stylesheet" href="bootstrap.min.css">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
            <style>
                body {
                    font-family: "Poppins", sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    background: linear-gradient(135deg, #1f293a, #2c4766);
                    margin: 0;
                }
                .message-container {
                    background: white;
                    padding: 60px 40px;
                    border-radius: 20px;
                    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
                    max-width: 500px;
                    text-align: center;
                    width: 90%;
                }
                .message-container .icon {
                    width: 80px;
                    height: 80px;
                    background: linear-gradient(135deg, #ff6b6b, #ee5a52);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto 25px;
                    font-size: 2rem;
                    color: white;
                }
                .message-container h1 {
                    color: #1f293a;
                    font-family: "Orbitron", sans-serif;
                    font-size: 2rem;
                    font-weight: 700;
                    margin-bottom: 15px;
                }
                .message-container p {
                    font-size: 1.1rem;
                    color: #666;
                    margin-bottom: 30px;
                    line-height: 1.6;
                }
                .btn-back {
                    background: linear-gradient(135deg, #00bcd4, #0097a7);
                    border: none;
                    color: white;
                    padding: 15px 30px;
                    border-radius: 50px;
                    font-size: 16px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    text-decoration: none;
                    display: inline-block;
                    font-family: "Poppins", sans-serif;
                }
                .btn-back:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 10px 20px rgba(0, 188, 212, 0.3);
                    color: white;
                    text-decoration: none;
                }
            </style>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
        <body>
            <div class="message-container">
                <div class="icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1>Access Denied</h1>
                <p>You are not authorized to view this page. Please log in with administrator credentials to access the admin dashboard.</p>
                <a href="main.php" class="btn-back">
                    <i class="fas fa-home me-2"></i>
                    Go Back Home
                </a>
            </div>
        </body>
        </html>
        ';
    }
?>
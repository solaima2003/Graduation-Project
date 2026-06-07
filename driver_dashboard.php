<?php
session_start();
include('connection.php');

// تحقق إن السائق مسجل دخوله
if (!isset($_SESSION['driver_id'])) {
    header('Location: driver_login.php');
    exit;
}

$driver_id = $_SESSION['driver_id'];

// جيب بيانات السائق
$stmt = $conn->prepare("SELECT * FROM drivers WHERE id = ?");
$stmt->execute([$driver_id]);
$driver = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$driver) {
    session_destroy();
    header('Location: driver_login.php');
    exit;
}

// جيب رحلات السائق من جدول passengers
$trips_stmt = $conn->prepare("
    SELECT * FROM passengers
    WHERE driver_id = ?
    ORDER BY booking_date DESC, car_arrival_time DESC
");
$trips_stmt->execute([$driver_id]);
$trips = $trips_stmt->fetchAll(PDO::FETCH_ASSOC);

// إحصائيات
$total_trips    = count($trips);
$total_earnings = array_sum(array_column($trips, 'price'));
$total_distance = array_sum(array_column($trips, 'distance'));

// إحصائيات VANET
$vanet_delays   = array_column($trips, 'vanet_delay');
$avg_delay      = $total_trips > 0 ? array_sum($vanet_delays) / $total_trips : 0;
$max_delay      = $total_trips > 0 ? max($vanet_delays) : 0;
$min_delay      = $total_trips > 0 ? min($vanet_delays) : 0;

$quality_counts = ['Excellent' => 0, 'Good' => 0, 'Fair' => 0, 'Poor' => 0];
foreach ($trips as $t) {
    $q = $t['network_quality'];
    if (isset($quality_counts[$q])) $quality_counts[$q]++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — Driver Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #0f172a;
            color: white;
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .driver-navbar {
            background: rgba(15,23,42,0.97);
            border-bottom: 1px solid rgba(0,238,255,0.1);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(20px);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-brand-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, #00eeff, #0b2d9e);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; color: white;
        }

        .nav-brand-text {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: white;
        }

        .driver-badge {
            background: linear-gradient(135deg, rgba(0,238,255,0.15), rgba(11,45,158,0.2));
            border: 1px solid rgba(0,238,255,0.25);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 0.8rem;
            color: #00eeff;
            font-weight: 500;
        }

        .logout-btn {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.2);
            color: #ff6b6b;
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }
        .logout-btn:hover {
            background: rgba(239,68,68,0.2);
            color: #ff6b6b;
        }

        /* ── HERO ── */
        .driver-hero {
            background: linear-gradient(135deg, rgba(0,238,255,0.06), rgba(11,45,158,0.15));
            border-bottom: 1px solid rgba(0,238,255,0.08);
            padding: 48px 0 40px;
        }

        .driver-avatar {
            width: 80px; height: 80px;
            border-radius: 50%;
            border: 3px solid rgba(0,238,255,0.4);
            box-shadow: 0 0 20px rgba(0,238,255,0.2);
        }

        .driver-hero h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            margin-bottom: 4px;
        }

        .driver-hero p { color: rgba(255,255,255,0.5); font-size: 0.9rem; }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(46,204,113,0.12);
            border: 1px solid rgba(46,204,113,0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 0.8rem;
            color: #2ecc71;
            font-weight: 500;
        }

        .status-dot {
            width: 7px; height: 7px;
            background: #2ecc71;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.3); }
        }

        /* ── STATS ── */
        .stats-section { padding: 40px 0 20px; }

        .stat-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(0,238,255,0.1);
            border-radius: 16px;
            padding: 28px 24px;
            text-align: center;
            transition: all 0.3s;
        }

        .stat-card:hover {
            border-color: rgba(0,238,255,0.3);
            background: rgba(0,238,255,0.05);
            transform: translateY(-3px);
        }

        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
            font-size: 1.3rem;
        }

        .stat-icon.cyan   { background: rgba(0,238,255,0.12); color: #00eeff; }
        .stat-icon.green  { background: rgba(46,204,113,0.12); color: #2ecc71; }
        .stat-icon.yellow { background: rgba(241,196,15,0.12); color: #f1c40f; }
        .stat-icon.purple { background: rgba(155,89,182,0.12); color: #9b59b6; }

        .stat-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.9rem;
            font-weight: 800;
            color: #00eeff;
            line-height: 1;
            margin-bottom: 6px;
        }

        .stat-label {
            color: rgba(255,255,255,0.45);
            font-size: 0.82rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── INFO CARD ── */
        .info-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(0,238,255,0.1);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 32px;
        }

        .info-card h5 {
            color: #00eeff;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .info-row:last-child { border-bottom: none; }

        .info-label {
            color: rgba(255,255,255,0.4);
            font-size: 0.85rem;
        }

        .info-value {
            color: white;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .car-type-badge {
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .uberx     { background: rgba(0,238,255,0.12); color: #00eeff; border: 1px solid rgba(0,238,255,0.2); }
        .uberxl    { background: rgba(46,204,113,0.12); color: #2ecc71; border: 1px solid rgba(46,204,113,0.2); }
        .uberblack { background: rgba(155,89,182,0.12); color: #9b59b6; border: 1px solid rgba(155,89,182,0.2); }

        /* ── TRIPS TABLE ── */
        .trips-section { padding: 0 0 60px; }

        .section-header {
            margin-bottom: 24px;
        }

        .section-header h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
        }

        .section-header p { color: rgba(255,255,255,0.35); font-size: 0.85rem; }

        .trips-table-wrap {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(0,238,255,0.08);
            border-radius: 16px;
            overflow: hidden;
        }

        .trips-table {
            width: 100%;
            border-collapse: collapse;
        }

        .trips-table thead tr {
            background: rgba(0,238,255,0.05);
            border-bottom: 1px solid rgba(0,238,255,0.1);
        }

        .trips-table thead th {
            padding: 14px 18px;
            color: rgba(0,238,255,0.7);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .trips-table tbody tr {
            border-bottom: 1px solid rgba(255,255,255,0.04);
            transition: background 0.2s;
        }

        .trips-table tbody tr:hover { background: rgba(0,238,255,0.03); }
        .trips-table tbody tr:last-child { border-bottom: none; }

        .trips-table tbody td {
            padding: 14px 18px;
            color: rgba(255,255,255,0.75);
            font-size: 0.875rem;
            vertical-align: middle;
        }

        .passenger-name {
            color: white;
            font-weight: 500;
        }

        .price-cell {
            color: #2ecc71;
            font-weight: 600;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.85rem;
        }

        .quality-badge {
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .quality-Excellent { background: rgba(0,238,255,0.12); color: #00eeff; }
        .quality-Good      { background: rgba(46,204,113,0.12); color: #2ecc71; }
        .quality-Fair      { background: rgba(241,196,15,0.12); color: #f1c40f; }
        .quality-Poor      { background: rgba(239,68,68,0.12); color: #ff6b6b; }

        .no-trips {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255,255,255,0.25);
        }

        .no-trips i {
            font-size: 3rem;
            margin-bottom: 16px;
            display: block;
            color: rgba(0,238,255,0.2);
        }

        /* ── VANET CARD ── */
        .vanet-bar-wrap {
            margin-bottom: 10px;
        }
        .vanet-bar-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.78rem;
            margin-bottom: 5px;
        }
        .vanet-bar-label span:first-child { color: rgba(255,255,255,0.45); }
        .vanet-bar-label span:last-child  { color: white; font-weight: 600; }
        .vanet-bar-track {
            height: 7px;
            background: rgba(255,255,255,0.06);
            border-radius: 10px;
            overflow: hidden;
        }
        .vanet-bar-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 1s ease;
        }
        .bar-excellent { background: #00eeff; }
        .bar-good      { background: #2ecc71; }
        .bar-fair      { background: #f1c40f; }
        .bar-poor      { background: #ff6b6b; }

        .delay-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 0.83rem;
        }
        .delay-row:last-child { border-bottom: none; }
        .delay-label { color: rgba(255,255,255,0.4); }
        .delay-value { color: white; font-weight: 600; }
        .delay-value.good { color: #2ecc71; }
        .delay-value.warn { color: #f1c40f; }
        .delay-value.bad  { color: #ff6b6b; }
    </style>
</head>
<body>

<!-- ── NAVBAR ── -->
<nav class="driver-navbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a class="navbar-brand d-flex align-items-center" href="main.php">
            <img src="favicon.svg" width="38" height="38" 
                style="border-radius:10px; background:none; margin-right:-6px; margin-bottom:6px;" 
                alt="vRide">
            <span class="brand-text">Ride</span>
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="driver-badge"><i class="fas fa-id-badge me-1"></i> Driver Portal</span>
            <a href="driver_logout.php" class="logout-btn"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
        </div>
    </div>
</nav>

<!-- ── HERO ── -->
<div class="driver-hero">
    <div class="container">
        <div class="d-flex align-items-center gap-4 flex-wrap">
            <img src="<?= htmlspecialchars($driver['avatar_url']) ?>" alt="Avatar" class="driver-avatar">
            <div>
                <h1>Welcome, <?= htmlspecialchars($driver['name']) ?>!</h1>
                <p class="mb-2"><?= htmlspecialchars($driver['email']) ?> · <?= htmlspecialchars($driver['phone']) ?></p>
                <span class="status-badge"><span class="status-dot"></span> Active Driver</span>
            </div>
        </div>
    </div>
</div>

<!-- ── STATS ── -->
<div class="stats-section">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon cyan"><i class="fas fa-route"></i></div>
                    <div class="stat-number"><?= $total_trips ?></div>
                    <div class="stat-label">Total Trips</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-dollar-sign"></i></div>
                    <div class="stat-number">$<?= number_format($total_earnings, 0) ?></div>
                    <div class="stat-label">Total Earnings</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon yellow"><i class="fas fa-star"></i></div>
                    <div class="stat-number"><?= $driver['rating'] ?></div>
                    <div class="stat-label">Rating</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-road"></i></div>
                    <div class="stat-number"><?= number_format($total_distance, 1) ?></div>
                    <div class="stat-label">KM Driven</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── DRIVER INFO + TRIPS ── -->
<div class="trips-section">
    <div class="container">
        <div class="row g-4">

            <!-- معلومات السائق -->
            <div class="col-lg-3">
                <div class="info-card">
                    <h5><i class="fas fa-car me-2"></i>Vehicle Info</h5>
                    <div class="info-row">
                        <span class="info-label">Model</span>
                        <span class="info-value"><?= htmlspecialchars($driver['car_model']) ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Type</span>
                        <span class="car-type-badge <?= $driver['car_type'] ?>">
                            <?= strtoupper($driver['car_type']) ?>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Plate</span>
                        <span class="info-value"><?= htmlspecialchars($driver['plate']) ?></span>
                    </div>
                </div>

                <div class="info-card">
                    <h5><i class="fas fa-chart-bar me-2"></i>Performance</h5>
                    <div class="info-row">
                        <span class="info-label">All-time trips</span>
                        <span class="info-value"><?= $driver['total_trips'] ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span style="color:#2ecc71; font-size:0.85rem; font-weight:600;">● Active</span>
                    </div>
                </div>

                <div class="info-card">
                    <h5><i class="fas fa-wifi me-2"></i>VANET Network</h5>

                    <!-- توزيع جودة الشبكة -->
                    <?php
                    $qualities = [
                        'Excellent' => ['class' => 'bar-excellent', 'color' => '#00eeff'],
                        'Good'      => ['class' => 'bar-good',      'color' => '#2ecc71'],
                        'Fair'      => ['class' => 'bar-fair',      'color' => '#f1c40f'],
                        'Poor'      => ['class' => 'bar-poor',      'color' => '#ff6b6b'],
                    ];
                    foreach ($qualities as $label => $meta):
                        $count = $quality_counts[$label];
                        $pct   = $total_trips > 0 ? round(($count / $total_trips) * 100) : 0;
                    ?>
                    <div class="vanet-bar-wrap">
                        <div class="vanet-bar-label">
                            <span><?= $label ?></span>
                            <span><?= $count ?> (<?= $pct ?>%)</span>
                        </div>
                        <div class="vanet-bar-track">
                            <div class="vanet-bar-fill <?= $meta['class'] ?>" style="width:<?= $pct ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <!-- تأخير VANET -->
                    <div style="margin-top:14px;">
                        <div class="delay-row">
                            <span class="delay-label">Avg Delay</span>
                            <span class="delay-value <?= $avg_delay < 10 ? 'good' : ($avg_delay < 25 ? 'warn' : 'bad') ?>">
                                <?= number_format($avg_delay, 1) ?> ms
                            </span>
                        </div>
                        <div class="delay-row">
                            <span class="delay-label">Best Trip</span>
                            <span class="delay-value good"><?= number_format($min_delay, 1) ?> ms</span>
                        </div>
                        <div class="delay-row">
                            <span class="delay-label">Worst Trip</span>
                            <span class="delay-value bad"><?= number_format($max_delay, 1) ?> ms</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جدول الرحلات -->
            <div class="col-lg-9">
                <div class="section-header">
                    <h2><i class="fas fa-history me-2" style="color:#00eeff;"></i>My Trips</h2>
                    <p><?= $total_trips ?> trips assigned to you</p>
                </div>

                <div class="trips-table-wrap">
                    <?php if (empty($trips)): ?>
                    <div class="no-trips">
                        <i class="fas fa-car-side"></i>
                        <p>No trips assigned yet.</p>
                        <p style="font-size:0.8rem;">Trips will appear here once assigned by the system.</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="trips-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Passenger</th>
                                    <th>Date</th>
                                    <th>Distance</th>
                                    <th>Price</th>
                                    <th>Network</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($trips as $i => $trip): ?>
                                <tr>
                                    <td style="color:rgba(255,255,255,0.25); font-size:0.8rem;"><?= $i + 1 ?></td>
                                    <td>
                                        <span class="passenger-name"><?= htmlspecialchars($trip['name']) ?></span>
                                        <br>
                                        <span style="color:rgba(255,255,255,0.3); font-size:0.78rem;">
                                            <?= htmlspecialchars($trip['phone']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($trip['booking_date']) ?>
                                        <br>
                                        <span style="color:rgba(255,255,255,0.3); font-size:0.78rem;">
                                            <?= htmlspecialchars($trip['car_arrival_time']) ?>
                                        </span>
                                    </td>
                                    <td><?= $trip['distance'] ?> km</td>
                                    <td class="price-cell">$<?= number_format($trip['price'], 2) ?></td>
                                    <td>
                                        <span class="quality-badge quality-<?= htmlspecialchars($trip['network_quality']) ?>">
                                            <?= htmlspecialchars($trip['network_quality']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="car-type-badge <?= htmlspecialchars($trip['ride_type']) ?>">
                                            <?= strtoupper(htmlspecialchars($trip['ride_type'])) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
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
</body>
</html>
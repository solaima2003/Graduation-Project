<?php
session_start();
include_once('connection.php');

// Fetch REAL drivers from the `drivers` table
$drivers = [];
$driverError = '';
if (isset($conn)) {
    try {
        $stmt = $conn->prepare('SELECT id, name, phone, email, car_model, car_type, plate, rating, is_active FROM drivers ORDER BY id ASC');
        $stmt->execute();
        $drivers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $driverError = $e->getMessage();
        $drivers = [];
    }
} else {
    $driverError = 'Database connection not available.';
}

$hospitals = [];
$hospitalError = '';
if (isset($conn)) {
    try {
        $stmt = $conn->prepare('SELECT id, name, lat, lng, phone FROM hospital ORDER BY id ASC');
        $stmt->execute();
        $hospitals = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $hospitalError = $e->getMessage();
    }
} else {
    $hospitalError = 'Database connection not available.';
}

// Default lat/lng for Tartous area (used for demo map since drivers table has no coords)
$defaultLat = 34.8891;
$defaultLng = 35.8866;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — Accident & Emergency</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        body {
            background: linear-gradient(180deg, #1f293a 0%, #2c4766 100%);
            color: #f8fafc;
            min-height: 100vh;
        }

        /* ── Hero ── */
        .emergency-hero {
            padding: 110px 0 40px;
            background: linear-gradient(135deg, rgba(239,68,68,0.08), rgba(59,130,246,0.08));
        }

        /* ── Main card ── */
        .emergency-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 24px;
            box-shadow: 0 24px 70px rgba(0,0,0,0.18);
            overflow: hidden;
        }

        .emergency-card-header {
            padding: 32px 32px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .emergency-card-header h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.4rem;
            font-weight: 800;
            margin-bottom: 8px;
            color: #eff6ff;
        }

        .emergency-card-header p {
            color: #cbd5e1;
            font-size: 1rem;
            margin-bottom: 0;
        }

        /* ── Tables ── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        .data-table thead {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
        }

        .data-table thead th {
            padding: 18px 16px;
            text-transform: uppercase;
            font-size: 0.82rem;
            letter-spacing: 0.08em;
            color: #fff;
            border: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
        }

        .data-table tbody tr {
            background: rgba(255,255,255,0.04);
            transition: transform 0.2s, background 0.2s;
        }

        .data-table tbody tr:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        .data-table tbody td {
            padding: 16px;
            color: #e2e8f0;
            font-size: 0.92rem;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            text-align: center;
            vertical-align: middle;
            font-family: 'Poppins', sans-serif;
        }

        /* ── Badges ── */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            min-width: 100px;
            justify-content: center;
        }

        .status-active   { background: rgba(34,197,94,0.15);  color: #86efac; border: 1px solid rgba(34,197,94,0.3); }
        .status-inactive { background: rgba(248,113,113,0.15); color: #fca5a5; border: 1px solid rgba(248,113,113,0.3); }

        .car-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .type-uberx     { background: rgba(0,188,212,0.12); color: #67e8f9; border: 1px solid rgba(0,188,212,0.25); }
        .type-uberxl    { background: rgba(76,175,80,0.12);  color: #86efac; border: 1px solid rgba(76,175,80,0.25); }
        .type-uberblack { background: rgba(148,163,184,0.12); color: #e2e8f0; border: 1px solid rgba(148,163,184,0.25); }

        .rating-stars { color: #fbbf24; font-size: 0.85rem; }

        .contact-number {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #22d3ee;
            font-weight: 500;
        }

        /* ── Thumb maps ── */
        .thumb-map {
            width: 220px;
            height: 120px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.08);
            margin: 0 auto;
            position: relative;
        }

        .thumb-map-loading {
            position: absolute;
            inset: 0;
            background: rgba(30,41,59,0.85);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
            z-index: 10;
            gap: 6px;
        }

        .spinner {
            width: 24px; height: 24px;
            border: 2px solid rgba(34,211,238,0.3);
            border-top: 2px solid #22d3ee;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .hospital-table-wrapper {
            width: 90%;
            overflow-x: auto;
            margin: 0 auto 1.5rem;
            padding-bottom: 1rem;
        }

        /* ── Emergency Modal ── */
        .emergency-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.75);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .emergency-modal-backdrop.show { display: flex; opacity: 1; }

        .emergency-modal {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            border: 3px solid #ef4444;
            border-radius: 20px;
            padding: 2.25rem;
            max-width: 70vw;
            width: 70vw;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 0 60px rgba(239,68,68,0.5), inset 0 0 35px rgba(239,68,68,0.1);
            animation: modalPulse 2.4s infinite ease-in-out;
            scrollbar-width: none;
        }

        .emergency-modal::-webkit-scrollbar { display: none; }

        .emergency-modal.calling-driver {
            border-color: #f97316;
            box-shadow: 0 0 80px rgba(249,115,22,0.45), inset 0 0 40px rgba(249,115,22,0.16);
        }

        .emergency-modal.calling-hospital {
            border-color: #22d3ee;
            box-shadow: 0 0 80px rgba(34,211,238,0.45), inset 0 0 40px rgba(34,211,238,0.16);
        }

        @keyframes modalPulse {
            0%,100% { box-shadow: 0 0 50px rgba(239,68,68,0.5), inset 0 0 30px rgba(239,68,68,0.1); }
            50%      { box-shadow: 0 0 70px rgba(239,68,68,0.7), inset 0 0 40px rgba(239,68,68,0.2); }
        }

        .emergency-modal h2 {
            color: #ef4444;
            font-size: 1.8rem;
            font-weight: 700;
            text-shadow: 0 0 10px rgba(239,68,68,0.5);
        }

        .modal-map {
            width: 100%; height: 250px;
            border-radius: 12px;
            margin: 1rem 0;
            border: 2px solid rgba(239,68,68,0.3);
        }

        .modal-call-status {
            color: #e2e8f0;
            font-size: 0.95rem;
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 16px;
            background: rgba(15,23,42,0.75);
            border: 1px solid rgba(148,163,184,0.2);
        }

        .danger-btn {
            padding: 0.75rem 1.4rem;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            margin-left: 0.5rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: 'Poppins', sans-serif;
        }

        .btn-call-driver {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            box-shadow: 0 4px 15px rgba(239,68,68,0.4);
        }

        .btn-call-driver:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(239,68,68,0.6); }

        .btn-call-hospital {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: #fff;
            box-shadow: 0 4px 15px rgba(14,165,233,0.4);
        }

        .btn-call-hospital:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(14,165,233,0.6); }

        /* emergency border on body */
        body.emergency-active { animation: emergencyBorder 1s infinite; height: 100vh; overflow: hidden; }

        @keyframes emergencyBorder {
            0%,100% { box-shadow: inset 0 0 50px rgba(239,68,68,0.3); }
            50%      { box-shadow: inset 0 0 80px rgba(239,68,68,0.5); }
        }

        #mimicBtn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: 2px solid #ef4444;
            color: #fff;
            padding: 0.75rem 2rem;
            font-size: 0.95rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(239,68,68,0.4);
            animation: pulseButton 2s infinite;
            transition: all 0.3s;
            cursor: pointer;
        }

        #mimicBtn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(239,68,68,0.6); }

        @keyframes pulseButton {
            0%,100% { box-shadow: 0 4px 15px rgba(239,68,68,0.4); }
            50%      { box-shadow: 0 4px 25px rgba(239,68,68,0.7); }
        }

        .driver-avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.15);
        }

        .back-to-admin {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-family: 'Poppins', sans-serif;
            margin-bottom: 30px;
        }

        .back-to-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 188, 212, 0.3);
            color: white;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .emergency-card-header h1 { font-size: 1.8rem; }
            .emergency-modal { max-width: 95vw; width: 95vw; }
            .back-to-admin { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top custom-navbar">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="main.php">
            <img src="favicon.svg" width="38" height="38" 
                style="border-radius:10px; background:none; margin-right:-6px; margin-bottom:6px;" 
                alt="vRide">
            <span class="brand-text">Ride</span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler custom-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="toggler-line"></span>
            <span class="toggler-line"></span>
            <span class="toggler-line"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="main.php">
                        <i class="fas fa-home nav-icon"></i>
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="learn_more.php">
                        <i class="fas fa-info-circle nav-icon"></i>
                        Learn More
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="book_trip.php">
                        <i class="fas fa-route nav-icon"></i>
                        Book Trip
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link active dropdown-toggle account-btn"
                       href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle nav-icon"></i>
                        Account
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="my_account.php">
                                <i class="fas fa-user"></i>
                                My Account
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="admin.php">
                                <i class="fas fa-user-shield"></i>
                                Admin
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>

<section class="emergency-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-11">
                <div class="emergency-card">

                    <!-- Header -->
                    <div class="emergency-card-header text-center">
                        <h1><i class="fas fa-ambulance me-3" style="color:#ef4444;"></i>Driver Emergency Status</h1>
                        <p>Live overview of registered drivers, their status, and nearby hospitals. Click <strong>Mimic Emergency</strong> to simulate an accident alert.</p>
                    </div>

                    <!-- Back Button -->
                    <div class="px-3 pt-3">
                        <a href="admin.php" class="back-to-admin">
                            <i class="fas fa-arrow-left me-2"></i>
                            Back to Admin Dashboard
                        </a>
                    </div>

                    <!-- Drivers Table -->
                    <div class="table-responsive px-3 pb-2 mt-3">
                        <div class="d-flex justify-content-between align-items-center p-3" style="border-bottom:1px solid rgba(255,255,255,0.1);">
                            <div>
                                <h2 style="color:#fff;font-size:1.4rem;margin-bottom:4px;font-family:'Orbitron',sans-serif;">
                                    <i class="fas fa-car me-2" style="color:#22d3ee;"></i>Active Drivers
                                </h2>
                                <p style="color:#94a3b8;margin:0;font-size:0.9rem;">All registered drivers from the system</p>
                            </div>
                            <button id="mimicBtn" class="btn">
                                <i class="fas fa-exclamation-triangle me-2"></i>Mimic Emergency
                            </button>
                        </div>

                        <?php if ($driverError): ?>
                            <div class="alert alert-danger m-3" style="background:rgba(248,113,113,0.12);color:#fecaca;border:1px solid rgba(248,113,113,0.35);">
                                <strong>Unable to load drivers:</strong> <?php echo htmlspecialchars($driverError); ?>
                            </div>
                        <?php elseif (empty($drivers)): ?>
                            <div class="alert alert-warning m-3" style="background:rgba(248,209,99,0.12);color:#fef08a;border:1px solid rgba(248,209,99,0.35);">
                                No driver records found.
                            </div>
                        <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Driver</th>
                                    <th>Car Model</th>
                                    <th>Type</th>
                                    <th>Plate</th>
                                    <th>Rating</th>
                                    <th>Trips</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                    <th>Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($drivers as $i => $driver):
                                    $typeClass = 'type-' . strtolower($driver['car_type'] ?? 'uberx');
                                    $stars = round(floatval($driver['rating'] ?? 5));
                                    $isActive = intval($driver['is_active'] ?? 1);
                                    // Use default Tartous coords for map (drivers table has no lat/lng)
                                    $driverLat = $defaultLat + ($i * 0.002);
                                    $driverLng = $defaultLng + ($i * 0.001);
                                ?>
                                <tr data-driver-id="<?= $driver['id'] ?>"
                                    data-lat="<?= $driverLat ?>"
                                    data-lng="<?= $driverLng ?>"
                                    data-name="<?= htmlspecialchars($driver['name']) ?>"
                                    data-phone="<?= htmlspecialchars($driver['phone']) ?>">
                                    <td>
                                        <div class="d-flex align-items-center gap-2 justify-content-center">
                                            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=<?= urlencode($driver['name']) ?>"
                                                 class="driver-avatar" alt="">
                                            <div style="text-align:left;">
                                                <div style="font-weight:600;color:#f1f5f9;"><?= htmlspecialchars($driver['name']) ?></div>
                                                <div style="font-size:0.75rem;color:#94a3b8;"><?= htmlspecialchars($driver['email'] ?? '') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($driver['car_model'] ?? '—') ?></td>
                                    <td>
                                        <span class="car-type-badge <?= $typeClass ?>">
                                            <?= strtoupper($driver['car_type'] ?? 'uberx') ?>
                                        </span>
                                    </td>
                                    <td style="font-family:monospace;color:#67e8f9;"><?= htmlspecialchars($driver['plate'] ?? '—') ?></td>
                                    <td>
                                        <div class="rating-stars">
                                            <?= str_repeat('★', $stars) . str_repeat('☆', 5 - $stars) ?>
                                        </div>
                                        <div style="font-size:0.78rem;color:#94a3b8;"><?= number_format(floatval($driver['rating'] ?? 5), 1) ?></div>
                                    </td>
                                    <td style="color:#a5f3fc;font-weight:600;"><?= intval($driver['total_trips'] ?? 0) ?></td>
                                    <td>
                                        <span class="contact-number">
                                            <i class="fas fa-phone-alt"></i>
                                            <?= htmlspecialchars($driver['phone']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge <?= $isActive ? 'status-active' : 'status-inactive' ?>">
                                            <i class="fas fa-circle" style="font-size:0.6rem;"></i>
                                            <?= $isActive ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div id="thumb-map-<?= $i ?>" class="thumb-map">
                                            <div class="thumb-map-loading">
                                                <div class="spinner"></div>
                                                <small>Loading...</small>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>

                    <!-- Hospitals Table -->
                    <div class="hospital-table-wrapper px-3 pb-4 mt-4">
                        <div class="d-flex justify-content-between align-items-center p-3" style="border-bottom:1px solid rgba(255,255,255,0.1);">
                            <div>
                                <h2 style="color:#fff;font-size:1.4rem;margin-bottom:4px;font-family:'Orbitron',sans-serif;">
                                    <i class="fas fa-hospital me-2" style="color:#22d3ee;"></i>Nearby Hospitals
                                </h2>
                                <p style="color:#94a3b8;margin:0;font-size:0.9rem;">Interactive hospital map markers</p>
                            </div>
                        </div>
                        <?php if ($hospitalError): ?>
                            <div class="alert alert-danger m-3" style="background:rgba(248,113,113,0.12);color:#fecaca;border:1px solid rgba(248,113,113,0.35);">
                                <strong>Unable to load hospitals:</strong> <?= htmlspecialchars($hospitalError) ?>
                            </div>
                        <?php elseif (empty($hospitals)): ?>
                            <div class="alert alert-warning m-3" style="background:rgba(248,209,99,0.12);color:#fef08a;border:1px solid rgba(248,209,99,0.35);">
                                No hospital records found in the database.
                            </div>
                        <?php else: ?>
                        <table class="data-table mt-2">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th>Phone</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hospitals as $hospital): ?>
                                <tr>
                                    <td><?= htmlspecialchars($hospital['id']) ?></td>
                                    <td><?= htmlspecialchars($hospital['name']) ?></td>
                                    <td>
                                        <div id="hospital-map-<?= htmlspecialchars($hospital['id']) ?>" class="thumb-map">
                                            <div class="thumb-map-loading">
                                                <div class="spinner"></div>
                                                <small>Loading...</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="contact-number">
                                            <i class="fas fa-phone-alt"></i>
                                            <?= htmlspecialchars($hospital['phone']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>

                </div><!-- /.emergency-card -->
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ EMERGENCY MODAL ═══════════════════ -->
<div id="emergencyBackdrop" class="emergency-modal-backdrop" aria-hidden="true">
    <div class="emergency-modal" role="dialog" aria-modal="true">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <h2><i class="fas fa-exclamation-triangle me-2"></i>Car Accident Emergency</h2>
                <div id="modalDriverName" style="color:#ffdede;font-weight:700;font-size:1.1rem;">Driver Name</div>
                <div id="modalDriverPhone" style="color:#22d3ee;font-weight:500;margin-top:0.4rem;">
                    <i class="fas fa-phone-alt"></i> Phone Number
                </div>
            </div>
            <button id="dismissEmergency" class="btn btn-light" style="border-radius:999px;font-weight:600;">
                <i class="fas fa-times me-1"></i>Dismiss
            </button>
        </div>
        <div id="modalMap" class="modal-map">
            <div id="modalMapLoading" class="thumb-map-loading">
                <div class="spinner"></div>
                <small>Loading map...</small>
            </div>
        </div>
        <div id="modalHospitalWarning" style="color:#fef08a;font-weight:700;margin-top:1rem;font-size:1rem;"></div>
        <div id="modalCallStatus" class="modal-call-status">Ready to route the nearest hospital and driver support.</div>
        <div id="modalHospitalsList" class="table-responsive mt-3" style="display:none;">
            <table class="data-table">
                <thead>
                    <tr><th>Hospital</th><th>Phone</th></tr>
                </thead>
                <tbody id="modalHospitalsTableBody"></tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3 gap-2">
            <button id="callDriver" class="danger-btn btn-call-driver">
                <i class="fas fa-phone"></i> Call Driver
            </button>
            <button id="callHospital" class="danger-btn btn-call-hospital">
                <i class="fas fa-hospital"></i> Call Nearest Hospital
            </button>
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

<script src="bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Pass PHP data to JS
    const hospitals = <?php echo json_encode($hospitals, JSON_HEX_TAG); ?>;

    // Build drivers array from table rows (with lat/lng from data attrs)
    const driverRows = document.querySelectorAll('tr[data-driver-id]');
    const drivers = Array.from(driverRows).map(row => ({
        id:    row.dataset.driverId,
        name:  row.dataset.name,
        phone: row.dataset.phone,
        lat:   parseFloat(row.dataset.lat),
        lng:   parseFloat(row.dataset.lng)
    }));

    const hospitalIcon = L.icon({
        iconUrl: 'hospital-svgrepo-com.svg',
        iconSize: [32, 40],
        iconAnchor: [16, 40],
        popupAnchor: [0, -38]
    });

    const defaultDriverIcon = L.icon({
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [0, -36]
    });

    // Init thumbnail maps
    document.addEventListener('DOMContentLoaded', () => {
        drivers.forEach((d, i) => {
            const el = document.getElementById('thumb-map-' + i);
            if (!el) return;
            setTimeout(() => {
                const loadEl = el.querySelector('.thumb-map-loading');
                if (loadEl) loadEl.style.display = 'none';
                const map = L.map('thumb-map-' + i, {
                    zoomControl: false, attributionControl: false,
                    dragging: false, scrollWheelZoom: false,
                    doubleClickZoom: false, boxZoom: false, keyboard: false
                }).setView([d.lat, d.lng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
                L.marker([d.lat, d.lng]).addTo(map).bindPopup(d.name);
                setTimeout(() => map.invalidateSize(), 200);
            }, 400 + i * 100);
        });

        hospitals.forEach(h => {
            const id = 'hospital-map-' + h.id;
            const el = document.getElementById(id);
            if (!el) return;
            setTimeout(() => {
                const loadEl = el.querySelector('.thumb-map-loading');
                if (loadEl) loadEl.style.display = 'none';
                const lat = parseFloat(h.lat), lng = parseFloat(h.lng);
                if (!isFinite(lat) || !isFinite(lng)) {
                    el.innerHTML = '<div style="color:#f8fafc;padding:1rem;text-align:center;">Location unavailable</div>';
                    return;
                }
                const map = L.map(id, {
                    zoomControl: false, attributionControl: false,
                    dragging: false, scrollWheelZoom: false,
                    doubleClickZoom: false, boxZoom: false, keyboard: false
                }).setView([lat, lng], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
                L.marker([lat, lng], {icon: hospitalIcon}).addTo(map)
                    .bindTooltip(`${h.name}: ${h.phone}`, {direction:'top', offset:[0,-10], opacity:0.9});
                setTimeout(() => map.invalidateSize(), 200);
            }, 500);
        });
    });

    // ── Emergency Modal ──
    let modalMap = null;
    const backdrop       = document.getElementById('emergencyBackdrop');
    const modalDriverName  = document.getElementById('modalDriverName');
    const modalDriverPhone = document.getElementById('modalDriverPhone');
    const dismissBtn     = document.getElementById('dismissEmergency');
    const callDriverBtn  = document.getElementById('callDriver');
    const callHospitalBtn= document.getElementById('callHospital');
    const mimicBtn       = document.getElementById('mimicBtn');

    function getDistance(lat1, lng1, lat2, lng2) {
        const rad = Math.PI / 180;
        const dLat = (lat2-lat1)*rad, dLng = (lng2-lng1)*rad;
        const a = Math.sin(dLat/2)**2 + Math.cos(lat1*rad)*Math.cos(lat2*rad)*Math.sin(dLng/2)**2;
        return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    function renderEmergencyHospitals(driver) {
        if (!hospitals || hospitals.length === 0) {
            document.getElementById('modalHospitalWarning').textContent = 'No hospital data available.';
            document.getElementById('modalHospitalsList').style.display = 'none';
            return;
        }
        const nearest = hospitals.reduce((best, h) => {
            const dist = getDistance(driver.lat, driver.lng, parseFloat(h.lat), parseFloat(h.lng));
            return (!best || dist < best.dist) ? {h, dist} : best;
        }, null);

        if (nearest) {
            document.getElementById('modalHospitalWarning').textContent =
                `Nearest hospital: ${nearest.h.name} — ${nearest.h.phone}`;
            callHospitalBtn.dataset.phone = nearest.h.phone || '';
        }

        const tbody = document.getElementById('modalHospitalsTableBody');
        tbody.innerHTML = '';
        hospitals.forEach(h => {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${h.name}</td><td>${h.phone}</td>`;
            tbody.appendChild(tr);
        });
        document.getElementById('modalHospitalsList').style.display = 'block';
    }

    function openEmergencyFor(driver) {
        document.documentElement.classList.add('emergency-overlay-border');
        document.body.classList.add('emergency-active');
        backdrop.classList.add('show');
        modalDriverName.textContent = driver.name + ' — (' + driver.lat.toFixed(4) + ', ' + driver.lng.toFixed(4) + ')';
        modalDriverPhone.innerHTML = '<i class="fas fa-phone-alt"></i> ' + driver.phone;
        callDriverBtn.dataset.phone = driver.phone || '';
        callDriverBtn.dataset.driverName = driver.name || '';
        renderEmergencyHospitals(driver);
        setCallState('idle');

        setTimeout(() => {
            if (modalMap) { try { modalMap.remove(); } catch(e){} modalMap = null; }
            document.getElementById('modalMapLoading').style.display = 'none';
            modalMap = L.map('modalMap').setView([driver.lat, driver.lng], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(modalMap);
            L.marker([driver.lat, driver.lng], {icon: defaultDriverIcon})
                .addTo(modalMap)
                .bindPopup(`<strong>${driver.name}</strong><br>${driver.phone}`)
                .openPopup();
            hospitals.forEach(h => {
                L.marker([parseFloat(h.lat), parseFloat(h.lng)], {icon: hospitalIcon})
                    .addTo(modalMap)
                    .bindTooltip(`${h.name} - ${h.phone}`, {direction:'top', offset:[0,-10], opacity:0.9});
            });
            setTimeout(() => modalMap.invalidateSize(), 150);
        }, 120);
    }

    function closeEmergency() {
        backdrop.classList.remove('show');
        document.documentElement.classList.remove('emergency-overlay-border');
        document.body.classList.remove('emergency-active');
        document.querySelector('.emergency-modal').classList.remove('calling-driver','calling-hospital');
        if (modalMap) { try { modalMap.remove(); } catch(e){} modalMap = null; }
        document.getElementById('modalMap').innerHTML =
            '<div id="modalMapLoading" class="thumb-map-loading"><div class="spinner"></div><small>Loading map...</small></div>';
        document.getElementById('modalCallStatus').textContent = 'Ready to route the nearest hospital and driver support.';
        callDriverBtn.textContent = 'Call Driver';
        callDriverBtn.disabled = false;
        callHospitalBtn.textContent = 'Call Nearest Hospital';
        callHospitalBtn.disabled = false;
        mimicBtn.style.display = 'inline-block';
    }

    function setCallState(type) {
        const modal = document.querySelector('.emergency-modal');
        modal.classList.remove('calling-driver','calling-hospital');
        if (type === 'driver') {
            modal.classList.add('calling-driver');
            document.getElementById('modalCallStatus').textContent = `Calling ${callDriverBtn.dataset.driverName || 'driver'}...`;
        } else if (type === 'hospital') {
            modal.classList.add('calling-hospital');
            document.getElementById('modalCallStatus').textContent = `Calling hospital ${callHospitalBtn.dataset.phone || ''}...`;
        } else {
            document.getElementById('modalCallStatus').textContent = 'Ready to route the nearest hospital and driver support.';
        }
    }

    function playEmergencyTone() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine'; osc.frequency.value = 880;
            gain.gain.value = 0.12;
            osc.connect(gain); gain.connect(ctx.destination);
            osc.start(); osc.stop(ctx.currentTime + 1);
        } catch(e) {}
    }

    mimicBtn.addEventListener('click', () => {
        mimicBtn.style.display = 'none';
        const target = drivers[0] || { name: 'Demo Driver', phone: '000', lat: <?= $defaultLat ?>, lng: <?= $defaultLng ?> };
        setTimeout(() => { playEmergencyTone(); openEmergencyFor(target); }, 3000);
    });

    dismissBtn.addEventListener('click', closeEmergency);

    callDriverBtn.addEventListener('click', () => {
        setCallState('driver');
        callDriverBtn.textContent = `Calling ${callDriverBtn.dataset.phone || 'Driver'}...`;
        callDriverBtn.disabled = true;
        callHospitalBtn.disabled = false;
        setTimeout(() => { setCallState('idle'); callDriverBtn.textContent = 'Call Driver'; callDriverBtn.disabled = false; }, 3000);
    });

    callHospitalBtn.addEventListener('click', () => {
        setCallState('hospital');
        callHospitalBtn.textContent = `Calling ${callHospitalBtn.dataset.phone || 'Hospital'}...`;
        callHospitalBtn.disabled = true;
        callDriverBtn.disabled = false;
        setTimeout(() => { setCallState('idle'); callHospitalBtn.textContent = 'Call Nearest Hospital'; callHospitalBtn.disabled = false; }, 3000);
    });
</script>
</body>
</html>
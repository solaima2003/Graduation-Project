<?php
session_start();
include("connection.php");
$id = $_GET['id'];
$query = "SELECT * FROM passengers WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$id]);
$passenger = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$passenger) {
    echo "<script>alert('Passenger not found!'); window.location.href='added_passengers.php';</script>";
    exit;
}

// Fetch active drivers for dropdown
$driversStmt = $conn->query("SELECT id, name, car_type, car_model, rating FROM drivers WHERE is_active = 1 ORDER BY rating DESC");
$driversList = $driversStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — Edit Booking</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        .edit-hero {
            background: linear-gradient(135deg, rgba(31,41,58,0.95), rgba(44,71,102,0.95));
            min-height: 40vh;
            display: flex;
            align-items: center;
            margin-top: 80px;
        }
        .edit-form-section {
            padding: 60px 0;
            background: linear-gradient(135deg, rgba(31,41,58,0.95), rgba(44,71,102,0.95));
        }
        .edit-form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            margin-bottom: 40px;
        }
        .edit-form-card h2 {
            color: #1f293a;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }
        .section-title {
            color: #2c4766;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            border-bottom: 2px solid #00bcd4;
            padding-bottom: 8px;
            margin: 30px 0 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            color: #1f293a;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
        }
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            width: 100%;
        }
        .form-control:focus {
            border-color: #00bcd4;
            box-shadow: 0 0 0 0.2rem rgba(0,188,212,0.25);
            outline: none;
        }
        .form-control[readonly], .field-readonly {
            background-color: #f0f4f8 !important;
            color: #7a8b9a !important;
            cursor: not-allowed !important;
            border-color: #dde3ea !important;
        }
        select.form-control { background: white; appearance: auto; }
        .readonly-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: #fef3cd; color: #856404;
            border: 1px solid #ffc107;
            padding: 3px 10px; border-radius: 20px;
            font-size: 0.72rem; font-weight: 600;
        }
        .auto-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: #e8f5e9; color: #2e7d32;
            border: 1px solid #81c784;
            padding: 3px 10px; border-radius: 20px;
            font-size: 0.72rem; font-weight: 600;
        }

        /* ── Map layout (same as book_trip) ── */
        .map-edit-layout {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 24px;
            align-items: start;
        }
        #edit-map {
            width: 100%;
            height: 420px;
            border-radius: 14px;
            border: 2px solid #dde3ea;
        }
        .map-sidebar {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .map-instruction {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.83rem;
            color: #0369a1;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .coords-display {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 16px;
        }
        .coords-display .cd-label {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .coords-display .cd-value {
            font-family: monospace;
            font-size: 0.82rem;
            color: #334155;
        }
        /* Recalculated stats cards */
        .recalc-cards {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
        }
        .recalc-card {
            border-radius: 10px;
            padding: 12px;
            text-align: center;
            transition: all 0.3s;
        }
        .rc-dist  { background:#f0f9ff; border:1px solid #bae6fd; }
        .rc-dur   { background:#fdf4ff; border:1px solid #e9d5ff; }
        .rc-price { background:#f0fdf4; border:1px solid #86efac; }
        .recalc-card .rc-label { font-size:0.7rem; color:#64748b; text-transform:uppercase; margin-bottom:3px; }
        .recalc-card .rc-value { font-size:1rem; font-weight:700; }
        .rc-dist  .rc-value { color:#0284c7; }
        .rc-dur   .rc-value { color:#7c3aed; }
        .rc-price .rc-value { color:#15803d; }
        .recalc-card.updated { animation: popIn 0.3s ease; }
        @keyframes popIn {
            0%   { transform: scale(0.95); }
            60%  { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        /* Reset map button */
        .reset-map-btn {
            background: #f1f5f9; border: 1px solid #cbd5e1;
            color: #475569; padding: 8px 16px;
            border-radius: 8px; font-size: 0.82rem;
            font-weight: 600; cursor: pointer;
            transition: all 0.2s;
            font-family: 'Poppins', sans-serif;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .reset-map-btn:hover { background:#e2e8f0; color:#1e293b; }

        /* VANET cards */
        .vanet-card-row { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 8px; }
        .vanet-card { flex:1; min-width:110px; border-radius:12px; padding:14px 16px; text-align:center; }
        .vanet-card .vc-label { font-size:0.72rem; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:6px; }
        .vanet-card .vc-value { font-size:1rem; font-weight:700; }
        .vc-quality { background:#e8f5e9; border:1px solid #a5d6a7; }
        .vc-quality .vc-value { color:#2e7d32; }
        .vc-delay   { background:#fff3e0; border:1px solid #ffcc80; }
        .vc-delay   .vc-value { color:#e65100; }
        .vc-nearest { background:#f3e5f5; border:1px solid #ce93d8; }
        .vc-nearest .vc-value { color:#7b1fa2; }

        /* Info cards (original trip data) */
        .info-card-row { display:flex; gap:12px; margin-bottom:20px; flex-wrap:wrap; }
        .info-card { flex:1; min-width:100px; background:#f0f9ff; border:1px solid #bae6fd; border-radius:12px; padding:14px 16px; text-align:center; }
        .info-card .ic-label { font-size:0.72rem; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:4px; }
        .info-card .ic-value { font-size:1.05rem; font-weight:700; color:#0284c7; }

        /* Buttons */
        .submit-btn {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border:none; color:white; padding:14px 38px; border-radius:50px;
            font-size:17px; font-weight:600; cursor:pointer; transition:all 0.3s;
            font-family:'Poppins',sans-serif; margin-right:12px;
        }
        .submit-btn:hover { transform:translateY(-2px); box-shadow:0 10px 20px rgba(0,188,212,0.3); }
        .delete-btn {
            background: linear-gradient(135deg,#f44336,#d32f2f);
            border:none; color:white; padding:14px 38px; border-radius:50px;
            font-size:17px; font-weight:600; cursor:pointer; transition:all 0.3s;
            font-family:'Poppins',sans-serif; text-decoration:none; display:inline-block;
        }
        .delete-btn:hover { transform:translateY(-2px); box-shadow:0 10px 20px rgba(244,67,54,0.3); color:white; text-decoration:none; }
        .back-btn {
            background:linear-gradient(135deg,#6c757d,#5a6268);
            border:none; color:white; padding:10px 22px; border-radius:50px;
            font-size:15px; font-weight:600; cursor:pointer; transition:all 0.3s;
            text-decoration:none; display:inline-block;
            font-family:'Poppins',sans-serif; margin-bottom:28px;
        }
        .back-btn:hover { transform:translateY(-2px); color:white; text-decoration:none; }
        .hero-content-edit h1 { font-family:'Orbitron',sans-serif; font-weight:800; color:white; font-size:2.8rem; margin-bottom:12px; }
        .hero-content-edit p  { font-family:'Poppins',sans-serif; color:rgba(255,255,255,0.85); font-size:1.05rem; }

        @media(max-width:900px) {
            .map-edit-layout { grid-template-columns:1fr; }
            #edit-map { height:320px; }
            .recalc-cards { grid-template-columns:1fr 1fr 1fr; }
        }
        @media(max-width:576px) {
            .edit-form-card { padding:20px 14px; }
            .submit-btn, .delete-btn { width:100%; margin-bottom:12px; margin-right:0; }
            .recalc-cards { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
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
                       href="#"
                       role="button"
                       data-bs-toggle="dropdown">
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

                        <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>
                        <li>
                            <a class="dropdown-item" href="admin.php">
                                <i class="fas fa-user-shield"></i>
                                Admin
                            </a>
                        </li>
                        <?php endif; ?>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <a class="dropdown-item text-danger"
                               href="logout.php">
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

    <!-- Hero -->
    <section class="edit-hero">
        <div class="container">
            <div class="col-lg-8">
                <div class="hero-content-edit">
                    <h1><i class="fas fa-edit me-3"></i>Edit Booking</h1>
                    <p><i class="fas fa-map-marked-alt me-2"></i>Update passenger info, reassign driver, or change the route on the map</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Form -->
    <section class="edit-form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="edit-form-card">
                        <h2><i class="fas fa-user-edit me-3"></i>Update Passenger Information</h2>

                        <a href="added_passengers.php" class="back-btn">
                            <i class="fas fa-arrow-left me-2"></i>Back to Passengers
                        </a>

                        <form method="post" id="edit-form">
                            <input type="hidden" name="id"          value="<?= $passenger['id'] ?>">
                            <input type="hidden" name="location"    id="h-location"    value="<?= htmlspecialchars($passenger['location']) ?>">
                            <input type="hidden" name="destination" id="h-destination" value="<?= htmlspecialchars($passenger['destination']) ?>">
                            <input type="hidden" name="price"       id="h-price"       value="<?= htmlspecialchars($passenger['price']) ?>">
                            <input type="hidden" name="distance"    id="h-distance"    value="<?= htmlspecialchars($passenger['distance']) ?>">
                            <input type="hidden" name="duration"    id="h-duration"    value="<?= htmlspecialchars($passenger['duration']) ?>">

                            <!-- ══ 1. Passenger Info ══ -->
                            <div class="section-title"><i class="fas fa-user"></i> Passenger Information</div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-user me-1"></i> Full Name</label>
                                        <input type="text" class="form-control" name="name"
                                               value="<?= htmlspecialchars($passenger['name']) ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-phone me-1"></i> Phone Number</label>
                                        <input type="text" class="form-control" name="phone"
                                               value="<?= htmlspecialchars($passenger['phone']) ?>" required>
                                    </div>
                                </div>
                            </div>

                            <!-- ══ 2. Booking Time ══ -->
                            <div class="section-title"><i class="fas fa-calendar-alt"></i> Booking Time</div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-clock me-1"></i> Car Arrival Time</label>
                                        <input type="time" class="form-control" name="car_arrival_time"
                                               value="<?= htmlspecialchars(substr($passenger['car_arrival_time'],0,5)) ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-calendar me-1"></i> Booking Date</label>
                                        <input type="date" class="form-control" name="booking_date"
                                               value="<?= htmlspecialchars($passenger['booking_date']) ?>" required>
                                    </div>
                                </div>
                            </div>

                            <!-- ══ 3. Route — Interactive Map ══ -->
                            <div class="section-title">
                                <i class="fas fa-route"></i> Trip Route
                                <span style="font-size:0.78rem; color:#64748b; font-weight:400;">
                                    — Click the map to change pickup &amp; destination. Price recalculates automatically.
                                </span>
                            </div>

                            <!-- Computed stats (live-updating) -->
                            <div class="recalc-cards" style="margin-bottom:16px;">
                                <div class="recalc-card rc-dist" id="rc-dist">
                                    <div class="rc-label"><i class="fas fa-road me-1"></i>Distance</div>
                                    <div class="rc-value" id="rc-dist-val"><?= htmlspecialchars($passenger['distance']) ?> km</div>
                                </div>
                                <div class="recalc-card rc-dur" id="rc-dur">
                                    <div class="rc-label"><i class="fas fa-hourglass-half me-1"></i>Duration</div>
                                    <div class="rc-value" id="rc-dur-val"><?= htmlspecialchars($passenger['duration']) ?></div>
                                </div>
                                <div class="recalc-card rc-price" id="rc-price">
                                    <div class="rc-label"><i class="fas fa-dollar-sign me-1"></i>Price</div>
                                    <div class="rc-value" id="rc-price-val">$<?= htmlspecialchars($passenger['price']) ?></div>
                                </div>
                            </div>

                            <div class="map-edit-layout">
                                <!-- Map -->
                                <div>
                                    <div id="edit-map"></div>
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:8px;">
                                        <div style="font-size:0.78rem; color:#6c757d; display:flex; gap:14px;">
                                            <span><i class="fas fa-circle" style="color:#22c55e; font-size:9px;"></i> Pickup (1st click)</span>
                                            <span><i class="fas fa-circle" style="color:#ef4444; font-size:9px;"></i> Destination (2nd click)</span>
                                        </div>
                                        <button type="button" class="reset-map-btn" id="reset-map-btn">
                                            <i class="fas fa-undo"></i> Reset Route
                                        </button>
                                    </div>
                                </div>
                                <!-- Sidebar coords -->
                                <div class="map-sidebar">
                                    <div class="map-instruction">
                                        <i class="fas fa-info-circle" style="margin-top:2px; flex-shrink:0;"></i>
                                        <span>Click once on the map to set a new <strong>pickup point</strong>, then click again to set the <strong>destination</strong>. The route and price will update automatically.</span>
                                    </div>
                                    <div class="coords-display">
                                        <div class="cd-label"><i class="fas fa-map-marker-alt me-1" style="color:#22c55e;"></i> Pickup</div>
                                        <div class="cd-value" id="cd-pickup"><?= htmlspecialchars($passenger['location']) ?></div>
                                    </div>
                                    <div class="coords-display">
                                        <div class="cd-label"><i class="fas fa-flag-checkered me-1" style="color:#ef4444;"></i> Destination</div>
                                        <div class="cd-value" id="cd-dest"><?= htmlspecialchars($passenger['destination']) ?></div>
                                    </div>
                                    <div id="recalc-status" style="display:none; background:#fff3cd; border:1px solid #ffc107; border-radius:8px; padding:10px 14px; font-size:0.82rem; color:#856404;">
                                        <i class="fas fa-sync-alt fa-spin me-1"></i> Recalculating route...
                                    </div>
                                    <div id="recalc-done" style="display:none; background:#d1fae5; border:1px solid #6ee7b7; border-radius:8px; padding:10px 14px; font-size:0.82rem; color:#065f46;">
                                        <i class="fas fa-check-circle me-1"></i> Route updated! Save to confirm.
                                    </div>
                                </div>
                            </div>

                            <!-- ══ 4. Ride Type ══ -->
                            <div class="section-title"><i class="fas fa-car"></i> Ride Type</div>
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label><i class="fas fa-car-side me-1"></i> Ride Type</label>
                                        <select class="form-control" id="ride_type" name="ride_type">
                                            <option value="uberx"     data-mult="1.0" <?= ($passenger['ride_type']==='uberx')     ? 'selected':'' ?>>🚗 UberX — Standard</option>
                                            <option value="uberxl"    data-mult="1.5" <?= ($passenger['ride_type']==='uberxl')    ? 'selected':'' ?>>🚙 UberXL — ×1.5</option>
                                            <option value="uberblack" data-mult="2.2" <?= ($passenger['ride_type']==='uberblack') ? 'selected':'' ?>>🖤 Uber Black — ×2.2</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- ══ 5. Driver ══ -->
                            <div class="section-title"><i class="fas fa-user-tie"></i> Driver Assignment</div>
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label><i class="fas fa-id-badge me-1"></i> Assign Driver</label>
                                        <select class="form-control" id="driver_id" name="driver_id">
                                            <option value="">— No driver assigned —</option>
                                            <?php foreach ($driversList as $d): ?>
                                                <option value="<?= $d['id'] ?>"
                                                        data-name="<?= htmlspecialchars($d['name']) ?>"
                                                    <?= ((string)$passenger['driver_id']===(string)$d['id']) ? 'selected':'' ?>>
                                                    <?= htmlspecialchars($d['name']) ?> (<?= htmlspecialchars($d['car_type']) ?> · ⭐<?= $d['rating'] ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label><i class="fas fa-user me-1"></i> Driver Name
                                            <span class="auto-badge"><i class="fas fa-magic"></i> Auto-filled</span>
                                        </label>
                                        <input type="text" class="form-control field-readonly" id="driver_name_display" readonly
                                               value="<?= htmlspecialchars($passenger['driver_name']) ?>">
                                        <input type="hidden" name="driver_name" id="driver_name_hidden"
                                               value="<?= htmlspecialchars($passenger['driver_name']) ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- ══ 6. VANET (read-only) ══ -->
                            <div class="section-title">
                                <i class="fas fa-network-wired"></i> VANET / Network Info
                                <span class="readonly-badge"><i class="fas fa-lock"></i> Auto on booking</span>
                            </div>
                            <div class="vanet-card-row">
                                <div class="vanet-card vc-quality">
                                    <div class="vc-label"><i class="fas fa-signal me-1"></i> Network Quality</div>
                                    <div class="vc-value"><?= htmlspecialchars($passenger['network_quality'] ?? '—') ?></div>
                                </div>
                                <div class="vanet-card vc-delay">
                                    <div class="vc-label"><i class="fas fa-tachometer-alt me-1"></i> VANET Delay</div>
                                    <div class="vc-value"><?= htmlspecialchars($passenger['vanet_delay'] ?? '—') ?> ms</div>
                                </div>
                                <div class="vanet-card vc-nearest">
                                    <div class="vc-label"><i class="fas fa-car me-1"></i> Nearest Car</div>
                                    <div class="vc-value"><?= htmlspecialchars($passenger['nearest_car'] ?: '—') ?></div>
                                </div>
                            </div>

                            <!-- ══ Buttons ══ -->
                            <div class="text-center mt-5">
                                <button type="submit" name="edit_data" class="submit-btn">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                                <a href="delete_passenger.php?id=<?= $passenger['id'] ?>" class="delete-btn"
                                   onclick="return confirm('Are you sure you want to delete this booking?')">
                                    <i class="fas fa-trash me-2"></i>Delete Record
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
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
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
    // ── Constants ────────────────────────────────────────────────
    const COST_PER_KM = 2;

    // ── Parse coords from "lat, lon" string ─────────────────────
    function parseCoords(str) {
        if (!str) return null;
        const p = str.split(',').map(s => parseFloat(s.trim()));
        return (p.length >= 2 && !isNaN(p[0]) && !isNaN(p[1])) ? p : null;
    }

    // ── Reverse Geocoding via Nominatim ─────────────────────────
    async function reverseGeocode(lat, lng) {
        try {
            const res  = await fetch(
                `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`,
                { headers: { 'Accept-Language': 'en' } }
            );
            const data = await res.json();
            if (!data || data.error) return `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            const a = data.address || {};
            const parts = [
                a.road || a.pedestrian || a.footway || a.path,
                a.neighbourhood || a.suburb || a.quarter,
                a.city || a.town || a.village || a.county
            ].filter(Boolean);
            return parts.length > 0
                ? parts.join(', ')
                : (data.display_name || `${lat.toFixed(5)}, ${lng.toFixed(5)}`);
        } catch(e) {
            return `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        }
    }
    // ────────────────────────────────────────────────────────────

    // ── State ────────────────────────────────────────────────────
    let markers    = [];   // [pickupMarker, destMarker]
    let routeLayer = null;
    let currentLoc  = parseCoords(<?= json_encode($passenger['location']) ?>);
    let currentDest = parseCoords(<?= json_encode($passenger['destination']) ?>);

    // ── Map init ─────────────────────────────────────────────────
    const map = L.map('edit-map', { scrollWheelZoom: false });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    const greenIcon = L.icon({ iconUrl:'https://maps.google.com/mapfiles/ms/icons/green-dot.png', iconSize:[32,32], iconAnchor:[16,32] });
    const redIcon   = L.icon({ iconUrl:'https://maps.google.com/mapfiles/ms/icons/red-dot.png',   iconSize:[32,32], iconAnchor:[16,32] });

    // Draw existing route on load — also resolve place names
    async function initRoute() {
        if (!currentLoc || !currentDest) return;
        addMarker(currentLoc, 'pickup');
        addMarker(currentDest, 'dest');
        drawRoute(currentLoc, currentDest);
        map.fitBounds(L.latLngBounds([currentLoc, currentDest]), { padding:[30,30] });

        // Resolve names from stored coords
        document.getElementById('cd-pickup').textContent = '📍 Locating...';
        document.getElementById('cd-dest').textContent   = '🏁 Locating...';
        const [pickupName, destName] = await Promise.all([
            reverseGeocode(currentLoc[0],  currentLoc[1]),
            reverseGeocode(currentDest[0], currentDest[1])
        ]);
        document.getElementById('cd-pickup').textContent = pickupName;
        document.getElementById('cd-dest').textContent   = destName;
    }

    function addMarker(latlng, type) {
        const icon   = type === 'pickup' ? greenIcon : redIcon;
        const idx    = type === 'pickup' ? 0 : 1;
        const label  = type === 'pickup' ? '📍 Pickup' : '🏁 Destination';
        if (markers[idx]) map.removeLayer(markers[idx]);
        markers[idx] = L.marker(latlng, { icon }).addTo(map).bindPopup(label);
    }

    async function drawRoute(loc, dest) {
        if (routeLayer) map.removeLayer(routeLayer);
        try {
            const url = `https://router.project-osrm.org/route/v1/driving/${loc[1]},${loc[0]};${dest[1]},${dest[0]}?overview=full&geometries=geojson`;
            const res  = await fetch(url);
            const data = await res.json();
            if (data.routes && data.routes[0]) {
                const coords = data.routes[0].geometry.coordinates.map(c => [c[1],c[0]]);
                routeLayer = L.polyline(coords, { color:'#00bcd4', weight:4, opacity:0.85 }).addTo(map);
                return data.routes[0];
            }
        } catch(e) {
            // fallback straight line
            routeLayer = L.polyline([loc, dest], { color:'#00bcd4', weight:3, dashArray:'6,6' }).addTo(map);
        }
        return null;
    }

    // ── Map click: set pickup then destination ───────────────────
    let clickPhase = (currentLoc && currentDest) ? 2 : 0; // 0=need pickup, 1=need dest, 2=complete

    map.on('click', async function(e) {
        // If route is complete, restart from pickup
        if (clickPhase === 2) {
            clickPhase = 0;
            if (markers[1]) { map.removeLayer(markers[1]); markers[1] = null; }
            if (routeLayer) { map.removeLayer(routeLayer); routeLayer = null; }
            currentDest = null;
            document.getElementById('cd-dest').textContent = '—';
            document.getElementById('h-destination').value = '';
            document.getElementById('recalc-done').style.display = 'none';
        }

        const latlng = [e.latlng.lat, e.latlng.lng];
        const coordStr = `${e.latlng.lat.toFixed(6)}, ${e.latlng.lng.toFixed(6)}`;

        if (clickPhase === 0) {
            // First click = pickup
            currentLoc = latlng;
            addMarker(latlng, 'pickup');
            document.getElementById('cd-pickup').textContent = '📍 Locating...';
            document.getElementById('h-location').value = coordStr;   // raw coords → PHP
            reverseGeocode(e.latlng.lat, e.latlng.lng).then(name => {
                document.getElementById('cd-pickup').textContent = name;
            });
            clickPhase = 1;

        } else if (clickPhase === 1) {
            // Second click = destination → calculate
            currentDest = latlng;
            addMarker(latlng, 'dest');
            document.getElementById('cd-dest').textContent = '🏁 Locating...';
            document.getElementById('h-destination').value = coordStr;  // raw coords → PHP
            reverseGeocode(e.latlng.lat, e.latlng.lng).then(name => {
                document.getElementById('cd-dest').textContent = name;
            });
            clickPhase = 2;

            // Show loading
            document.getElementById('recalc-status').style.display = 'block';
            document.getElementById('recalc-done').style.display   = 'none';

            const route = await drawRoute(currentLoc, currentDest);
            map.fitBounds(L.latLngBounds([currentLoc, currentDest]), { padding:[30,30] });

            if (route) {
                const distKm  = parseFloat((route.distance / 1000).toFixed(2));
                const durSec  = route.duration; // seconds
                const mult    = getMultiplier();
                const price   = parseFloat((distKm * COST_PER_KM * mult).toFixed(2));

                // duration → HH:MM:SS (same format as DB TIME column)
                const hh = String(Math.floor(durSec / 3600)).padStart(2,'0');
                const mm = String(Math.floor((durSec % 3600) / 60)).padStart(2,'0');
                const ss = String(Math.floor(durSec % 60)).padStart(2,'0');
                const durStr = `${hh}:${mm}:${ss}`;

                // Update hidden inputs
                document.getElementById('h-distance').value = distKm;
                document.getElementById('h-duration').value = durStr;
                document.getElementById('h-price').value    = price;

                // Update display cards with animation
                updateCard('rc-dist',  'rc-dist-val',  `${distKm} km`);
                updateCard('rc-dur',   'rc-dur-val',   durStr);
                updateCard('rc-price', 'rc-price-val', `$${price}`);
            }

            document.getElementById('recalc-status').style.display = 'none';
            document.getElementById('recalc-done').style.display   = 'block';
        }
    });

    function updateCard(cardId, valId, text) {
        const card = document.getElementById(cardId);
        document.getElementById(valId).textContent = text;
        card.classList.remove('updated');
        void card.offsetWidth; // reflow to restart animation
        card.classList.add('updated');
    }

    function getMultiplier() {
        const sel = document.getElementById('ride_type');
        return parseFloat(sel.options[sel.selectedIndex].getAttribute('data-mult')) || 1.0;
    }

    // Recalc price when ride type changes (only if route exists)
    document.getElementById('ride_type').addEventListener('change', function() {
        const dist = parseFloat(document.getElementById('h-distance').value);
        if (!dist) return;
        const price = parseFloat((dist * COST_PER_KM * getMultiplier()).toFixed(2));
        document.getElementById('h-price').value = price;
        updateCard('rc-price', 'rc-price-val', `$${price}`);
    });

    // Reset route button
    document.getElementById('reset-map-btn').addEventListener('click', function() {
        markers.forEach(m => { if(m) map.removeLayer(m); });
        markers = [];
        if (routeLayer) map.removeLayer(routeLayer);
        routeLayer = null;
        clickPhase = 0;
        currentLoc = currentDest = null;

        // Reset to original DB values
        const origLoc  = <?= json_encode($passenger['location']) ?>;
        const origDest = <?= json_encode($passenger['destination']) ?>;
        const origDist = <?= json_encode($passenger['distance']) ?>;
        const origDur  = <?= json_encode($passenger['duration']) ?>;
        const origPrice= <?= json_encode($passenger['price']) ?>;

        document.getElementById('h-location').value    = origLoc;
        document.getElementById('h-destination').value = origDest;
        document.getElementById('h-distance').value    = origDist;
        document.getElementById('h-duration').value    = origDur;
        document.getElementById('h-price').value       = origPrice;

        updateCard('rc-dist',  'rc-dist-val',  `${origDist} km`);
        updateCard('rc-dur',   'rc-dur-val',   origDur);
        updateCard('rc-price', 'rc-price-val', `$${origPrice}`);

        document.getElementById('recalc-done').style.display = 'none';

        // Redraw original route
        currentLoc  = parseCoords(origLoc);
        currentDest = parseCoords(origDest);
        if (currentLoc && currentDest) {
            addMarker(currentLoc, 'pickup');
            addMarker(currentDest, 'dest');
            drawRoute(currentLoc, currentDest);
            map.fitBounds(L.latLngBounds([currentLoc, currentDest]), { padding:[30,30] });
            clickPhase = 2;

            // Re-resolve names
            document.getElementById('cd-pickup').textContent = '📍 Locating...';
            document.getElementById('cd-dest').textContent   = '🏁 Locating...';
            Promise.all([
                reverseGeocode(currentLoc[0],  currentLoc[1]),
                reverseGeocode(currentDest[0], currentDest[1])
            ]).then(([pName, dName]) => {
                document.getElementById('cd-pickup').textContent = pName;
                document.getElementById('cd-dest').textContent   = dName;
            });
        }
    });

    // ── Driver name auto-fill ────────────────────────────────────
    document.getElementById('driver_id').addEventListener('change', function() {
        const name = this.value ? this.options[this.selectedIndex].getAttribute('data-name') : '';
        document.getElementById('driver_name_display').value = name;
        document.getElementById('driver_name_hidden').value  = name;
    });

    // ── Init map on load ─────────────────────────────────────────
    initRoute();
    </script>
</body>
</html>

<?php
// ── Handle form submission ───────────────────────────────────────
if (isset($_POST['edit_data'], $_POST['id'])) {
    $required = ['name','phone','car_arrival_time','booking_date','location','destination'];
    $ok = true;
    foreach ($required as $f) { if (empty(trim($_POST[$f]))) { $ok = false; break; } }

    if ($ok) {
        $id               = $_POST['id'];
        $name             = trim($_POST['name']);
        $phone            = trim($_POST['phone']);
        $car_arrival_time = trim($_POST['car_arrival_time']);
        $booking_date     = trim($_POST['booking_date']);
        $location         = trim($_POST['location']);
        $destination      = trim($_POST['destination']);
        $price            = floatval($_POST['price']    ?? 0);
        $distance         = floatval($_POST['distance'] ?? 0);
        $duration         = trim($_POST['duration']     ?? '00:00:00');
        $ride_type        = trim($_POST['ride_type']    ?? 'uberx');
        $driver_id        = !empty($_POST['driver_id']) ? intval($_POST['driver_id']) : null;
        $driver_name      = trim($_POST['driver_name']  ?? '');

        $sql = "UPDATE passengers
                SET name=?, phone=?, car_arrival_time=?, booking_date=?,
                    location=?, destination=?,
                    price=?, distance=?, duration=?,
                    ride_type=?, driver_id=?, driver_name=?
                WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $name, $phone, $car_arrival_time, $booking_date,
            $location, $destination,
            $price, $distance, $duration,
            $ride_type, $driver_id, $driver_name,
            $id
        ]);

        echo "<script>alert('Booking updated successfully!'); window.location.href='added_passengers.php';</script>";
    } else {
        echo "<script>alert('Please fill in all required fields.');</script>";
    }
}
?>
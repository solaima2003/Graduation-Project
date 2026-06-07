<?php
session_start();

// ── قراءة trajectories من vehicle_positions.csv ──────────────
$trajectories = [];
$csv_veh = __DIR__ . '/vehicle_positions.csv';
if (file_exists($csv_veh)) {
    $fv = fopen($csv_veh, 'r');
    fgetcsv($fv);
    while (($rv = fgetcsv($fv)) !== false) {
        if (count($rv) < 7) continue;
        $vid = trim($rv[1]);
        $trajectories[$vid][] = [
            'step'    => (int)trim($rv[0]),
            'lat'     => (float)trim($rv[4]),
            'lon'     => (float)trim($rv[5]),
            'speed'   => (float)trim($rv[6]),
            'quality' => isset($rv[7]) ? trim($rv[7]) : 'Good',
            'delay'   => isset($rv[8]) ? (int)trim($rv[8]) : 8,
        ];
    }
    fclose($fv);
}
$traj_json = json_encode($trajectories);
// ─────────────────────────────────────────────────────────────

// Database connection
include("connection.php");

// ── Fetch all active drivers grouped by car_type ─────────────────
$driversJson = '{}';
try {
    $drvStmt = $conn->query("SELECT id, name, phone, car_model, car_type, plate, rating, total_trips, avatar_url FROM drivers WHERE is_active = 1 ORDER BY rating DESC");
    $allDrivers = $drvStmt->fetchAll(PDO::FETCH_ASSOC);
    $driversByType = ['uberx' => [], 'uberxl' => [], 'uberblack' => []];
    foreach ($allDrivers as $d) {
        $type = $d['car_type'];
        if (isset($driversByType[$type])) $driversByType[$type][] = $d;
    }
    $driversJson = json_encode($driversByType);
} catch (Exception $e) {
    // drivers table may not exist yet — fallback to empty
    $driversJson = '{"uberx":[],"uberxl":[],"uberblack":[]}';
}
// ─────────────────────────────────────────────────────────────────

// Initialize variables
$booking_success = false;
$booking_error = "";
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1; // Default user ID if not logged in
$name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Guest';

// Handle form submission
if (isset($_POST['send']) && $_POST['send'] == '1') {
    // Validate required fields
    if (!empty($_POST['passenger_name']) && 
        !empty($_POST['passenger_phone']) && 
        !empty($_POST['car_arrival_time']) && 
        !empty($_POST['start']) && 
        !empty($_POST['end']) && 
        !empty($_POST['price']) && 
        !empty($_POST['duration']) && 
        !empty($_POST['distanaceKm'])) {
        
        // Sanitize input data
        $passenger_name = trim($_POST['passenger_name']);
        $passenger_phone = trim($_POST['passenger_phone']);
        $car_arrival_time = trim($_POST['car_arrival_time']);
        $start_coords = trim($_POST['start']);
        $end_coords = trim($_POST['end']);
        $price = floatval($_POST['price']);
        $distance = floatval($_POST['distanaceKm']);

        // duration comes as decimal minutes (e.g. 5.3) → convert to TIME HH:MM:SS
        $durationMinutes = floatval($_POST['duration']);
        $durH = floor($durationMinutes / 60);
        $durM = floor(fmod($durationMinutes, 60));
        $durS = round(fmod($durationMinutes * 60, 60));
        $duration = sprintf('%02d:%02d:%02d', $durH, $durM, $durS);

        // car_arrival_time comes as datetime-local (e.g. 2026-05-28T14:44) → extract TIME only
        $car_arrival_time = date('H:i:s', strtotime($car_arrival_time));
        $ride_type   = trim($_POST['ride_type']   ?? 'uberx');
        $driver_id   = !empty($_POST['driver_id'])   ? intval($_POST['driver_id'])  : null;
        $driver_name = !empty($_POST['driver_name']) ? trim($_POST['driver_name'])  : null;
        
        try {
            // Insert booking into database
            $sql = "INSERT INTO passengers (name, phone, location, destination, car_arrival_time, price, duration, distance, user_id, booking_date, ride_type, driver_id, driver_name) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $passenger_name,
                $passenger_phone,
                $start_coords,
                $end_coords,
                $car_arrival_time,
                $price,
                $duration,
                $distance,
                $user_id,
                $ride_type,
                $driver_id,
                $driver_name
            ]);
            $booking_id = $conn->lastInsertId();

            // ── تحديث VANET من CSV ──────────────────────────────
            $csvPath = __DIR__ . '/vehicle_positions.csv';
            if (file_exists($csvPath)) {
                // نقرأ آخر موقع لكل سيارة من CSV
                $f = fopen($csvPath, 'r');
                fgetcsv($f); // skip header
                $lastPos = [];
                while (($row = fgetcsv($f)) !== false) {
                    if (count($row) < 9) continue;
                    $vehId   = trim($row[1]);
                    $lat     = (float)$row[4];
                    $lon     = (float)$row[5];
                    $quality = trim($row[7]);
                    $delay   = (int)$row[8];
                    $lastPos[$vehId] = ['lat'=>$lat,'lon'=>$lon,'quality'=>$quality,'delay'=>$delay];
                }
                fclose($f);

                // نحسب أقرب سيارة للموقع
                $coords  = explode(',', $start_coords);
                $uLat    = (float)trim($coords[0]);
                $uLon    = (float)trim($coords[1]);
                $nearest = null; $minDist = PHP_INT_MAX;
                foreach ($lastPos as $vid => $pos) {
                    $d = sqrt(pow(($pos['lat']-$uLat)*111000,2) + pow(($pos['lon']-$uLon)*88000,2));
                    if ($d < $minDist) { $minDist = $d; $nearest = ['id'=>$vid]+$pos; }
                }
                if ($nearest) {
                    $upd = $conn->prepare(
                        "UPDATE passengers SET network_quality=?, vanet_delay=?, nearest_car=? WHERE id=?"
                    );
                    $upd->execute([$nearest['quality'], $nearest['delay'], $nearest['id'], $booking_id]);
                }
            }
            // ────────────────────────────────────────────────────

            $booking_success = true;
        } catch (Exception $e) {
            $booking_error = "Booking failed: " . $e->getMessage();
        }
    } else {
        $booking_error = "Please fill in all required fields";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — Book Your Trip</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    
    <style>
        /* General Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #2c4766;
            padding-top: 80px;
        }

        /* Custom Variables */
        :root {
            --primary-color: #0ef;
            --secondary-color: #2c4766;
            --dark-color: #31393c;
            --text-light: #d9d9d9;
            --gradient: linear-gradient(90deg, #6ab3e4 0%, #0b2d9e 100%);
            --electric-blue: #00d4ff;
            --slate-800: #1e293b;
            --slate-700: #334155;
            --slate-600: #475569;
            --cyan-400: #22d3ee;
            --blue-600: #2563eb;
            --green-500: #10b981;
            --red-500: #ef4444;
        }

        /* Navigation Styles */
        .custom-navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 238, 255, 0.1);
            transition: all 0.3s ease;
            padding: 0.5rem 0;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .custom-navbar.scrolled {
            background: rgba(15, 23, 42, 0.98);
            box-shadow: 0 2px 30px rgba(0, 0, 0, 0.2);
        }

        /* Brand */
        .brand-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .brand-icon {
            width: 35px;
            height: 35px;
            background: linear-gradient(45deg, #0ef, #0b2d9e);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 238, 255, 0.3);
        }

        .brand-icon i {
            color: white;
            font-size: 1.1rem;
        }

        .brand-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            letter-spacing: 1px;
        }

        /* Custom Toggler */
        .custom-toggler {
            border: none;
            padding: 0.25rem;
            width: 30px;
            height: 30px;
            position: relative;
            background: transparent;
        }

        .custom-toggler:focus {
            box-shadow: none;
        }

        .toggler-line {
            display: block;
            width: 20px;
            height: 2px;
            background: var(--primary-color);
            margin: 4px 0;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .custom-toggler[aria-expanded="true"] .toggler-line:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .custom-toggler[aria-expanded="true"] .toggler-line:nth-child(2) {
            opacity: 0;
        }

        .custom-toggler[aria-expanded="true"] .toggler-line:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -6px);
        }

        /* Navigation Links */
        .navbar-nav {
            gap: 0.5rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 1rem !important;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
        }

        .nav-icon {
            font-size: 0.8rem;
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: white !important;
            background: rgba(0, 238, 255, 0.1);
            transform: translateY(-1px);
        }

        .nav-link:hover .nav-icon {
            opacity: 1;
            color: var(--primary-color);
            transform: scale(1.1);
        }

        .nav-link.active {
            background: rgba(0, 238, 255, 0.2) !important;
            color: #00eeff !important;
        }

        .nav-link.active .nav-icon {
            color: #00eeff !important;
            opacity: 1;
        }

        .logout-btn {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2) !important;
            color: #ff6b6b !important;
        }

        .logout-btn:hover .nav-icon {
            color: #ff6b6b !important;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            margin: 1rem auto;
            max-width: 1200px;
            border-radius: 10px;
            font-weight: 500;
            text-align: center;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ff6b6b;
        }

        /* Header Section */
        .header-section {
            text-align: center;
            padding: 3rem 1rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(34, 211, 238, 0.1);
            color: var(--cyan-400);
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .header-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .user-welcome {
            background: rgba(34, 211, 238, 0.1);
            color: var(--cyan-400);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .header-instructions {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
        }

        .instruction-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .instruction-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .instruction-dot.start {
            background: var(--green-500);
        }

        .instruction-dot.end {
            background: var(--red-500);
        }

        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1rem 3rem;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            align-items: start;
        }

        /* العمود الأيسر — خريطة + VANET ببعض */
        .left-column {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        /* الخريطة */
        .map-section {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid var(--slate-700);
            border-radius: 20px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
        }

        /* الفورم — العمود الأيمن */
        .trip-details {
            grid-column: 2;
        }

        /* VANET — تحت الخريطة مباشرة */
        .vanet-below-map {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(0, 238, 255, 0.15);
            border-radius: 20px;
            padding: 1.5rem;
            backdrop-filter: blur(10px);
        }

        #map {
            width: 100%;
            height: 70vh;
            min-height: 500px;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid var(--slate-600);
        }

        .map-loading {
            width: 100%;
            height: 70vh;
            background: var(--slate-800);
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .loading-spinner {
            width: 48px;
            height: 48px;
            border: 3px solid rgba(34, 211, 238, 0.3);
            border-top: 3px solid var(--cyan-400);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Trip Details Section */
        .trip-details {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .details-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(37, 99, 235, 0.2) 100%);
            border: 1px solid rgba(34, 211, 238, 0.2);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(10px);
        }

        .card-title {
            color: var(--cyan-400);
            font-size: 1.5rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 2rem;
        }

        .trip-stats {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            background: rgba(51, 65, 85, 0.5);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            background: rgba(51, 65, 85, 0.7);
            transform: translateY(-2px);
        }

        .stat-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white;
            font-weight: 500;
        }

        .stat-icon {
            width: 20px;
            height: 20px;
            color: var(--cyan-400);
        }

        .stat-value {
            background: rgba(34, 211, 238, 0.2);
            color: var(--cyan-400);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .stat-value.cost {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            font-size: 1.1rem;
            font-weight: 700;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: var(--cyan-400);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(51, 65, 85, 0.5);
            border: 1px solid var(--slate-600);
            border-radius: 8px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--cyan-400);
            box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.1);
        }

        .form-input:read-only {
            background: rgba(51, 65, 85, 0.3);
            color: #94a3b8;
            font-size: 0.85rem;
        }

        .coordinates-section {
            margin-top: 1rem;
        }

        .coordinates-section .form-group {
            margin-bottom: 0.75rem;
        }

        .coordinates-section .form-label {
            font-size: 0.8rem;
            color: #94a3b8;
        }

        /* Ride Type Selector */
        .ride-type-selector {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        .ride-type-btn {
            background: rgba(51,65,85,0.5);
            border: 2px solid var(--slate-600);
            border-radius: 12px;
            padding: 0.75rem 0.5rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-family: "Poppins", sans-serif;
        }
        .ride-type-btn:hover   { border-color: var(--cyan-400); background: rgba(34,211,238,0.08); }
        .ride-type-btn.selected{ border-color: var(--cyan-400); background: rgba(34,211,238,0.15); box-shadow: 0 0 12px rgba(34,211,238,0.25); }
        .ride-type-btn .ride-icon      { font-size:1.5rem; display:block; margin-bottom:0.3rem; }
        .ride-type-btn .ride-name      { font-size:0.85rem; font-weight:600; color:var(--cyan-400); }
        .ride-type-btn .ride-price-tag { font-size:0.7rem; color:#94a3b8; }

        /* Surge badge */
        .surge-badge {
            display: inline-flex; align-items:center; gap:0.4rem;
            background: rgba(255,170,0,0.15);
            border: 1px solid rgba(255,170,0,0.4);
            color: #ffaa00;
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            font-size: 0.8rem; font-weight:600;
            margin-bottom: 0.75rem;
            animation: surgePulse 2s ease-in-out infinite;
        }
        @keyframes surgePulse {
            0%,100%{ box-shadow:0 0 6px rgba(255,170,0,0.3); }
            50%    { box-shadow:0 0 14px rgba(255,170,0,0.6); }
        }

        /* Driver Picker */
        .driver-picker-section { margin-top:1.2rem; }
        .driver-picker-section .section-label {
            color: var(--cyan-400); font-size:0.85rem; font-weight:600;
            margin-bottom:0.6rem; display:flex; align-items:center; gap:0.4rem;
        }
        .driver-list {
            display: flex; flex-direction: column; gap: 0.6rem;
            max-height: 320px; overflow-y: auto;
            padding-right: 4px;
        }
        .driver-list::-webkit-scrollbar { width:4px; }
        .driver-list::-webkit-scrollbar-track { background:rgba(255,255,255,0.05); border-radius:4px; }
        .driver-list::-webkit-scrollbar-thumb { background:rgba(34,211,238,0.3); border-radius:4px; }

        .driver-card {
            background: rgba(30,41,59,0.8);
            border: 2px solid rgba(34,211,238,0.15);
            border-radius: 12px;
            padding: 0.85rem 1rem;
            display: flex; align-items: center; gap:0.9rem;
            cursor: pointer;
            transition: all 0.25s ease;
            user-select: none;
        }
        .driver-card:hover   { border-color: rgba(34,211,238,0.5); background: rgba(34,211,238,0.07); transform:translateY(-1px); }
        .driver-card.chosen  { border-color: var(--cyan-400); background: rgba(34,211,238,0.12); box-shadow:0 0 14px rgba(34,211,238,0.2); }
        .driver-avatar {
            width:46px; height:46px; border-radius:50%; overflow:hidden; flex-shrink:0;
            border:2px solid rgba(34,211,238,0.3);
            background: linear-gradient(45deg,#0ef,#0b2d9e);
            display:flex; align-items:center; justify-content:center;
        }
        .driver-avatar img { width:100%; height:100%; object-fit:cover; }
        .driver-avatar i   { color:white; font-size:1.2rem; }
        .driver-info       { flex:1; min-width:0; }
        .driver-info .d-name  { color:white; font-weight:600; font-size:0.9rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .driver-info .d-car   { color:#94a3b8; font-size:0.75rem; }
        .driver-info .d-stars { color:#ffcc00; font-size:0.8rem; letter-spacing:1px; }
        .driver-info .d-meta  { color:#64748b; font-size:0.7rem; }
        .driver-card .chosen-badge {
            display:none; background:var(--cyan-400); color:#0f172a;
            font-size:0.65rem; font-weight:700; padding:2px 7px; border-radius:20px;
        }
        .driver-card.chosen .chosen-badge { display:block; }
        .no-drivers-msg { color:#64748b; font-size:0.85rem; text-align:center; padding:1rem; }

        /* Book Button */
        .book-button {
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(45deg, var(--cyan-400), var(--blue-600));
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .book-button:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(34, 211, 238, 0.3);
        }

        .book-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .book-button .loading-spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            margin-bottom: 0;
        }

        /* Empty State */
        .empty-state {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid var(--slate-700);
            border-radius: 20px;
            padding: 3rem 2rem;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            background: var(--slate-700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .empty-icon i {
            font-size: 2rem;
            color: #94a3b8;
        }

        .empty-title {
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .empty-text {
            color: #94a3b8;
            font-size: 0.9rem;
        }

        /* Footer Styles */
        .custom-footer {
            background-color: var(--dark-color);
            color: white;
            padding: 3rem 0 1rem;
            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.3);
            margin-top: 3rem;
        }

        .footer-title {
            color: var(--primary-color);
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .footer-text {
            color: var(--text-light);
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-link {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-link {
            color: var(--text-light);
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            color: var(--primary-color);
            transform: translateY(-2px);
        }

        .footer-divider {
            border-color: #555;
            margin: 2rem 0 1rem;
        }

        .footer-copyright {
            color: #8b8d8b;
            margin: 0;
            font-size: 0.9rem;
        }

        .footer-section {
            margin-bottom: 2rem;
        }

        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            .trip-details { grid-column: 1; }
        }

        @media (max-width: 768px) {
            body {
                padding-top: 60px;
            }

            .header-section {
                padding: 2rem 1rem;
            }

            .header-instructions {
                flex-direction: column;
            }

            .instruction-item {
                justify-content: center;
            }

            #map {
                height: 50vh;
                min-height: 400px;
            }

            .details-card {
                padding: 1.5rem;
            }

            .stat-item {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }

            .navbar-nav {
                text-align: center;
                padding: 1rem 0;
                gap: 0.5rem;
            }

            .nav-link {
                margin: 0.25rem 0;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .brand-text {
                font-size: 1.2rem;
            }

            .brand-icon {
                width: 30px;
                height: 30px;
            }

            .header-title {
                font-size: 1.8rem;
            }

            .main-content {
                padding: 0 0.75rem 2rem;
            }

            #map {
                height: 45vh;
                min-height: 350px;
            }

            .nav-link {
                font-size: 0.85rem;
                padding: 0.4rem 0.8rem !important;
            }
        }

        /* Improved mobile navigation */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: rgba(15, 23, 42, 0.98);
                border-radius: 15px;
                margin-top: 1rem;
                padding: 1.5rem;
                border: 1px solid rgba(0, 238, 255, 0.1);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            }
        }


        /* ── زر الطوارئ ── */
        /* مخفي بالأساس، يظهر بس بعد ما يحدد المستخدم مساره */
        #accident-float-btn {
            display: none;
            position: fixed;
            bottom: 30px;
            left: 30px;
            z-index: 9999;
            background: linear-gradient(135deg, #dc2626, #991b1b);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 14px 22px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(220, 38, 38, 0.5);
            transition: all 0.3s ease;
            font-family: "Poppins", sans-serif;
            align-items: center;
            gap: 8px;
        }
        #accident-float-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.65);
        }
        #accident-float-btn.visible {
            display: flex;
        }
        /* نبضة حمراء خفيفة لتنبيه المستخدم */
        @keyframes btn-pulse {
            0%, 100% { box-shadow: 0 4px 20px rgba(220,38,38,0.5); }
            50%       { box-shadow: 0 4px 30px rgba(220,38,38,0.85); }
        }
        #accident-float-btn.visible {
            animation: btn-pulse 2.5s ease-in-out infinite;
        }
        #accident-float-btn:hover {
            animation: none;
        }

        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Driver Warning */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%       { transform: translateX(-8px); }
            40%       { transform: translateX(8px); }
            60%       { transform: translateX(-5px); }
            80%       { transform: translateX(5px); }
        }
        .driver-warning-box {
            background: rgba(244,67,54,0.15);
            border: 1px solid rgba(244,67,54,0.5);
            border-radius: 10px;
            padding: 12px 16px;
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.88rem;
            color: #ff6b6b;
            animation: shake 0.4s ease;
        }
        .driver-picker-section.highlight-required {
            border: 2px solid rgba(244,67,54,0.6);
            border-radius: 12px;
            padding: 10px;
            animation: shake 0.4s ease;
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
                    <a class="nav-link active" href="book_trip.php">
                        <i class="fas fa-route nav-icon"></i>
                        Book Trip
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle account-btn"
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

    <!-- Alert Messages -->
    <?php if ($booking_success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            Booking confirmed successfully! We'll contact you shortly.
        </div>
    <?php endif; ?>

    <?php if ($booking_error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            <?php echo htmlspecialchars($booking_error); ?>
        </div>
    <?php endif; ?>

    <!-- Header Section -->
    <div class="header-section">
        <div class="user-welcome">
            <i class="fas fa-user"></i>
            Welcome, <?php echo htmlspecialchars($name); ?>!
        </div>
        <div class="header-badge">
            <i class="fas fa-route"></i>
            Book Your Trip Now
        </div>
        <h1 class="header-title">Calculate Route by Clicking on Map</h1>
        <div class="header-instructions">
            <div class="instruction-item">
                <div class="instruction-dot start"></div>
                <span>First Click: Pickup Point</span>
            </div>
            <div class="instruction-item">
                <div class="instruction-dot end"></div>
                <span>Second Click: Destination</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- العمود الأيسر: خريطة + VANET -->
        <div class="left-column">
            <!-- Map Section -->
            <div class="map-section">
                <div id="map-loading" class="map-loading">
                    <div class="loading-spinner"></div>
                    <p>Loading map...</p>
                </div>
                <div id="map" style="display: none;"></div>
            </div>

            <!-- VANET Section — تحت الخريطة مباشرة -->
            <div class="vanet-below-map" id="vanet-below-map" style="display:none;">
                <div id="vanet-panel-wrap"></div>
                
<style>
  @import url('https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Syne:wght@400;700&display=swap');
  :root {
    --van-green: #1d9e75;
    --van-cyan: #00d4d8;
    --van-dark: rgba(15,25,40,0.96);
    --van-surface: rgba(20,35,55,0.85);
    --van-border: rgba(0,212,216,0.18);
    --van-border-strong: rgba(0,212,216,0.45);
    --van-mono: 'Share Tech Mono', monospace;
    --van-head: 'Syne', sans-serif;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  #van-section {
    background: var(--van-dark);
    border: 1px solid var(--van-border);
    border-radius: 16px;
    overflow: hidden;
    font-family: var(--van-head);
    color: #e0f0ff;
    position: relative;
  }
  #van-section::before {
    content: '';
    position: absolute;
    top: -60px; right: -60px;
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(29,158,117,0.12) 0%, transparent 70%);
    pointer-events: none;
  }
  .van-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    border-bottom: 1px solid var(--van-border);
    background: rgba(29,158,117,0.06);
  }
  .van-avatar {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--van-green), #0f6e56);
    border: 1.5px solid var(--van-green);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--van-mono);
    font-size: 13px;
    color: #fff;
    font-weight: 700;
    flex-shrink: 0;
  }
  .van-title-block { flex: 1; }
  .van-title { font-size: 14px; font-weight: 700; color: #fff; letter-spacing: 0.5px; }
  .van-subtitle { font-size: 11px; color: rgba(0,212,216,0.75); font-family: var(--van-mono); margin-top: 1px; }
  .van-live {
    display: flex; align-items: center; gap: 5px;
    font-size: 11px; font-family: var(--van-mono); color: var(--van-cyan);
  }
  .live-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--van-green);
    animation: pulse-dot 1.4s ease-in-out infinite;
  }
  @keyframes pulse-dot {
    0%,100% { opacity:1; box-shadow: 0 0 0 0 rgba(29,158,117,0.6); }
    50% { opacity:0.7; box-shadow: 0 0 0 4px rgba(29,158,117,0); }
  }
  .van-stats-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border-bottom: 1px solid var(--van-border);
  }
  .van-stat {
    padding: 10px 14px;
    border-right: 1px solid var(--van-border);
    text-align: center;
  }
  .van-stat:last-child { border-right: none; }
  .stat-val {
    font-family: var(--van-mono);
    font-size: 18px;
    color: var(--van-cyan);
    line-height: 1;
  }
  .stat-lbl {
    font-size: 10px;
    color: rgba(160,190,220,0.6);
    margin-top: 3px;
    letter-spacing: 0.4px;
    text-transform: uppercase;
  }
  .van-messages {
    height: 280px;
    overflow-y: auto;
    padding: 14px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    scroll-behavior: smooth;
  }
  .van-messages::-webkit-scrollbar { width: 4px; }
  .van-messages::-webkit-scrollbar-track { background: transparent; }
  .van-messages::-webkit-scrollbar-thumb { background: rgba(0,212,216,0.2); border-radius: 2px; }
  .van-bubble {
    max-width: 84%;
    padding: 10px 14px;
    border-radius: 12px;
    font-size: 13.5px;
    line-height: 1.6;
    animation: bubble-in 0.25s ease-out;
  }
  @keyframes bubble-in {
    from { opacity: 0; transform: translateY(6px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .van-bubble.bot {
    align-self: flex-start;
    background: rgba(0,30,55,0.8);
    border: 1px solid var(--van-border);
    color: #cce8ff;
    border-bottom-left-radius: 3px;
  }
  .van-bubble.bot .bubble-sender {
    font-size: 10px;
    font-family: var(--van-mono);
    color: var(--van-cyan);
    margin-bottom: 5px;
    display: flex; align-items: center; gap: 5px;
  }
  .van-bubble.user {
    align-self: flex-end;
    background: linear-gradient(135deg, #1d9e75, #0f6e56);
    color: #fff;
    border-bottom-right-radius: 3px;
    font-size: 13px;
  }
  .van-bubble.typing {
    align-self: flex-start;
    background: rgba(0,30,55,0.8);
    border: 1px solid var(--van-border);
    padding: 12px 16px;
  }
  .typing-dots { display: flex; gap: 4px; align-items: center; }
  .typing-dots span {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--van-cyan);
    animation: dot-bounce 1.2s ease-in-out infinite;
  }
  .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
  .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
  @keyframes dot-bounce {
    0%,80%,100% { transform: translateY(0); opacity: 0.4; }
    40% { transform: translateY(-5px); opacity: 1; }
  }
  .van-chips {
    padding: 8px 14px;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    border-top: 1px solid var(--van-border);
  }
  .van-chip {
    font-size: 11.5px;
    font-family: var(--van-mono);
    padding: 5px 10px;
    border-radius: 20px;
    border: 1px solid var(--van-border-strong);
    background: transparent;
    color: var(--van-cyan);
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
  }
  .van-chip:hover {
    background: rgba(0,212,216,0.12);
    color: #fff;
  }
  .van-input-row {
    display: flex;
    gap: 8px;
    padding: 10px 14px 14px;
    border-top: 1px solid var(--van-border);
  }
  .van-input {
    flex: 1;
    background: rgba(0,20,40,0.7);
    border: 1px solid var(--van-border);
    border-radius: 8px;
    padding: 9px 13px;
    color: #e0f0ff;
    font-size: 13px;
    font-family: var(--van-head);
    outline: none;
    transition: border-color 0.15s;
  }
  .van-input:focus { border-color: var(--van-border-strong); }
  .van-input::placeholder { color: rgba(160,190,220,0.35); }
  .van-send {
    width: 38px; height: 38px;
    border-radius: 8px;
    background: var(--van-green);
    border: none;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background 0.15s, transform 0.1s;
    flex-shrink: 0;
  }
  .van-send:hover { background: #23c08e; }
  .van-send:active { transform: scale(0.95); }
  .van-send svg { width: 16px; height: 16px; fill: #fff; }
  .badge {
    display: inline-block;
    font-family: var(--van-mono);
    font-size: 10px;
    padding: 2px 7px;
    border-radius: 20px;
    margin-left: 4px;
  }
  .badge-excellent { background: rgba(29,158,117,0.2); color: #1d9e75; }
  .badge-good { background: rgba(0,212,216,0.15); color: var(--van-cyan); }
  .badge-fair { background: rgba(186,117,23,0.2); color: #ef9f27; }
  .badge-poor { background: rgba(226,75,74,0.2); color: #e24b4a; }
  hr.van-hr { border: none; border-top: 1px solid var(--van-border); margin: 6px 0; }
  .metric-row {
    display: flex; gap: 6px; flex-wrap: wrap; margin-top: 6px;
  }
  .metric-pill {
    font-family: var(--van-mono);
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 4px;
    background: rgba(0,212,216,0.07);
    border: 1px solid rgba(0,212,216,0.2);
    color: rgba(160,210,255,0.85);
  }
</style>

<div id="van-section" role="region" aria-label="VAN — VANET AI Navigator chat assistant">
  <div class="van-header">
    <div class="van-avatar">VAN</div>
    <div class="van-title-block">
      <div class="van-title">VAN — VANET AI Navigator</div>
      <div class="van-subtitle">NS-3 + SUMO · KD-Tree · Tartus, Syria</div>
    </div>
    <div class="van-live"><div class="live-dot"></div>LIVE</div>
  </div>

  <div class="van-stats-bar">
    <div class="van-stat">
      <div class="stat-val" id="stat-vehicles">50</div>
      <div class="stat-lbl">Vehicles</div>
    </div>
    <div class="van-stat">
      <div class="stat-val" id="stat-links">5071</div>
      <div class="stat-lbl">V2V Links</div>
    </div>
    <div class="van-stat">
      <div class="stat-val" id="stat-delay">30.1<span style="font-size:11px">ms</span></div>
      <div class="stat-lbl">Avg Delay</div>
    </div>
    <div class="van-stat">
      <div class="stat-val" id="stat-steps">200</div>
      <div class="stat-lbl">Sim Steps</div>
    </div>
  </div>

  <div class="van-messages" id="van-msgs"></div>

  <div class="van-chips" id="van-chips">
    <button class="van-chip" onclick="sendChip('What is VANET?')">What is VANET?</button>
    <button class="van-chip" onclick="sendChip('Cars near me?')">Cars near me?</button>
    <button class="van-chip" onclick="sendChip('Network quality?')">Network quality?</button>
    <button class="van-chip" onclick="sendChip('Best car for me?')">Best car for me?</button>
    <button class="van-chip" onclick="sendChip('Traffic update?')">Traffic update?</button>
  </div>

  <div class="van-input-row">
    <input class="van-input" id="van-input" type="text" placeholder="Ask VAN anything about your trip…" />
    <button class="van-send" onclick="sendMessage()" aria-label="Send">
      <svg viewBox="0 0 24 24"><path d="M2 21l21-9L2 3v7l15 2-15 2z"/></svg>
    </button>
  </div>
</div>

<script>
const VANET_DATA = {
  total_vehicles: 50,
  total_steps: 200,
  total_v2v_links: 5071,
  avg_delay_ms: 30.1,
  nearest_car: { id: 'veh3', distance_m: 142, speed_kmh: 28.4, quality: 'Good', delay_ms: 28, eta_min: 2.1 },
  quality_dist: { Excellent: 8, Good: 19, Fair: 14, Poor: 9 },
  trip: { distance_km: 4.2, duration_min: 11, cost_syp: 4200, pickup: 'ميناء طرطوس', destination: 'شارع الحمراء' },
  data_source: 'CSV Simulation (NS-3 + SUMO)'
};

const SYS_PROMPT = `You are VAN (VANET AI Navigator) — an intelligent AI assistant embedded in a ride-hailing graduation project that uses VANET (Vehicular Ad-hoc Network) technology in Tartus, Syria.

About the system:
- NS-3 + SUMO simulation for urban Tartus, Syria
- KD-Tree O(log n) spatial indexing for nearest vehicle lookup
- Weighted Scoring: Distance 40%, Quality 30%, Delay 20%, Speed 10%
- Quality levels: Excellent (<100m), Good (100-200m), Fair (200-300m), Poor (>300m)
- V2V (Vehicle-to-Vehicle) direct communication links
- Real-time network stats: PDR, delay, active vehicle count

Live simulation context:
- Total vehicles: ${VANET_DATA.total_vehicles}
- Simulation steps: ${VANET_DATA.total_steps}
- Total V2V links: ${VANET_DATA.total_v2v_links}
- Average delay: ${VANET_DATA.avg_delay_ms}ms
- Data source: ${VANET_DATA.data_source}

Nearest car to user:
- ID: ${VANET_DATA.nearest_car.id}
- Distance: ${VANET_DATA.nearest_car.distance_m}m
- Speed: ${VANET_DATA.nearest_car.speed_kmh} km/h
- Network quality: ${VANET_DATA.nearest_car.quality}
- Delay: ${VANET_DATA.nearest_car.delay_ms}ms
- ETA: ~${VANET_DATA.nearest_car.eta_min} min

Network quality distribution:
- Excellent: ${VANET_DATA.quality_dist.Excellent} vehicles
- Good: ${VANET_DATA.quality_dist.Good} vehicles  
- Fair: ${VANET_DATA.quality_dist.Fair} vehicles
- Poor: ${VANET_DATA.quality_dist.Poor} vehicles

Current trip details:
- Pickup: ${VANET_DATA.trip.pickup}
- Destination: ${VANET_DATA.trip.destination}
- Distance: ${VANET_DATA.trip.distance_km} km
- Duration: ~${VANET_DATA.trip.duration_min} min
- Price: ${VANET_DATA.trip.cost_syp} SYP

Rules:
- Detect language from user's message and always reply in the SAME language (Arabic or English)
- Use the live VANET context above to give precise, data-driven answers
- Keep responses concise: 3-6 lines
- Be technical when needed, friendly always
- For Arabic users, use natural Arabic (not formal) — you're a smart assistant in their city`;

let history = [];

function addMsg(role, html) {
  const msgs = document.getElementById('van-msgs');
  const div = document.createElement('div');
  div.className = `van-bubble ${role}`;
  if (role === 'bot') {
    div.innerHTML = `<div class="bubble-sender"><span style="color:var(--van-green)">◈</span> VAN</div>${html}`;
  } else {
    div.innerHTML = html;
  }
  msgs.appendChild(div);
  msgs.scrollTop = msgs.scrollHeight;
  return div;
}

function showTyping() {
  const msgs = document.getElementById('van-msgs');
  const div = document.createElement('div');
  div.className = 'van-bubble typing';
  div.id = 'van-typing';
  div.innerHTML = '<div class="typing-dots"><span></span><span></span><span></span></div>';
  msgs.appendChild(div);
  msgs.scrollTop = msgs.scrollHeight;
}

function removeTyping() {
  const t = document.getElementById('van-typing');
  if (t) t.remove();
}

function qualityBadge(q) {
  const cls = q === 'Excellent' ? 'excellent' : q === 'Good' ? 'good' : q === 'Fair' ? 'fair' : 'poor';
  return `<span class="badge badge-${cls}">${q}</span>`;
}

async function askClaude(userMsg) {
    history.push({ role: 'user', content: userMsg });
    showTyping();
    try {
        const res = await fetch('van_chat.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                messages: history,
                system: SYS_PROMPT
            })
        });
        const data = await res.json();
        if (data.error) {
            removeTyping();
            addMsg('bot', '⚠️ خطأ: ' + data.error);
            return;
        }
        const text = data.reply || 'لا يوجد رد.';
        history.push({ role: 'assistant', content: text });
        removeTyping();
        addMsg('bot', text.replace(/\n/g, '<br>'));
    } catch(e) {
        removeTyping();
        addMsg('bot', '⚠️ تعذّر الاتصال — تأكد أن van_chat.php موجود.');
    }
}

function sendMessage() {
  const inp = document.getElementById('van-input');
  const msg = inp.value.trim();
  if (!msg) return;
  inp.value = '';
  addMsg('user', msg);
  askClaude(msg);
}

function sendChip(msg) {
  addMsg('user', msg);
  askClaude(msg);
}

document.getElementById('van-input').addEventListener('keydown', e => {
  if (e.key === 'Enter') sendMessage();
});

function vanInit(vanetPayload, tripData) {
  if (vanetPayload) {
    if (vanetPayload.total_vehicles) document.getElementById('stat-vehicles').textContent = vanetPayload.total_vehicles;
    if (vanetPayload.stats?.total_v2v_links) document.getElementById('stat-links').textContent = vanetPayload.stats.total_v2v_links;
    if (vanetPayload.stats?.avg_delay_ms) document.getElementById('stat-delay').innerHTML = parseFloat(vanetPayload.stats.avg_delay_ms).toFixed(1) + '<span style="font-size:11px">ms</span>';
    if (vanetPayload.total_steps) document.getElementById('stat-steps').textContent = vanetPayload.total_steps;
  }
  document.getElementById('van-section').style.display = 'block';
}

setTimeout(() => {
  addMsg('bot',
    `مرحباً! أنا <strong>VAN</strong> — مساعدك الذكي لشبكة VANET 🚗<br>` +
    `<hr class="van-hr">` +
    `أقرب سيارة إليك: <strong style="color:var(--van-cyan)">veh3</strong> على بُعد <strong>142m</strong> ${qualityBadge('Good')}<br>` +
    `<div class="metric-row">` +
    `<span class="metric-pill">ETA ~2.1 min</span>` +
    `<span class="metric-pill">Delay 28ms</span>` +
    `<span class="metric-pill">50 vehicles active</span>` +
    `</div>`
  );
}, 400);

window.vanInit = vanInit;
</script>

            </div>
        </div>

        <!-- Trip Details Section (العمود الأيمن) -->
        <div class="trip-details">
            <!-- Trip Data Card -->
            <div id="trip-data-card" class="details-card" style="display: none;">
                <h2 class="card-title">Your Trip Details</h2>
                
                <form id="booking-form" method="POST" action="">
                    <!-- Surge Pricing Notice -->
                    <div id="surge-badge" class="surge-badge" style="display:none;">
                        <i class="fas fa-bolt"></i> Peak Hour — Surge Pricing Active
                    </div>

                    <!-- Ride Type Selector -->
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-car"></i> Ride Type</label>
                        <div class="ride-type-selector">
                            <button type="button" class="ride-type-btn selected" data-type="uberx" data-multiplier="1.0" onclick="selectRide(this)">
                                <span class="ride-icon">🚗</span>
                                <span class="ride-name">UberX</span>
                                <span class="ride-price-tag">Standard</span>
                            </button>
                            <button type="button" class="ride-type-btn" data-type="uberxl" data-multiplier="1.5" onclick="selectRide(this)">
                                <span class="ride-icon">🚙</span>
                                <span class="ride-name">UberXL</span>
                                <span class="ride-price-tag">×1.5</span>
                            </button>
                            <button type="button" class="ride-type-btn" data-type="uberblack" data-multiplier="2.2" onclick="selectRide(this)">
                                <span class="ride-icon">🖤</span>
                                <span class="ride-name">Uber Black</span>
                                <span class="ride-price-tag">×2.2</span>
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="ride_type"  id="form-ride-type" value="uberx">
                    <input type="hidden" name="driver_id"  id="form-driver-id" value="">
                    <input type="hidden" name="driver_name" id="form-driver-name" value="">

                    <div class="trip-stats">
                        <div class="stat-item">
                            <div class="stat-label">
                                <i class="fas fa-map-marker-alt stat-icon"></i>
                                <span>Distance</span>
                            </div>
                            <div class="stat-value" id="distance-display">0 km</div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-label">
                                <i class="fas fa-clock stat-icon"></i>
                                <span>Duration</span>
                            </div>
                            <div class="stat-value" id="duration-display">0 min</div>
                        </div>
                        
                        <div class="stat-item">
                            <div class="stat-label">
                                <i class="fas fa-dollar-sign stat-icon"></i>
                                <span>Cost</span>
                            </div>
                            <div class="stat-value cost" id="cost-display">$0</div>
                        </div>
                    </div>

                    <!-- Passenger Details -->
                    <div class="form-group">
                        <label for="passenger-name" class="form-label">
                            <i class="fas fa-user"></i>
                            Passenger Name *
                        </label>
                        <input type="text" id="passenger-name" name="passenger_name" class="form-input" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="passenger-phone" class="form-label">
                            <i class="fas fa-phone"></i>
                            Phone Number *
                        </label>
                        <input type="tel" id="passenger-phone" name="passenger_phone" class="form-input" placeholder="Enter your phone number" required>
                    </div>

                    <!-- Car Arrival Date and Time Input -->
                    <div class="form-group">
                        <label for="car-arrival-time" class="form-label">
                            <i class="fas fa-calendar-alt"></i>
                            Preferred Car Arrival Date & Time *
                        </label>
                        <input type="datetime-local" id="car-arrival-time" name="car_arrival_time" class="form-input" required>
                    </div>

                    <!-- Coordinates Section -->
                    <div class="coordinates-section">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-map-marker-alt" style="color:#10b981"></i> Pickup</label>
                            <input type="text" id="start-coords" class="form-input" readonly placeholder="Place name will appear after clicking the map...">
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-map-marker-alt" style="color:#ef4444"></i> Destination</label>
                            <input type="text" id="end-coords" class="form-input" readonly placeholder="Destination name will appear after clicking the map...">
                        </div>
                    </div>

                    <!-- Hidden form inputs -->
                    <input type="hidden" name="send" value="1">
                    <input type="hidden" name="id" value="<?php echo uniqid('TRIP_'); ?>">
                    <input type="hidden" name="price" id="form-price">
                    <input type="hidden" name="duration" id="form-duration">
                    <input type="hidden" name="distanaceKm" id="form-distance">
                    <input type="hidden" name="start" id="form-start-raw">
                    <input type="hidden" name="end"   id="form-end-raw">

                    <!-- Driver Picker -->
                    <div class="driver-picker-section" id="driver-picker-section" style="display:none;">
                        <div class="section-label"><i class="fas fa-user-tie"></i> Choose Your Driver</div>
                        <div class="driver-list" id="driver-list"></div>
                    </div>

                    <!-- Book Button -->
                    <button type="submit" id="book-button" class="book-button" style="margin-top:1.2rem">
                        <i class="fas fa-check-circle"></i>
                        Confirm Booking
                    </button>
                </form>
            </div>

            <!-- Empty State -->
            <div id="empty-state" class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="empty-title">Select Your Route</h3>
                <p class="empty-text">Click on the map to set your starting point and destination</p>
            </div>
        </div>

    </div>


    <!-- ── زر الطوارئ العائم ──────────────────────────────────────
         مخفي بالأساس، يظهر بعد ما المستخدم يحدد نقطة البداية
         (يُفعَّل من JS في حدث onRouteReady)
    ──────────────────────────────────────────────────────────── -->
    <button id="accident-float-btn" onclick="goToAccidentReport()">
        🚨 Report Accident
    </button>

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
        
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Global variables
        let map;
        let markers = [];
        let routeLine;
        let tripData = null;
        const costPerKm = 2; // $2 per kilometer

        // ── Drivers from DB (PHP → JS) ───────────────────────────
        const driversDB = <?php echo $driversJson; ?>;

        // ── Ride Type & Dynamic Pricing ──────────────────────────
        let selectedMultiplier = 1.0;
        let selectedRideType   = 'uberx';
        let selectedDriverId   = null;

        function isSurgeHour() {
            const h = new Date().getHours();
            return (h >= 7 && h < 9) || (h >= 17 && h < 20);
        }

        function selectRide(btn) {
            document.querySelectorAll('.ride-type-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            selectedMultiplier = parseFloat(btn.dataset.multiplier);
            selectedRideType   = btn.dataset.type;
            document.getElementById('form-ride-type').value = selectedRideType;
            selectedDriverId = null;
            document.getElementById('form-driver-id').value   = '';
            document.getElementById('form-driver-name').value = '';
            if (tripData) {
                recalcCost();
                renderDriverList(selectedRideType);
            }
        }

        function recalcCost() {
            const surge = isSurgeHour() ? 1.3 : 1.0;
            const cost  = parseFloat((tripData.distance * costPerKm * selectedMultiplier * surge).toFixed(2));
            tripData.cost = cost;
            document.getElementById('cost-display').textContent = `$${cost}`;
            document.getElementById('form-price').value = cost;
            document.getElementById('surge-badge').style.display = isSurgeHour() ? 'inline-flex' : 'none';
        }

        function starsHtml(rating) {
            const full  = Math.floor(rating);
            const half  = rating - full >= 0.5 ? 1 : 0;
            const empty = 5 - full - half;
            return '★'.repeat(full) + (half ? '½' : '') + '☆'.repeat(empty);
        }

        function renderDriverList(type) {
            const section = document.getElementById('driver-picker-section');
            const list    = document.getElementById('driver-list');
            const drivers = driversDB[type] || [];
            section.style.display = 'block';

            if (drivers.length === 0) {
                list.innerHTML = `<div class="no-drivers-msg"><i class="fas fa-car-slash"></i> No drivers available for this ride type right now.</div>`;
                return;
            }

            list.innerHTML = drivers.map(d => `
                <div class="driver-card" data-id="${d.id}" data-name="${d.name}" onclick="pickDriver(this, ${d.id}, '${d.name.replace(/'/g,"\\'")}')">
                    <div class="driver-avatar">
                        ${d.avatar_url
                            ? `<img src="${d.avatar_url}" alt="${d.name}" onerror="this.parentElement.innerHTML='<i class=\\'fas fa-user\\'></i>'">`
                            : `<i class="fas fa-user"></i>`}
                    </div>
                    <div class="driver-info">
                        <div class="d-name">${d.name}</div>
                        <div class="d-car">${d.car_model} &nbsp;|&nbsp; ${d.plate}</div>
                        <div class="d-stars">${starsHtml(parseFloat(d.rating))} <span style="color:#94a3b8;font-size:0.7rem">${parseFloat(d.rating).toFixed(1)}</span></div>
                        <div class="d-meta">${parseInt(d.total_trips).toLocaleString()} trips</div>
                    </div>
                    <span class="chosen-badge">✓ Selected</span>
                </div>
            `).join('');
        }

        function pickDriver(card, id, name) {
            document.querySelectorAll('.driver-card').forEach(c => c.classList.remove('chosen'));
            card.classList.add('chosen');
            selectedDriverId = id;
            document.getElementById('form-driver-id').value   = id;
            document.getElementById('form-driver-name').value = name;
        }
        // ──────────────────────────────────────────────────────────

        // Initialize map when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initializeMap();
            
            // Set minimum datetime to current date and time
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const minDateTime = `${year}-${month}-${day}T${hours}:${minutes}`;
            document.getElementById('car-arrival-time').min = minDateTime;
            
            // Check if there's a PHP success message and auto-hide it
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.opacity = '0';
                    setTimeout(() => {
                        successAlert.style.display = 'none';
                    }, 300);
                }, 5000);
            }
        });

        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('active');
        }

        function initializeMap() {
            // Hide loading and show map
            setTimeout(() => {
                document.getElementById('map-loading').style.display = 'none';
                document.getElementById('map').style.display = 'block';
                
                // Initialize Leaflet map (Damascus coordinates)
                map = L.map('map').setView([34.8890, 35.8866], 13);
                
                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                
                // Add click event listener
                map.on('click', handleMapClick);
                addVanetLegend();
            }, 1000);
        }

        async function handleMapClick(e) {
            // Clear existing markers and route if we have 2 markers
            if (markers.length >= 2) {
                markers.forEach(marker => map.removeLayer(marker));
                if (routeLine) map.removeLayer(routeLine);
                markers = [];
                hideTrip();
            }

            // Create marker with appropriate icon
            const iconUrl = markers.length === 0 
                ? 'https://maps.google.com/mapfiles/ms/icons/green-dot.png'
                : 'https://maps.google.com/mapfiles/ms/icons/red-dot.png';

            const marker = L.marker(e.latlng, {
                icon: L.icon({
                    iconUrl: iconUrl,
                    iconSize: [32, 32],
                    iconAnchor: [16, 32]
                })
            }).addTo(map);

            markers.push(marker);

            // If we have 2 markers, calculate route
            if (markers.length === 2) {
                await calculateRoute();
            }
        }

        // ── Reverse Geocoding via Nominatim ─────────────────────
        async function reverseGeocode(lat, lng) {
            try {
                const url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&accept-language=ar`;
                const res  = await fetch(url, { headers: { 'Accept-Language': 'ar' } });
                const data = await res.json();

                if (!data || data.error) return `${lat.toFixed(5)}, ${lng.toFixed(5)}`;

                const a = data.address || {};

                // نبني الاسم من الأجزاء المتاحة — نفضل الأدق أولاً
                const parts = [
                    a.road || a.pedestrian || a.footway || a.path,
                    a.neighbourhood || a.suburb || a.quarter,
                    a.city || a.town || a.village || a.county
                ].filter(Boolean);

                return parts.length > 0 ? parts.join('، ') : (data.display_name || `${lat.toFixed(5)}, ${lng.toFixed(5)}`);
            } catch (e) {
                return `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            }
        }
        // ────────────────────────────────────────────────────────

        async function calculateRoute() {
            const start = markers[0].getLatLng();
            const end = markers[1].getLatLng();

            try {
                const url = `https://router.project-osrm.org/route/v1/driving/${start.lng},${start.lat};${end.lng},${end.lat}?overview=full&geometries=geojson`;
                
                const response = await fetch(url);
                const data = await response.json();

                if (data.routes && data.routes.length > 0) {
                    const route = data.routes[0];
                    const coords = route.geometry.coordinates.map(c => [c[1], c[0]]);
                    
                    // Draw route on map
                    routeLine = L.polyline(coords, { 
                        color: '#00eeff', 
                        weight: 4,
                        opacity: 0.8 
                    }).addTo(map);
                    
                    map.fitBounds(routeLine.getBounds());

                    // Calculate trip data
                    const distanceKm  = parseFloat((route.distance / 1000).toFixed(2));
                    const durationMin = parseFloat((route.duration / 60).toFixed(1));
                    const cost        = parseFloat((distanceKm * costPerKm).toFixed(2));

                    // الإحداثيات الخام — للـ PHP والـ VANET
                    const startRaw = `${start.lat.toFixed(6)}, ${start.lng.toFixed(6)}`;
                    const endRaw   = `${end.lat.toFixed(6)},   ${end.lng.toFixed(6)}`;

                    // جلب أسماء الأماكن بالتوازي
                    const [startName, endName] = await Promise.all([
                        reverseGeocode(start.lat, start.lng),
                        reverseGeocode(end.lat,   end.lng)
                    ]);

                    tripData = {
                        distance:    distanceKm,
                        duration:    durationMin,
                        cost:        cost,
                        startCoords: startRaw,   // يُرسَل للـ PHP والـ VANET
                        endCoords:   endRaw,
                        startName:   startName,  // يُعرَض للمستخدم
                        endName:     endName
                    };

                    displayTripData();
                } else {
                    alert('No route found between the selected points');
                }
            } catch (error) {
                console.error('Error calculating route:', error);
                alert('Error calculating route. Please try again.');
            }
        }

        function displayTripData() {
            // Update display elements
            document.getElementById('distance-display').textContent = `${tripData.distance} km`;
            document.getElementById('duration-display').textContent = `${tripData.duration} min`;
            // عرض اسم المكان للمستخدم بدل الإحداثيات
            document.getElementById('start-coords').value = tripData.startName;
            document.getElementById('end-coords').value   = tripData.endName;
            // الإحداثيات الخام تروح للـ hidden inputs → PHP
            document.getElementById('form-start-raw').value = tripData.startCoords;
            document.getElementById('form-end-raw').value   = tripData.endCoords;
            document.getElementById('form-duration').value = tripData.duration;
            document.getElementById('form-distance').value = tripData.distance;

            // Ride type pricing + surge
            recalcCost();

            // Driver picker from DB
            renderDriverList(selectedRideType);

            // Show trip data card and hide empty state
            document.getElementById('empty-state').style.display = 'none';
            document.getElementById('trip-data-card').style.display = 'block';
            showAccidentBtn();
            document.getElementById('trip-data-card').classList.add('fade-in');

            // VANET Analysis
            fetchVanetData(tripData.startCoords, tripData.endCoords);
            // VANET Trail
            const _sp = tripData.startCoords.split(',');
            showVanetTrail(parseFloat(_sp[0]), parseFloat(_sp[1]));
        }

        function hideTrip() {
            document.getElementById('trip-data-card').style.display = 'none';
            document.getElementById('accident-float-btn').classList.remove('visible');
            document.getElementById('empty-state').style.display = 'block';
            
            // Clear form fields
            document.getElementById('car-arrival-time').value = '';
            document.getElementById('passenger-name').value = '';
            document.getElementById('passenger-phone').value = '';
            
            tripData = null;
        }

        // Form validation before submit
        document.getElementById('booking-form').addEventListener('submit', function(e) {
            const passengerName = document.getElementById('passenger-name').value.trim();
            const passengerPhone = document.getElementById('passenger-phone').value.trim();
            const arrivalDateTime = document.getElementById('car-arrival-time').value;
            
            if (!tripData) {
                e.preventDefault();
                alert('Please select a route first by clicking on the map');
                return;
            }
            
            if (!passengerName) {
                e.preventDefault();
                alert('Please enter passenger name');
                return;
            }

            if (!passengerPhone) {
                e.preventDefault();
                alert('Please enter phone number');
                return;
            }

            if (!arrivalDateTime) {
                e.preventDefault();
                alert('Please select car arrival date and time');
                return;
            }

            // Validate that the selected datetime is not in the past
            const selectedDateTime = new Date(arrivalDateTime);
            const now = new Date();
            if (selectedDateTime <= now) {
                e.preventDefault();
                alert('Please select a future date and time for car arrival');
                return;
            }

            // ── Validate driver selection ──────────────────────────
            const driverId = document.getElementById('form-driver-id').value;
            if (!driverId || driverId === '') {
                e.preventDefault();

                // احذف أي تنبيه قديم
                const oldWarn = document.getElementById('driver-warning');
                if (oldWarn) oldWarn.remove();

                // أضف تنبيه أحمر
                const warning = document.createElement('div');
                warning.id = 'driver-warning';
                warning.className = 'driver-warning-box';
                warning.innerHTML = `<i class="fas fa-exclamation-triangle" style="font-size:1.1rem;flex-shrink:0"></i>
                    <span>Please select a driver before confirming your booking!</span>`;
                const bookBtn = document.getElementById('book-button');
                bookBtn.parentNode.insertBefore(warning, bookBtn);

                // هايلايت قسم السائقين
                const pickerSection = document.getElementById('driver-picker-section');
                pickerSection.classList.add('highlight-required');
                setTimeout(() => pickerSection.classList.remove('highlight-required'), 1500);

                // سكرول للسائقين
                pickerSection.scrollIntoView({ behavior: 'smooth', block: 'center' });

                // اختفاء تلقائي بعد 4 ثواني
                setTimeout(() => { if (warning) warning.remove(); }, 4000);
                return;
            }
            // ───────────────────────────────────────────────────────

            // Show loading state
            const button = document.getElementById('book-button');
            button.disabled = true;
            button.innerHTML = `
                <div class="loading-spinner"></div>
                Processing...
            `;
        });

        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to stat items
            const statItems = document.querySelectorAll('.stat-item');
            statItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', function(e) {
                const mobileMenu = document.getElementById('mobile-menu');
                const toggleButton = document.querySelector('.mobile-menu-toggle');
                
                if (mobileMenu && !mobileMenu.contains(e.target) && toggleButton && !toggleButton.contains(e.target)) {
                    mobileMenu.classList.remove('active');
                }
            });
        });


        // ── VANET Trail ─────────────────────────────────────────
        const vanetTrajectories = <?php echo $traj_json; ?>;
        let vanetMarkers = {};
        let vanetTrails  = {};
        let animInterval = null;

        function showVanetTrail(userLat, userLon) {
            Object.values(vanetMarkers).forEach(m => map.removeLayer(m));
            Object.values(vanetTrails).forEach(t => map.removeLayer(t));
            vanetMarkers = {};
            vanetTrails  = {};
            if (animInterval) clearInterval(animInterval);

            if (!vanetTrajectories || Object.keys(vanetTrajectories).length === 0) return;

            // ألوان حسب جودة الشبكة
            const qualityColors = {
                'Excellent': '#00ff88',
                'Good':      '#00eeff',
                'Fair':      '#ffaa00',
                'Poor':      '#ff4444'
            };

            function makeCarIcon(quality, isNearest) {
                const color = qualityColors[quality] || '#00eeff';
                const size  = isNearest ? 18 : 12;
                const border= isNearest ? 3 : 2;
                return L.divIcon({
                    html: `<div style="background:${color};border-radius:50%;width:${size}px;height:${size}px;border:${border}px solid white;box-shadow:0 0 ${isNearest?12:6}px ${color};${isNearest?'animation:pulse-car 1s infinite alternate;':''}"></div>`,
                    className: '', iconSize: [size,size], iconAnchor: [size/2,size/2]
                });
            }

            // الخطوة 1: حساب nearestId كاملاً قبل أي رسم
            let nearestId = null, minDist = Infinity;
            const vidList = Object.keys(vanetTrajectories);
            for (let i = 0; i < vidList.length; i++) {
                const vid  = vidList[i];
                const traj = vanetTrajectories[vid];
                if (!traj || traj.length === 0) continue;
                const last = traj[traj.length - 1];
                const d = Math.sqrt(
                    Math.pow((last.lat - userLat) * 111000, 2) +
                    Math.pow((last.lon - userLon) * 88000, 2)
                );
                if (d < minDist) { minDist = d; nearestId = vid; }
            }
            console.log('nearest =', nearestId, '| distance =', Math.round(minDist) + 'm');

            // ارسم كل السيارات بألوان حسب الـ quality
            Object.entries(vanetTrajectories).forEach(([vid, traj]) => {
                const last    = traj[traj.length-1];
                const isNear  = vid === nearestId;
                const quality = last.quality || 'Good';
                const color   = qualityColors[quality] || '#00eeff';
                const m = L.marker([last.lat, last.lon], {
                    icon: makeCarIcon(quality, isNear)
                }).bindTooltip(
                    `🚗 ${vid}<br>Speed: ${last.speed.toFixed(1)} km/h<br><span style="color:${color}">${quality}</span>`,
                    {direction:'top'}
                ).addTo(map);
                vanetMarkers[vid] = m;
            });

            // Trail للسيارة الأقرب
            if (nearestId) {
                const traj = vanetTrajectories[nearestId];
                const coords = traj.map(p => [p.lat, p.lon]);

                // مسار شفاف كامل
                vanetTrails['ghost'] = L.polyline(coords, {
                    color:'#00ff88', weight:2, opacity:0.25, dashArray:'5,8'
                }).addTo(map);

                // مسار متحرك
                const liveLine = L.polyline([], {color:'#00ff88', weight:3, opacity:0.9}).addTo(map);
                vanetTrails['live'] = liveLine;

                // label
                const labelIcon = L.divIcon({
                    html: `<div style="background:rgba(0,0,0,0.85);color:#00ff88;padding:3px 8px;border-radius:6px;font-size:11px;font-family:monospace;border:1px solid #00ff88;white-space:nowrap;">🚗 ${nearestId} | Nearest</div>`,
                    className: '', iconAnchor: [0,28]
                });
                // ابدأ من آخر موقع مباشرة
                const lastP = traj[traj.length - 1];
                const labelM = L.marker([lastP.lat, lastP.lon], {icon:labelIcon}).addTo(map);
                vanetTrails['label'] = labelM;

                // ضع السيارة على آخر موقع فوراً
                vanetMarkers[nearestId].setLatLng([lastP.lat, lastP.lon]);
                vanetMarkers[nearestId].setIcon(makeCarIcon(lastP.quality || 'Good', true));
                labelM.setLatLng([lastP.lat, lastP.lon]);

                // ارسم المسار الكامل مباشرة
                traj.forEach(p => liveLine.addLatLng([p.lat, p.lon]));

                // أنيميشن بسيط — السيارة تومض مكانها
                let blink = 0;
                animInterval = setInterval(() => {
                    if (blink >= 8) { clearInterval(animInterval); return; }
                    const q = lastP.quality || 'Good';
                    vanetMarkers[nearestId].setIcon(makeCarIcon(q, blink % 2 === 0));
                    blink++;
                }, 300);
            }
        }
        // ────────────────────────────────────────────────────────

        // Legend على الخريطة
        function addVanetLegend() {
            const legend = L.control({position: 'bottomleft'});
            legend.onAdd = function() {
                const div = L.DomUtil.create('div');
                div.style.cssText = 'background:rgba(0,0,0,0.8);padding:10px 14px;border-radius:10px;border:1px solid rgba(0,238,255,0.3);font-family:monospace;font-size:11px;color:white;';
                div.innerHTML = `
                    <div style="margin-bottom:6px;color:#00eeff;font-weight:bold;">V2V Quality</div>
                    <div><span style="color:#00ff88">●</span> Excellent</div>
                    <div><span style="color:#00eeff">●</span> Good</div>
                    <div><span style="color:#ffaa00">●</span> Fair</div>
                    <div><span style="color:#ff4444">●</span> Poor</div>
                `;
                return div;
            };
            legend.addTo(map);
        }


        async function fetchVanetData(start, end) {
    const panel = document.getElementById('vanet-panel-wrap');
    const wrapper = document.getElementById('vanet-below-map');
    wrapper.style.display = 'block';
    panel.innerHTML = `
        <div style="text-align:center; padding:20px; color:#00eeff">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p style="margin-top:10px; color:#00eeff">
                Analyzing VANET Network on Tartus Map...
            </p>
        </div>`;

    try {
        // أول محاولة: SUMO + TraCI (live)
        const res  = await fetch(`vanet_api.php?start=${encodeURIComponent(start)}&end=${encodeURIComponent(end)}`);
        const data = await res.json();

        if (data.error) {
            // SUMO مش شغّال، نجرب CSV fallback
            throw new Error(data.error);
        }
        displayVanetResults(data, 'live');
    } catch(e) {
        // Fallback: قراءة من CSV
        try {
            const res2 = await fetch('vanet_api.php?ns3data=1');
            const csv  = await res2.json();
            if (csv.status === 'success') {
                displayVanetResultsFromCSV(csv, start);
            } else {
                panel.innerHTML = `<div style="color:#ff4444; padding:15px; text-align:center">
                    <i class="fas fa-exclamation-triangle"></i>
                    VANET unavailable. Start SUMO to enable live analysis.
                </div>`;
            }
        } catch(e2) {
            panel.innerHTML = `<div style="color:#ff4444; padding:15px; text-align:center">VANET API Error</div>`;
        }
    }
}

function displayVanetResultsFromCSV(csv, userCoords) {
    // نحسب أقرب سيارة من CSV data
    const parts   = userCoords.split(',');
    const userLat = parseFloat(parts[0]);
    const userLon = parseFloat(parts[1]);

    let nearest = null;
    let minDist = Infinity;

    Object.entries(csv.trajectories).forEach(([vehId, traj]) => {
        const last = traj[traj.length - 1];
        const d = Math.sqrt(Math.pow((last.lat - userLat)*111000, 2) +
                            Math.pow((last.lon - userLon)*88000, 2));
        if (d < minDist) { minDist = d; nearest = { id: vehId, ...last, distance_m: Math.round(d) }; }
    });

    const stats = csv.stats;
    const fakeData = {
        status: 'success',
        nearest_car: nearest ? {
            id: nearest.id,
            distance_m: nearest.distance_m,
            speed: nearest.speed || 0,
            eta_seconds: nearest.speed > 0 ? Math.round(nearest.distance_m / nearest.speed) : 99,
            network_quality: nearest.quality || 'Good',
            delay_ms: nearest.delay ?? 8
        } : null,
        total_vehicles: csv.total_vehicles,
        network_quality_count: {
            Excellent: parseInt(stats.excellent_count) || 0,
            Good:      parseInt(stats.good_count)      || 0,
            Fair:      parseInt(stats.fair_count)       || 0,
            Poor:      parseInt(stats.poor_count)       || 0
        },
        recommendation: nearest && nearest.delay <= 8 ? 'Optimal' : 'Acceptable',
        source: 'csv'
    };
    displayVanetResults(fakeData, 'csv');
}

function displayVanetResults(data, source) {
    const panel = document.getElementById('vanet-panel-wrap');
    if (data.error || !data.nearest_car) {
        panel.innerHTML = `<p style="color:red">VANET Error: ${data.error || 'No vehicles found'}</p>`;
        return;
    }

    const car = data.nearest_car;
    const q   = data.network_quality_count;

    const qualityColor = {
        'Excellent': '#00ff88',
        'Good':      '#00eeff',
        'Fair':      '#ffaa00',
        'Poor':      '#ff4444'
    }[car.network_quality] || '#00eeff';

    const sourceBadge = source === 'csv'
        ? `<span style="background:rgba(255,170,0,0.2); color:#ffaa00; font-size:0.7rem;
                        padding:2px 8px; border-radius:10px; margin-left:8px">
                <i class="fas fa-database"></i> Cached Data
           </span>`
        : `<span style="background:rgba(0,255,136,0.2); color:#00ff88; font-size:0.7rem;
                        padding:2px 8px; border-radius:10px; margin-left:8px">
                <i class="fas fa-circle"></i> LIVE
           </span>`;

    panel.innerHTML = `
    <div style="background:rgba(0,238,255,0.05); border:1px solid #00eeff;
                border-radius:12px; padding:20px; margin-top:15px;">

        <h5 style="color:#00eeff; margin-bottom:15px; font-size:1.1rem">
            <i class="fas fa-network-wired"></i> VANET Network Analysis
            ${sourceBadge}
        </h5>

        <!-- Nearest Car -->
        <div style="background:rgba(0,0,0,0.3); border-radius:10px;
                    padding:15px; margin-bottom:12px; border:1px solid rgba(0,238,255,0.2)">
            <div style="color:#aaa; font-size:0.8rem; margin-bottom:8px">
                NEAREST AVAILABLE CAR
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px">
                <div style="text-align:center">
                    <div style="color:#00eeff; font-size:1.3rem; font-weight:700">
                        #${car.id}
                    </div>
                    <div style="color:#aaa; font-size:0.75rem">Car ID</div>
                </div>
                <div style="text-align:center">
                    <div style="color:#00ff88; font-size:1.3rem; font-weight:700">
                        ${car.distance_m}m
                    </div>
                    <div style="color:#aaa; font-size:0.75rem">Distance</div>
                </div>
                <div style="text-align:center">
                    <div style="color:#ffaa00; font-size:1.3rem; font-weight:700">
                        ${car.eta_seconds}s
                    </div>
                    <div style="color:#aaa; font-size:0.75rem">ETA</div>
                </div>
            </div>
        </div>

        <!-- Network Stats -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:12px">
            <div style="background:rgba(0,0,0,0.3); border-radius:8px;
                        padding:12px; border:1px solid rgba(0,238,255,0.2)">
                <div style="color:#aaa; font-size:0.75rem">NETWORK QUALITY</div>
                <div style="color:${qualityColor}; font-size:1.2rem; font-weight:700">
                    ${car.network_quality}
                </div>
                <div style="color:#aaa; font-size:0.75rem">Delay: ${car.delay_ms}ms</div>
            </div>
            <div style="background:rgba(0,0,0,0.3); border-radius:8px;
                        padding:12px; border:1px solid rgba(0,238,255,0.2)">
                <div style="color:#aaa; font-size:0.75rem">ACTIVE VEHICLES</div>
                <div style="color:#00eeff; font-size:1.2rem; font-weight:700">
                    ${data.total_vehicles}
                </div>
                <div style="color:#aaa; font-size:0.75rem">on Tartus Map</div>
            </div>
        </div>

        <!-- Quality Distribution -->
        <div style="background:rgba(0,0,0,0.3); border-radius:8px;
                    padding:12px; margin-bottom:12px; border:1px solid rgba(0,238,255,0.2)">
            <div style="color:#aaa; font-size:0.75rem; margin-bottom:8px">
                V2V SIGNAL DISTRIBUTION
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:5px">
                <div style="text-align:center">
                    <div style="color:#00ff88; font-weight:700">${q.Excellent}</div>
                    <div style="color:#aaa; font-size:0.7rem">Excellent</div>
                </div>
                <div style="text-align:center">
                    <div style="color:#00eeff; font-weight:700">${q.Good}</div>
                    <div style="color:#aaa; font-size:0.7rem">Good</div>
                </div>
                <div style="text-align:center">
                    <div style="color:#ffaa00; font-weight:700">${q.Fair}</div>
                    <div style="color:#aaa; font-size:0.7rem">Fair</div>
                </div>
                <div style="text-align:center">
                    <div style="color:#ff4444; font-weight:700">${q.Poor}</div>
                    <div style="color:#aaa; font-size:0.7rem">Poor</div>
                </div>
            </div>
        </div>

        <!-- Recommendation -->
        <div style="background:rgba(0,238,255,0.1); border-radius:8px;
                    padding:10px; text-align:center; border:1px solid rgba(0,238,255,0.3)">
            <i class="fas fa-check-circle" style="color:#00ff88"></i>
            <span style="color:white; font-weight:600; margin-left:8px">
                VANET Decision: ${data.recommendation}
            </span>
        </div>
    </div>`;
    
    // نقوم بتمرير data (التي تمثل vanetPayload) و tripData (بيانات الرحلة من نظام أوبر)
    if (typeof vanInit === "function") {
        vanInit(data, tripData);}
    
}


// ── زر الطوارئ — المنطق ────────────────────────────────────────
// يظهر الزر بعد ما المستخدم يحدد نقطة البداية (أول كليكة على الخريطة)
function showAccidentBtn() {
    document.getElementById('accident-float-btn').classList.add('visible');
}

// الانتقال لصفحة accident_report.php مع حفظ بيانات السيارة الأقرب
function goToAccidentReport() {
    // إذا عندنا بيانات VANET من dispatch-vehicle نحفظها
    // (tripData بيتعبّى من الـ map click في book_trip)
    if (tripData && tripData.nearestVehicle) {
        localStorage.setItem('vehicle', JSON.stringify(tripData.nearestVehicle));
    }
    window.location.href = 'accident_report.php';
}
// ───────────────────────────────────────────────────────────────
    </script>

</body>
</html>
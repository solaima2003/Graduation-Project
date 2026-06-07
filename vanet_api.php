<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ─── إذا طلبوا بيانات NS-3 من الـ CSV ────────────────────────────
if (isset($_GET['ns3data'])) {
    $basePath = __DIR__ . '/';

    // قراءة vehicle_positions.csv
    // الأعمدة: time, id, x, y, lat, lon, speed, quality, delay
    $positions = [];
    if (file_exists($basePath . 'vehicle_positions.csv')) {
        $f = fopen($basePath . 'vehicle_positions.csv', 'r');
        fgetcsv($f); // skip header
        while (($row = fgetcsv($f)) !== false) {
            if (count($row) < 6) continue;
            $time    = (float)$row[0];
            $veh_id  = trim($row[1]);          // ← string مثل "veh0"
            $lat     = (float)$row[4];          // ← lat مباشرة من CSV
            $lon     = (float)$row[5];          // ← lon مباشرة من CSV
            $speed   = isset($row[6]) ? (float)$row[6] : 0;
            $quality = isset($row[7]) ? trim($row[7]) : '';
            $delay   = isset($row[8]) ? (int)$row[8] : 0;
            $positions[$time][$veh_id] = [
                'lat'     => round($lat, 6),
                'lon'     => round($lon, 6),
                'speed'   => $speed,
                'quality' => $quality,
                'delay'   => $delay
            ];
        }
        fclose($f);
    }

    // قراءة v2v_links.csv
    // الأعمدة: time, veh_i, veh_j, distance
    $v2vLinks = [];
    if (file_exists($basePath . 'v2v_links.csv')) {
        $f = fopen($basePath . 'v2v_links.csv', 'r');
        fgetcsv($f); // skip header
        while (($row = fgetcsv($f)) !== false) {
            if (count($row) < 4) continue;
            $time  = (float)$row[0];
            $vi    = trim($row[1]);             // ← string مثل "veh0"
            $vj    = trim($row[2]);
            $dist  = (float)$row[3];
            $v2vLinks[$time][] = ['i' => $vi, 'j' => $vj, 'dist' => round($dist, 1)];
        }
        fclose($f);
    }

    // قراءة network_stats.csv
    $stats = [];
    if (file_exists($basePath . 'network_stats.csv')) {
        $f = fopen($basePath . 'network_stats.csv', 'r');
        fgetcsv($f); // skip header
        while (($row = fgetcsv($f)) !== false) {
            if (count($row) >= 2)
                $stats[trim($row[0])] = trim($row[1]);
        }
        fclose($f);
    }

    // بناء trajectories لكل سيارة
    $times = array_keys($positions);
    sort($times);

    $trajectories = [];
    foreach ($times as $t) {
        foreach ($positions[$t] as $veh_id => $data) {
            $trajectories[$veh_id][] = [
                'time'    => $t,
                'lat'     => $data['lat'],
                'lon'     => $data['lon'],
                'speed'   => $data['speed'],
                'quality' => $data['quality'],
                'delay'   => $data['delay']
            ];
        }
    }

    echo json_encode([
        'status'         => 'success',
        'times'          => $times,
        'trajectories'   => $trajectories,
        'v2v_links'      => $v2vLinks,
        'stats'          => $stats,
        'total_vehicles' => count($trajectories),
        'total_steps'    => count($times)
    ]);
    exit;
}

// ─── الكود الأصلي ─────────────────────────────────────────────────
$start = $_GET['start'] ?? '';
$end   = $_GET['end']   ?? '';

if (empty($start) || empty($end)) {
    echo json_encode(['error' => 'Missing coordinates']);
    exit;
}

$python = 'C:\\Users\\ccl\\AppData\\Local\\Programs\\Python\\Python313\\python.exe';
$script = 'C:\\Users\\ccl\\vanet_decision.py';
$cmd = "$python $script " . escapeshellarg($start) . " " . escapeshellarg($end) . " 2>&1";

$output = shell_exec($cmd);
$result = json_decode($output, true);

if (!$result) {
    echo json_encode(['error' => 'Simulation failed', 'raw' => $output]);
    exit;
}

// Save to database
if ($result['status'] === 'success' && isset($_GET['booking_id'])) {
    include 'connection.php';
    $car     = $result['nearest_car'];
    $quality = $car['network_quality'];
    $delay   = $car['delay_ms'];
    $car_id  = $car['id'];
    $stmt = $conn->prepare(
        "UPDATE passengers SET network_quality=?, vanet_delay=?, nearest_car=? WHERE id=?"
    );
    $stmt->execute([$quality, $delay, $car_id, $_GET['booking_id']]);
}

echo json_encode($result);
?>
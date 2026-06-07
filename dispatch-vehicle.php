<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (
    !$data ||
    !isset($data['location']) ||
    !isset($data['location']['latitude']) ||
    !isset($data['location']['longitude'])
) {
    echo json_encode([
        "status"  => "error",
        "message" => "No valid location received"
    ]);
    exit;
}

$lat = (float)$data['location']['latitude'];
$lng = (float)$data['location']['longitude'];

// ─── إصلاح 1: Haversine بدل Euclidean ───────────────────────
// Euclidean كانت تعطي نتائج خاطئة لأن درجة latitude ≠ درجة longitude بالمسافة
function haversine($lat1, $lng1, $lat2, $lng2)
{
    $R    = 6371; // كيلومتر
    $dLat = deg2rad($lat2 - $lat1);
    $dLng = deg2rad($lng2 - $lng1);
    $a    = sin($dLat/2) * sin($dLat/2)
          + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
          * sin($dLng/2) * sin($dLng/2);
    return $R * 2 * atan2(sqrt($a), sqrt(1 - $a)); // بالكيلومتر
}

// ─── إصلاح 2: قراءة السيارات من vehicle_positions.csv ────────
// بدل الـ hardcoded array، نقرأ آخر موقع لكل سيارة من CSV الـ VANET
function loadVehiclesFromCSV($csvPath)
{
    $latest = [];

    if (!file_exists($csvPath)) {
        return [];
    }

    $fh = fopen($csvPath, 'r');
    fgetcsv($fh); // تخطي header: time,id,x,y,lat,lon,speed,quality,delay

    while (($row = fgetcsv($fh)) !== false) {
        if (count($row) < 7) continue;
        $id = $row[1];
        // نحتفظ بآخر سجل لكل سيارة (أحدث موقع)
        $latest[$id] = $row;
    }
    fclose($fh);

    $vehicles = [];
    foreach ($latest as $row) {
        $vehicles[] = [
            "id"              => $row[1],
            "lat"             => (float)$row[4],
            "lng"             => (float)$row[5],
            "speed"           => (float)$row[6],
            "available"       => true,
            "network_quality" => isset($row[7]) ? trim($row[7]) : "Poor",
            "delay_ms"        => isset($row[8]) ? (int)$row[8]  : 35,
        ];
    }
    return $vehicles;
}

// حاول تقرأ من CSV، إذا ما في ملف استخدم بيانات ثابتة fallback
$csvPath = __DIR__ . '/vehicle_positions.csv';
$vehicles = loadVehiclesFromCSV($csvPath);

if (empty($vehicles)) {
    // fallback: البيانات الأصلية + إضافة حقول VANET
    $vehicles = [
        ["id"=>1,"lat"=>33.50,"lng"=>36.30,"available"=>true, "speed"=>40,"network_quality"=>"Good","delay_ms"=>8],
        ["id"=>2,"lat"=>33.60,"lng"=>36.20,"available"=>true, "speed"=>70,"network_quality"=>"Fair","delay_ms"=>15],
        ["id"=>3,"lat"=>33.40,"lng"=>36.40,"available"=>false,"speed"=>30,"network_quality"=>"Poor","delay_ms"=>35],
    ];
}

// ─── إصلاح 3: Scoring يشمل بيانات VANET ─────────────────────
// الأصل: dist*0.5 + eta*0.3 + traffic*0.2
// الجديد: dist*0.4 + eta*0.3 + network_quality*0.2 + delay*0.1
$qualityWeight = [
    "Excellent" => 0.0,
    "Good"      => 0.25,
    "Fair"      => 0.6,
    "Poor"      => 1.0,
];

$bestVehicle = null;
$bestScore   = PHP_FLOAT_MAX;

foreach ($vehicles as $v) {

    if (!$v['available']) continue;

    $dist = haversine($lat, $lng, $v['lat'], $v['lng']); // كيلومتر
    $eta  = $dist / max($v['speed'], 1);                 // ساعة

    $netQ      = $qualityWeight[$v['network_quality']] ?? 1.0;
    $delayNorm = min($v['delay_ms'] / 100, 1.0);

    $score = ($dist      * 0.4)
           + ($eta       * 0.3)
           + ($netQ      * 0.2)
           + ($delayNorm * 0.1);

    if ($score < $bestScore) {
        $bestScore   = $score;
        $bestVehicle = $v;
    }
}

if (!$bestVehicle) {
    echo json_encode([
        "status"  => "error",
        "message" => "No available vehicle found"
    ]);
} else {
    $dist_km = haversine($lat, $lng, $bestVehicle['lat'], $bestVehicle['lng']);
    $eta_min = $bestVehicle['speed'] > 0
        ? round(($dist_km / $bestVehicle['speed']) * 60, 1)
        : null;

    echo json_encode([
        "status"  => "success",
        "vehicle" => array_merge($bestVehicle, [
            "distance_km" => round($dist_km, 2),
            "eta_min"     => $eta_min,
        ])
    ]);
}

exit;
?>
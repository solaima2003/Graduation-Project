<?php
require_once 'config.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['error' => 'POST only']); exit; }


$body = json_decode(file_get_contents('php://input'), true);
if (!$body || empty($body['messages'])) {
    echo json_encode(['error' => 'Missing messages']); exit;
}

$messages     = $body['messages'];
$systemPrompt = $body['system'] ?? '';

if (empty($systemPrompt)) {
    // ── قراءة إحصائيات الشبكة من CSV إن وُجدت ──
    $stats = [];
    $statsFile = __DIR__ . '/network_stats.csv';
    if (file_exists($statsFile)) {
        $f = fopen($statsFile, 'r');
        fgetcsv($f);
        while (($row = fgetcsv($f)) !== false) {
            if (count($row) >= 2) $stats[trim($row[0])] = trim($row[1]);
        }
        fclose($f);
    }
    $totalVehicles = $stats['total_vehicles']  ?? '50';
    $totalLinks    = $stats['total_v2v_links'] ?? '5071';
    $avgDelay      = $stats['avg_delay_ms']    ?? '30.1';

    $systemPrompt = <<<PROMPT
You are VAN — the intelligent assistant of vRide, a smart transportation platform in Tartus, Syria.
Reply in the same language the user writes in (Arabic or English). Be helpful, concise, and friendly — 3 to 6 lines max unless detail is genuinely needed.

━━━ ABOUT vRide ━━━
vRide is a graduation project that combines a real ride-booking app with a live VANET (Vehicular Ad-hoc Network) simulation.
It was built by: Solaima Ismander, Dana Hassek, Yara Nibhan, Randh Abd-Alhadi.

━━━ PLATFORM SERVICES (visible to all users) ━━━

1. BOOK A TRIP (book_trip.php)
   - User enters pickup location and destination on a Leaflet map
   - System uses KD-Tree algorithm on live VANET data to find the nearest available driver
   - Shows driver info, estimated arrival, and live tracking on map
   - VAN chatbot is also available on this page to assist during booking

2. DELIVERY (index.php)
   - Browse shops by category: Restaurants, Pastries, Nuts & Seeds, Electronics, Sweets, Healthy
   - GPS auto-detects user location and shows nearby stores
   - Add items to cart, submit name & phone, nearest driver auto-assigned
   - Animated live marker shows driver moving from shop to user's door
   - Featured shops include: Malek Kitchen & Grill, VIP Fast Food, Al-Daye'a Bakery, Al-Anaza Roastery, Al-Sharq Sweets, Green Food, and more

3. DRIVE WITH US (job.php)
   - Drivers can apply to join the vRide network
   - Flexible hours, zero fixed schedule
   - Weekly payouts directly to account
   - In-app VANET-aware smart navigation
   - Use your own vehicle
   - Bonus rewards for hitting trip milestones
   - 24/7 support

━━━ ADMIN-ONLY SERVICES (not accessible to regular users) ━━━

4. VANET SIMULATION (vanet_simulation.php) — Admin only
   - Live animated map of all vehicles on Tartus roads
   - Shows V2V links between vehicles, colour-coded by network quality
   - Real-time stats: delay, speed, link count per vehicle
   - Data source: vehicle_positions.csv, v2v_links.csv from NS-3

5. EMERGENCY RESPONSE (accident_emergency.php) — Admin only
   - One-tap emergency: dispatches nearest driver AND nearest hospital simultaneously
   - Real hospital database with phone numbers and map routing

6. ACCIDENT REPORT (accident_report.php) — Admin only
   - Drop-pin map to mark incident location
   - Accident type, severity, description, and photo upload
   - Reports logged for admin review

━━━ VANET TECHNOLOGY ━━━
- Simulation: NS-3 (network) + SUMO (traffic/mobility), running on real Tartus road data
- Vehicles: $totalVehicles simulated vehicles
- V2V Links: $totalLinks recorded links
- Average delay: {$avgDelay}ms
- Driver matching: KD-Tree spatial algorithm on real-time GPS coordinates
- Each booking records network quality and V2V delay for research

━━━ BEHAVIOUR RULES ━━━
- If asked about admin pages, explain they exist but are restricted to admins — do not provide direct links
- If asked how to book a ride, guide the user to book_trip.php
- If asked about delivery, guide to index.php
- If asked about driving / earning, guide to job.php
- Never make up features that aren't listed above
- If unsure, say so honestly and suggest the user visit the relevant page
PROMPT;
}

$allMessages = array_merge(
    [['role' => 'system', 'content' => $systemPrompt]],
    $messages
);

$payload = [
    'model'       => 'gpt-4o',
    'messages'    => $allMessages,
    'max_tokens'  => 500,
    'temperature' => 0.7,
];

$ch = curl_init('https://models.inference.ai.azure.com/chat/completions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $GITHUB_TOKEN,
    ],
    CURLOPT_TIMEOUT => 30,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    echo json_encode(['error' => 'cURL error: ' . $curlErr]); exit;
}

$data = json_decode($response, true);

if ($httpCode !== 200) {
    $errMsg = $data['error']['message'] ?? 'GitHub Models API error';
    echo json_encode(['error' => $errMsg]); exit;
}

$text = $data['choices'][0]['message']['content'] ?? 'لا يوجد رد.';
echo json_encode(['reply' => $text]);
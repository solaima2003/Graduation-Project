<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accident Report — vRide</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="icon" type="image/svg+xml" href="favicon.svg">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: "Poppins", sans-serif;
    background: #0f172a;
    color: white;
    min-height: 100vh;
}

/* ── Layout ── */
.page {
    display: grid;
    grid-template-columns: 1fr 400px;
    grid-template-rows: auto 1fr;
    min-height: 100vh;
}

/* ── Header ── */
.top-bar {
    grid-column: 1 / -1;
    background: rgba(15,23,42,0.97);
    border-bottom: 1px solid rgba(239,68,68,0.3);
    padding: 14px 24px;
    display: flex;
    align-items: center;
    gap: 14px;
}
.top-bar .brand { font-size: 1.2rem; font-weight: 700; color: white; }
.emergency-badge {
    background: rgba(239,68,68,0.15);
    border: 1px solid rgba(239,68,68,0.4);
    color: #f87171;
    padding: 4px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
}
.pulse-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #ef4444;
    animation: pulse 1.4s infinite;
}

@keyframes pulse-car {
    0%,100% { box-shadow: 0 0 0 0 rgba(251,191,36,0.6); }
    50%      { box-shadow: 0 0 0 8px rgba(251,191,36,0); }
}
@keyframes pulse {
    0%,100% { opacity:1; box-shadow: 0 0 0 0 rgba(239,68,68,0.5); }
    50%      { opacity:.7; box-shadow: 0 0 0 5px rgba(239,68,68,0); }
}
.back-btn {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.1);
    color: white;
    padding: 8px 18px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: .2s;
    font-family: "Poppins", sans-serif;
    cursor: pointer;
}
.back-btn:hover { background: rgba(255,255,255,0.12); color: white; }

/* ── خريطة (يسار) ── */
.map-side {
    position: relative;
    background: #1e293b;
}
#acc-map {
    width: 100%;
    height: 100%;
    min-height: 500px;
}
.map-overlay-label {
    position: absolute;
    top: 16px;
    left: 16px;
    background: rgba(15,23,42,0.88);
    border: 1px solid rgba(0,238,255,0.25);
    border-radius: 10px;
    padding: 8px 14px;
    font-size: 12px;
    color: #94a3b8;
    backdrop-filter: blur(6px);
    pointer-events: none;
    z-index: 500;
}
.map-overlay-label span { color: #22d3ee; font-weight: 600; }

/* ── Panel (يمين) ── */
.info-side {
    background: #0f172a;
    border-left: 1px solid rgba(255,255,255,0.06);
    overflow-y: auto;
    display: flex;
    flex-direction: column;
}

/* ── Timeline ── */
.timeline-section {
    padding: 20px 20px 0;
}
.timeline-title {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #64748b;
    margin-bottom: 16px;
}
.timeline {
    display: flex;
    flex-direction: column;
    gap: 0;
}
.tl-step {
    display: flex;
    gap: 14px;
    padding-bottom: 20px;
    position: relative;
}
.tl-step:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 30px;
    width: 2px;
    height: calc(100% - 10px);
    background: rgba(255,255,255,0.08);
}
.tl-step.done::before  { background: rgba(16,185,129,0.4); }
.tl-step.active::before { background: rgba(251,191,36,0.4); }

.tl-dot {
    width: 30px; height: 30px;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
    border: 2px solid rgba(255,255,255,0.1);
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
    position: relative;
    z-index: 1;
}
.tl-step.done .tl-dot   { background: rgba(16,185,129,0.2);  border-color: #10b981; }
.tl-step.active .tl-dot { background: rgba(251,191,36,0.2);  border-color: #fbbf24; animation: pulse-y 1.5s infinite; }
@keyframes pulse-y {
    0%,100% { box-shadow: 0 0 0 0 rgba(251,191,36,0.4); }
    50%      { box-shadow: 0 0 0 6px rgba(251,191,36,0); }
}

.tl-content { flex: 1; padding-top: 4px; }
.tl-label { font-size: 14px; font-weight: 600; color: white; }
.tl-sub   { font-size: 12px; color: #64748b; margin-top: 2px; }
.tl-step.done  .tl-label { color: #34d399; }
.tl-step.active .tl-label { color: #fde68a; }

/* ── Vehicle Card ── */
.vehicle-section {
    margin: 16px 20px 0;
    background: rgba(30,41,59,0.7);
    border: 1px solid rgba(0,238,255,0.2);
    border-radius: 14px;
    padding: 16px;
}
.section-label {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #64748b;
    margin-bottom: 12px;
}
.vehicle-id-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}
.vehicle-icon {
    width: 44px; height: 44px;
    background: linear-gradient(135deg, #1e40af, #1d4ed8);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
}
.vehicle-id   { font-size: 1.2rem; font-weight: 700; color: #22d3ee; }
.vehicle-sub  { font-size: 12px; color: #64748b; }

.v-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}
.v-cell {
    background: rgba(15,23,42,0.6);
    border-radius: 8px;
    padding: 10px;
}
.v-cell .lbl { font-size: 11px; color: #64748b; margin-bottom: 4px; }
.v-cell .val { font-size: 15px; font-weight: 600; color: white; }

.q-badge {
    padding: 2px 10px; border-radius: 20px;
    font-size: 12px; font-weight: 700;
}
.q-Excellent { background:#10b981; color:#fff; }
.q-Good      { background:#22d3ee; color:#000; }
.q-Fair      { background:#f59e0b; color:#000; }
.q-Poor      { background:#ef4444; color:#fff; }

#no-vehicle-msg {
    text-align: center;
    color: #64748b;
    padding: 10px;
    font-size: 14px;
}

/* ── Safety Instructions ── */
.safety-section {
    margin: 16px 20px 0;
}
.accordion-item {
    background: rgba(30,41,59,0.5);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 10px;
    margin-bottom: 6px;
    overflow: hidden;
}
.accordion-btn {
    width: 100%;
    background: none;
    border: none;
    color: white;
    padding: 12px 16px;
    text-align: left;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: "Poppins", sans-serif;
    transition: background .2s;
}
.accordion-btn:hover { background: rgba(255,255,255,0.04); }
.accordion-btn .acc-icon { font-size: 15px; width: 22px; text-align:center; }
.accordion-btn .acc-arrow {
    margin-left: auto;
    font-size: 11px;
    color: #64748b;
    transition: transform .25s;
}
.accordion-btn.open .acc-arrow { transform: rotate(180deg); }
.accordion-body {
    max-height: 0;
    overflow: hidden;
    transition: max-height .3s ease;
}
.accordion-body.open { max-height: 300px; }
.accordion-body p {
    padding: 0 16px 14px;
    font-size: 13px;
    color: #94a3b8;
    line-height: 1.7;
}

/* ── Emergency Call ── */
.emergency-call {
    margin: 16px 20px 20px;
    background: rgba(239,68,68,0.1);
    border: 1px solid rgba(239,68,68,0.25);
    border-radius: 14px;
    padding: 16px;
    text-align: center;
}
.emergency-call p { font-size: 12px; color: #94a3b8; margin-bottom: 10px; }
.call-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #dc2626;
    color: white;
    border: none;
    border-radius: 25px;
    padding: 10px 22px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    font-family: "Poppins", sans-serif;
    text-decoration: none;
    transition: .2s;
}
.call-btn:hover { background: #b91c1c; color: white; }

/* ── Status Box ── */
.status-section {
    margin: 16px 20px 0;
    background: rgba(16,185,129,0.08);
    border: 1px solid rgba(16,185,129,0.2);
    border-radius: 12px;
    padding: 14px 16px;
}
.status-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #94a3b8;
    padding: 4px 0;
}
.status-row .dot { color: #34d399; }

/* ── Mobile ── */
@media (max-width: 768px) {
    .page { grid-template-columns: 1fr; }
    .map-side { height: 40vh; }
    .info-side { border-left: none; border-top: 1px solid rgba(255,255,255,0.06); }
}
</style>
</head>
<body>

<div class="page">

    <!-- ── Header ────────────────────────────────── -->
    <div class="top-bar">
        <div class="brand">🚗 vRide</div>
        <div class="emergency-badge">
            <div class="pulse-dot"></div>
            Emergency Active
        </div>
        <a href="book_trip.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
    </div>

    <!-- ── الخريطة ──────────────────────────────── -->
    <div class="map-side">
        <div class="map-overlay-label">
            📍 Your location + <span id="map-vehicle-label">nearest vehicle</span>
        </div>
        <div id="acc-map"></div>
    </div>

    <!-- ── Panel ────────────────────────────────── -->
    <div class="info-side">

        <!-- Timeline -->
        <div class="timeline-section">
            <div class="timeline-title">Emergency Status</div>
            <div class="timeline">
                <div class="tl-step done">
                    <div class="tl-dot">✓</div>
                    <div class="tl-content">
                        <div class="tl-label">Report Submitted</div>
                        <div class="tl-sub">Accident reported successfully</div>
                    </div>
                </div>
                <div class="tl-step done" id="step-vehicle">
                    <div class="tl-dot">✓</div>
                    <div class="tl-content">
                        <div class="tl-label">Vehicle Dispatched</div>
                        <div class="tl-sub" id="step-vehicle-sub">Finding nearest vehicle...</div>
                    </div>
                </div>
                <div class="tl-step active" id="step-enroute">
                    <div class="tl-dot">🚗</div>
                    <div class="tl-content">
                        <div class="tl-label">Vehicle En Route</div>
                        <div class="tl-sub" id="step-eta-sub">Calculating ETA...</div>
                    </div>
                </div>
                <div class="tl-step" id="step-arrival">
                    <div class="tl-dot">🏁</div>
                    <div class="tl-content">
                        <div class="tl-label">Vehicle Arriving</div>
                        <div class="tl-sub">Stay at your location</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Confirmed Status -->
        <div class="status-section">
            <div class="status-row"><span class="dot">✅</span> Accident report submitted</div>
            <div class="status-row"><span class="dot">📍</span> Location shared with support team</div>
            <div class="status-row" id="status-vehicle-row">
                <span class="dot">🚗</span> <span id="status-vehicle-text">Retrieving replacement vehicle...</span>
            </div>
        </div>

        <!-- Vehicle Card -->
        <div class="vehicle-section">
            <div class="section-label">Replacement Vehicle (VANET)</div>
            <div id="vehicle-data">
                <div id="no-vehicle-msg">
                    <i class="fas fa-spinner fa-spin"></i> Loading vehicle info...
                </div>
            </div>
        </div>

        <!-- Safety Instructions — Accordion -->
        <div class="safety-section">
            <div class="section-label" style="padding: 0 0 8px 2px;">Emergency Safety Instructions</div>

            <div class="accordion-item">
                <button class="accordion-btn open" onclick="toggleAcc(this)">
                    <span class="acc-icon">😌</span> Stay Calm & Assess
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="accordion-body open">
                    <p>Remain calm and assess the situation carefully. Do not panic — help is on the way.</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-btn" onclick="toggleAcc(this)">
                    <span class="acc-icon">🛡️</span> Ensure Personal Safety
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="accordion-body">
                    <p>Move yourself and passengers to a safe location away from traffic if possible. Do not leave the scene unless your safety is at risk.</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-btn" onclick="toggleAcc(this)">
                    <span class="acc-icon">🩹</span> Check for Injuries
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="accordion-body">
                    <p>Check yourself and others for injuries. Call emergency services immediately if anyone is injured.</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-btn" onclick="toggleAcc(this)">
                    <span class="acc-icon">⚠️</span> Hazard Lights & Visibility
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="accordion-body">
                    <p>Activate your vehicle's hazard warning lights immediately. If safe, place warning triangles around the vehicle.</p>
                </div>
            </div>

            <div class="accordion-item">
                <button class="accordion-btn" onclick="toggleAcc(this)">
                    <span class="acc-icon">🤝</span> Cooperate with Authorities
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="accordion-body">
                    <p>Follow all official instructions from emergency responders and authorities. A replacement vehicle request has been submitted via VANET.</p>
                </div>
            </div>
        </div>

        <!-- Emergency Call -->
        <div class="emergency-call">
            <p>Need immediate assistance?</p>
            <a href="tel:112" class="call-btn">
                <i class="fas fa-phone"></i> Call Emergency — 112
            </a>
        </div>

    </div><!-- /info-side -->
</div><!-- /page -->

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>

// ── قراءة بيانات السيارة من localStorage ───────────────────
const vehicle = JSON.parse(localStorage.getItem("vehicle") || "null");

// ── Accordion ───────────────────────────────────────────────
function toggleAcc(btn) {
    const body = btn.nextElementSibling;
    btn.classList.toggle('open');
    body.classList.toggle('open');
}

// ── تحديث الـ UI ────────────────────────────────────────────
if (vehicle) {
    const q = vehicle.network_quality || vehicle.quality || "Unknown";

    // Timeline
    document.getElementById('step-vehicle-sub').textContent =
        "Vehicle #" + vehicle.id + " dispatched";
    // حساب ETA: إما من dispatch-vehicle أو نحسبها يدوياً من المسافة والسرعة
    let etaMin = vehicle.eta_min ?? null;
    if (!etaMin && vehicle.distance_km && vehicle.speed && vehicle.speed > 0) {
        etaMin = Math.round((vehicle.distance_km / vehicle.speed) * 60);
    }
    if (!etaMin && vehicle.distance_m && vehicle.speed && vehicle.speed > 0) {
        etaMin = Math.round(((vehicle.distance_m / 1000) / vehicle.speed) * 60);
    }
    document.getElementById('step-eta-sub').textContent =
        etaMin ? "ETA ~" + etaMin + " min" : "Vehicle is nearby";

    // Status row
    document.getElementById('status-vehicle-text').textContent =
        "Replacement Vehicle #" + vehicle.id + " dispatched" +
        (q !== "Unknown" ? " — Network: " + q : "");

    // Vehicle card
    document.getElementById('vehicle-data').innerHTML = `
        <div class="vehicle-id-row">
            <div class="vehicle-icon">🚗</div>
            <div>
                <div class="vehicle-id">#${vehicle.id}</div>
                <div class="vehicle-sub">Replacement Vehicle</div>
            </div>
        </div>
        <div class="v-grid">
            <div class="v-cell">
                <div class="lbl">Speed</div>
                <div class="val">${vehicle.speed ?? "—"} <small style="font-size:11px;color:#64748b">km/h</small></div>
            </div>
            <div class="v-cell">
                <div class="lbl">ETA</div>
                <div class="val">${etaMin ?? "—"} <small style="font-size:11px;color:#64748b">min</small></div>
            </div>
            <div class="v-cell">
                <div class="lbl">Network Quality</div>
                <div class="val"><span class="q-badge q-${q}">${q}</span></div>
            </div>
            <div class="v-cell">
                <div class="lbl">Delay</div>
                <div class="val">${vehicle.delay_ms ?? vehicle.delay ?? "—"} <small style="font-size:11px;color:#64748b">ms</small></div>
            </div>
        </div>
    `;

    document.getElementById('map-vehicle-label').textContent =
        "Vehicle #" + vehicle.id;

} else {
    document.getElementById('vehicle-data').innerHTML =
        '<div id="no-vehicle-msg">❌ No vehicle assigned</div>';
    document.getElementById('status-vehicle-text').textContent = "No vehicle assigned";
    document.getElementById('step-vehicle').classList.remove('done');
    document.getElementById('map-vehicle-label').textContent = "no vehicle found";
}

// ── الخريطة ──────────────────────────────────────────────────
const map = L.map('acc-map', { zoomControl: true });

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

// أيقونة المستخدم
const userIcon = L.divIcon({
    html: '<div style="background:#ef4444;width:16px;height:16px;border-radius:50%;border:3px solid white;box-shadow:0 0 10px rgba(239,68,68,0.8)"></div>',
    iconSize: [16,16], iconAnchor: [8,8]
});

// أيقونة السيارة
const carIcon = L.divIcon({
    html: '<div style="background:#22d3ee;width:16px;height:16px;border-radius:50%;border:3px solid white;box-shadow:0 0 10px rgba(34,211,238,0.8)"></div>',
    iconSize: [16,16], iconAnchor: [8,8]
});

// ── الخريطة تعرض السيارات من VANET CSV ──────────────────────
// مركز تارطوس — نفس منطقة السيمولايشن
const TARTUS_CENTER = [34.890, 35.892];
map.setView(TARTUS_CENTER, 14);

// أيقونة حادث (موقع افتراضي وسط الخريطة)
const accidentIcon = L.divIcon({
    html: `<div style="
        background:#ef4444; width:20px; height:20px;
        border-radius:50%; border:3px solid white;
        box-shadow:0 0 12px rgba(239,68,68,0.9);
        display:flex; align-items:center; justify-content:center;
        font-size:10px;">🚨</div>`,
    iconSize: [20,20], iconAnchor: [10,10]
});

// موقع الحادث = مركز تارطوس (يمثل موقع المستخدم في السيمولايشن)
const accLat = 34.890, accLng = 35.892;
L.marker([accLat, accLng], { icon: accidentIcon })
 .addTo(map)
 .bindPopup('<b>🚨 Accident Location</b><br>Your reported position')
 .openPopup();

// ── تحميل كل السيارات من VANET CSV عبر vanet_api.php ─────────
fetch('vanet_api.php?ns3data=1')
    .then(r => r.json())
    .then(csv => {
        if (csv.status !== 'success') return;

        // أخذ آخر موقع لكل سيارة
        const lastPositions = {};
        Object.entries(csv.trajectories).forEach(([vehId, traj]) => {
            lastPositions[vehId] = traj[traj.length - 1];
        });

        // إيجاد أقرب سيارة للحادث (نفس منطق dispatch-vehicle.php)
        let nearest = null, minDist = Infinity;
        Object.entries(lastPositions).forEach(([vehId, pos]) => {
            const d = Math.sqrt(
                Math.pow((pos.lat - accLat) * 111000, 2) +
                Math.pow((pos.lon - accLng) * 88000, 2)
            );
            if (d < minDist) {
                minDist = d;
                nearest = { id: vehId, ...pos, distance_m: Math.round(d) };
            }
        });

        // رسم كل السيارات على الخريطة
        const qualityColor = { Excellent:'#00ff88', Good:'#22d3ee', Fair:'#f59e0b', Poor:'#94a3b8' };
        Object.entries(lastPositions).forEach(([vehId, pos]) => {
            const isNearest = nearest && vehId === nearest.id;
            const color = isNearest ? '#fbbf24' : (qualityColor[pos.quality] || '#94a3b8');
            const size  = isNearest ? 18 : 11;

            const icon = L.divIcon({
                html: `<div style="
                    background:${color}; width:${size}px; height:${size}px;
                    border-radius:50%; border:2px solid rgba(255,255,255,0.8);
                    box-shadow:0 0 6px ${color}88;
                    ${isNearest ? 'animation:pulse-car 1.5s infinite;' : ''}
                "></div>`,
                iconSize: [size,size], iconAnchor: [size/2,size/2]
            });

            const marker = L.marker([pos.lat, pos.lon], { icon })
                .addTo(map)
                .bindPopup(`
                    <b>${isNearest ? '⭐ Nearest — ' : ''}Vehicle #${vehId}</b><br>
                    Speed: ${pos.speed} km/h<br>
                    Quality: ${pos.quality}<br>
                    Delay: ${pos.delay} ms
                    ${isNearest ? '<br><b>✅ Dispatched to accident</b>' : ''}
                `);

            if (isNearest) marker.openPopup();
        });

        // خط بين الحادث والسيارة الأقرب
        if (nearest) {
            L.polyline([[accLat, accLng], [nearest.lat, nearest.lon]], {
                color: '#fbbf24',
                weight: 2,
                dashArray: '6,6',
                opacity: 0.8
            }).addTo(map);

            document.getElementById('map-vehicle-label').textContent =
                'Vehicle #' + nearest.id + ' — ' + Math.round(nearest.distance_m) + 'm away';
        }
    })
    .catch(() => {
        // إذا ما في API، نعرض فقط السيارة من localStorage
        if (vehicle && vehicle.lat && vehicle.lng) {
            L.marker([vehicle.lat, vehicle.lng], { icon: carIcon })
             .addTo(map)
             .bindPopup('<b>🚗 Vehicle #' + vehicle.id + '</b>');
            map.setView([vehicle.lat, vehicle.lng], 14);
        }
    });

</script>
</body>
</html>
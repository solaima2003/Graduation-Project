<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VANET Simulation — Tartus</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Exo+2:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        :root {
            --bg:       #070d1a;
            --panel:    #0c1628;
            --border:   rgba(0,220,255,0.18);
            --cyan:     #00dcff;
            --green:    #00ff99;
            --orange:   #ff9500;
            --red:      #ff3b5c;
            --mono:     'Share Tech Mono', monospace;
            --body:     'Exo 2', sans-serif;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:var(--body); background:var(--bg); color:#e0f0ff; height:100vh; overflow:hidden; }

        /* ── HEADER ── */
        .hdr {
            height: 52px;
            background: rgba(0,220,255,0.04);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: relative;
            z-index: 100;
        }
        .hdr-title {
            font-family: var(--mono);
            color: var(--cyan);
            font-size: 1rem;
            letter-spacing: 2px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .hdr-title .dot {
            width: 8px; height: 8px;
            background: var(--green);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.4;transform:scale(1.4)} }

        .hdr-right { display:flex; align-items:center; gap:16px; }
        .hdr-stat {
            font-family: var(--mono);
            font-size: 0.75rem;
            color: #aaa;
        }
        .hdr-stat span { color: var(--cyan); }
        .back-btn {
            font-size: 0.8rem;
            color: #666;
            text-decoration: none;
            border: 1px solid #333;
            padding: 4px 12px;
            border-radius: 4px;
            transition: all 0.2s;
        }
        .back-btn:hover { color: var(--cyan); border-color: var(--cyan); }

        /* ── LAYOUT ── */
        .layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            height: calc(100vh - 52px);
        }

        /* ── MAP ── */
        .map-wrap { position: relative; }
        #map { width:100%; height:100%; }

        /* Map overlay info */
        .map-overlay {
            position: absolute;
            top: 12px; left: 12px;
            z-index: 500;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .map-badge {
            background: rgba(7,13,26,0.88);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 6px 12px;
            font-family: var(--mono);
            font-size: 0.72rem;
            color: var(--cyan);
            backdrop-filter: blur(8px);
        }
        .map-badge .label { color: #556; margin-right: 6px; }

        /* Step slider */
        .step-control {
            position: absolute;
            bottom: 16px; left: 50%;
            transform: translateX(-50%);
            z-index: 500;
            background: rgba(7,13,26,0.92);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            backdrop-filter: blur(10px);
            min-width: 340px;
        }
        .step-control input[type=range] {
            flex: 1;
            accent-color: var(--cyan);
            cursor: pointer;
        }
        .step-label {
            font-family: var(--mono);
            font-size: 0.75rem;
            color: var(--cyan);
            white-space: nowrap;
            min-width: 60px;
        }
        .play-btn {
            background: none;
            border: 1px solid var(--cyan);
            color: var(--cyan);
            width: 30px; height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 0.75rem;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        .play-btn:hover { background: rgba(0,220,255,0.15); }

        /* ── PANEL ── */
        .panel {
            background: var(--panel);
            border-left: 1px solid var(--border);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 0;
        }
        .panel::-webkit-scrollbar { width: 3px; }
        .panel::-webkit-scrollbar-thumb { background: var(--border); }

        /* Panel sections */
        .section {
            border-bottom: 1px solid var(--border);
            padding: 16px;
        }
        .section-title {
            font-family: var(--mono);
            font-size: 0.68rem;
            color: #556;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* Run button */
        .run-btn {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, rgba(0,220,255,0.2), rgba(0,220,255,0.05));
            border: 1px solid var(--cyan);
            border-radius: 8px;
            color: var(--cyan);
            font-family: var(--mono);
            font-size: 0.9rem;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .run-btn:hover { background: rgba(0,220,255,0.15); box-shadow: 0 0 20px rgba(0,220,255,0.2); }
        .run-btn:disabled { opacity: 0.4; cursor: not-allowed; box-shadow: none; }

        /* Stats grid */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .stat-box {
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(0,220,255,0.1);
            border-radius: 6px;
            padding: 10px;
            text-align: center;
        }
        .stat-val {
            font-family: var(--mono);
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--cyan);
        }
        .stat-lbl {
            font-size: 0.65rem;
            color: #556;
            margin-top: 2px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* V2V links list */
        .link-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 8px;
            border-radius: 5px;
            margin-bottom: 4px;
            font-size: 0.75rem;
            background: rgba(0,0,0,0.2);
            border: 1px solid transparent;
            transition: all 0.2s;
        }
        .link-item:hover { border-color: var(--border); }
        .link-dist {
            font-family: var(--mono);
            font-size: 0.72rem;
        }

        /* Vehicle list */
        .veh-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 5px;
            margin-bottom: 3px;
            font-size: 0.75rem;
            background: rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.2s;
        }
        .veh-item:hover { background: rgba(0,220,255,0.07); }
        .veh-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .veh-id { font-family: var(--mono); color: var(--cyan); min-width: 40px; }
        .veh-coords { color: #556; font-family: var(--mono); font-size: 0.65rem; flex: 1; }

        /* PDR bar */
        .pdr-wrap { margin-top: 8px; }
        .pdr-bar-bg {
            height: 6px;
            background: rgba(0,0,0,0.4);
            border-radius: 3px;
            overflow: hidden;
            margin-top: 6px;
        }
        .pdr-bar-fill {
            height: 100%;
            border-radius: 3px;
            transition: width 1s;
            background: linear-gradient(90deg, var(--cyan), var(--green));
        }
        .pdr-label {
            display: flex;
            justify-content: space-between;
            font-family: var(--mono);
            font-size: 0.7rem;
            color: #556;
        }

        /* Legend */
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.72rem;
            color: #889;
            margin-bottom: 5px;
        }
        .legend-line {
            width: 24px; height: 2px;
            border-radius: 1px;
        }
        .legend-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            border: 2px solid white;
        }

        /* Tooltip */
        .vanet-tip {
            background: rgba(7,13,26,0.95) !important;
            border: 1px solid var(--border) !important;
            color: var(--cyan) !important;
            font-family: var(--mono) !important;
            font-size: 0.72rem !important;
            border-radius: 6px !important;
            padding: 6px 10px !important;
        }

        /* Loading */
        .loading {
            position: absolute;
            inset: 0;
            background: rgba(7,13,26,0.9);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 999;
            gap: 16px;
        }
        .spinner {
            width: 44px; height: 44px;
            border: 2px solid rgba(0,220,255,0.15);
            border-top-color: var(--cyan);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .loading-txt { font-family: var(--mono); color: var(--cyan); font-size: 0.85rem; letter-spacing: 2px; }
        .loading-sub { font-size: 0.72rem; color: #556; }
    </style>
</head>
<body>



<!-- Header -->
<div class="hdr">
    <div class="hdr-title">
        <div class="dot"></div>
        VANET // TARTUS NETWORK SIM
    </div>
    <div class="hdr-right">
        <div class="hdr-stat">VEHICLES <span id="hdr-veh">—</span></div>
        <div class="hdr-stat">V2V LINKS <span id="hdr-links">—</span></div>
        <div class="hdr-stat">STEP <span id="hdr-step">—</span></div>
        <a href="main.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
</div>

<!-- Layout -->
<div class="layout">

    <!-- Map -->
    <div class="map-wrap">
        <div id="map"></div>

        <!-- Map overlays -->
        <div class="map-overlay">
            <div class="map-badge">
                <span class="label">SIM</span> NS-3 + SUMO // TARTUS
            </div>
            <div class="map-badge">
                <span class="label">RANGE</span> <span id="ov-range">300m V2V</span>
            </div>
            <div class="map-badge" id="ov-pdr">
                <span class="label">PDR</span> <span id="ov-pdr-val">—</span>
            </div>
        </div>

        <!-- Step control -->
        <div class="step-control" id="step-control" style="display:none">
            <button class="play-btn" id="play-btn" onclick="togglePlay()">
                <i class="fas fa-play" id="play-icon"></i>
            </button>
            <input type="range" id="step-slider" min="0" value="0" oninput="goToStep(+this.value)">
            <div class="step-label">T=<span id="step-val">0</span>s</div>
            <button class="play-btn" id="range-btn" onclick="toggleRangeCircles()" title="Toggle V2V Range Circles" style="width:auto; padding:0 10px; border-radius:6px; font-size:0.7rem; letter-spacing:1px; font-family:var(--mono)">
                <i class="fas fa-circle-dot"></i> RANGE
            </button>
        </div>

        <!-- Loading -->
        <div class="loading" id="loading" style="display:none">
            <div class="spinner"></div>
            <div class="loading-txt">LOADING NS-3 DATA</div>
            <div class="loading-sub">Reading simulation output...</div>
        </div>
    </div>

    <!-- Panel -->
    <div class="panel">

        <!-- Run -->
        <div class="section">
            <button class="run-btn" id="run-btn" onclick="loadNS3Data()">
                <i class="fas fa-satellite-dish"></i> LOAD NS-3 SIMULATION
            </button>
        </div>

        <!-- Stats -->
        <div class="section" id="sec-stats" style="display:none">
            <div class="section-title">Network Statistics</div>
            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-val" id="st-vehicles">0</div>
                    <div class="stat-lbl">Vehicles</div>
                </div>
                <div class="stat-box">
                    <div class="stat-val" id="st-steps">0</div>
                    <div class="stat-lbl">Time Steps</div>
                </div>
                <div class="stat-box">
                    <div class="stat-val" id="st-sent" style="font-size:0.75rem">0</div>
                    <div class="stat-lbl">Quality Dist.</div>
                </div>
                <div class="stat-box">
                    <div class="stat-val" id="st-links">0</div>
                    <div class="stat-lbl">V2V Links</div>
                </div>
            </div>
            <!-- PDR -->
            <div class="pdr-wrap" style="margin-top:12px">
                <div class="pdr-label">
                    <span>Avg Network Delay</span>
                    <span id="st-pdr" style="color:var(--cyan)">—</span>
                </div>
                <div class="pdr-bar-bg">
                    <div class="pdr-bar-fill" id="pdr-fill" style="width:0%"></div>
                </div>
            </div>
        </div>

        <!-- V2V Links at current step -->
        <div class="section" id="sec-v2v" style="display:none">
            <div class="section-title">V2V Links @ T=<span id="v2v-time">0</span>s</div>
            <div id="v2v-list" style="max-height:160px; overflow-y:auto"></div>
        </div>

        <!-- Vehicles -->
        <div class="section" id="sec-veh" style="display:none">
            <div class="section-title">Vehicles</div>
            <div id="veh-list" style="max-height:220px; overflow-y:auto"></div>
        </div>

        <!-- Legend -->
        <div class="section">
            <div class="section-title">Legend</div>
            <div class="legend-item">
                <div class="legend-dot" style="background:#00ff99"></div>
                Vehicle — Excellent (&lt;100m)
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:#00dcff"></div>
                Vehicle — Good (100–200m)
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:#ff9500"></div>
                Vehicle — Fair (200–300m)
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:#ff3b5c"></div>
                Vehicle — Poor (&gt;300m)
            </div>
            <div style="margin-top:8px">
            <div class="legend-item">
                <div class="legend-line" style="background:#00ff99"></div>
                V2V link ≤ 150m (strong)
            </div>
            <div class="legend-item">
                <div class="legend-line" style="background:#ff9500"></div>
                V2V link 150–250m (medium)
            </div>
            <div class="legend-item">
                <div class="legend-line" style="background:#ff3b5c"></div>
                V2V link 250–300m (weak)
            </div>
            </div>
        </div>

    </div>
</div>

<script>
// ── Map setup ──────────────────────────────────────────────────────
const map = L.map('map', { zoomControl: true }).setView([34.888, 35.886], 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap',
    maxZoom: 18
}).addTo(map);

// ── State ──────────────────────────────────────────────────────────
let simData     = null;
let curStep     = 0;
let playing     = false;
let playTimer   = null;
let markers     = {};   // vehicleId → L.circleMarker
let v2vLines    = [];   // current V2V polylines
let rangeCircles = [];  // V2V range circles
let showRanges  = false;

// ── Range circle toggle ───────────────────────────────────────────
function toggleRangeCircles() {
    showRanges = !showRanges;
    const btn = document.getElementById('range-btn');
    btn.style.background = showRanges ? 'rgba(0,220,255,0.2)' : 'none';
    btn.style.color = showRanges ? 'var(--green)' : 'var(--cyan)';
    btn.style.borderColor = showRanges ? 'var(--green)' : 'var(--cyan)';
    if (simData) renderStep(curStep);
}

// ── Quality color ─────────────────────────────────────────────────
function qualityColor(q) {
    if (q === 'Excellent') return '#00ff99';
    if (q === 'Good')      return '#00dcff';
    if (q === 'Fair')      return '#ff9500';
    return '#ff3b5c';
}

// ── Car marker ────────────────────────────────────────────────────
function carMarker(lat, lon, id, quality) {
    const color = qualityColor(quality);
    return L.circleMarker([lat, lon], {
        radius: 7,
        fillColor: color,
        color: 'white',
        weight: 1.5,
        fillOpacity: 0.9
    }).bindTooltip(`${id} · ${quality || '—'}`, { className: 'vanet-tip', direction: 'top' });
}

// ── V2V line color by distance ─────────────────────────────────────
function v2vColor(dist) {
    if (dist <= 150) return '#00ff99';
    if (dist <= 250) return '#ff9500';
    return '#ff3b5c';
}

// ── Load NS-3 data ─────────────────────────────────────────────────
async function loadNS3Data() {
    const btn = document.getElementById('run-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> LOADING...';
    document.getElementById('loading').style.display = 'flex';

    try {
        const res  = await fetch('vanet_api.php?ns3data=1');
        const data = await res.json();
        document.getElementById('loading').style.display = 'none';

        if (data.error) { alert(data.error); return; }

        simData = data;
        initSim(data);

        btn.innerHTML = '<i class="fas fa-redo"></i> RELOAD DATA';
        btn.disabled  = false;
    } catch(e) {
        document.getElementById('loading').style.display = 'none';
        alert('Error: ' + e.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-satellite-dish"></i> LOAD NS-3 SIMULATION';
    }
}

// ── Init simulation ────────────────────────────────────────────────
function initSim(data) {
    // Header
    document.getElementById('hdr-veh').textContent   = data.total_vehicles;
    document.getElementById('hdr-links').textContent = Object.values(data.v2v_links)[0]?.length || 0;

    // Stats panel
    document.getElementById('st-vehicles').textContent = data.total_vehicles;
    document.getElementById('st-steps').textContent    = data.total_steps;
    document.getElementById('st-sent').textContent     = data.stats.total_v2v_links || '—';

    const totalLinks = Object.values(data.v2v_links).reduce((s,a) => s + a.length, 0);
    document.getElementById('st-links').textContent = totalLinks;

    // Avg delay as PDR substitute
    const avgDelay = parseFloat(data.stats.avg_delay_ms) || 0;
    const delayDisplay = avgDelay > 0 ? avgDelay.toFixed(1) + ' ms' : '—';
    document.getElementById('st-pdr').textContent = delayDisplay;
    // invert: delay 2ms = 100%, delay 35ms = 0%
    const delayPct = Math.max(0, 100 - ((avgDelay / 35) * 100));
    document.getElementById('pdr-fill').style.width = delayPct + '%';
    document.getElementById('ov-pdr-val').textContent = delayDisplay;

    // quality counts
    const exc = parseInt(data.stats.excellent_count) || 0;
    const goo = parseInt(data.stats.good_count)      || 0;
    const fai = parseInt(data.stats.fair_count)       || 0;
    const poo = parseInt(data.stats.poor_count)       || 0;
    const tot = exc + goo + fai + poo || 1;
    document.getElementById('st-sent').textContent =
        `E:${exc} G:${goo} F:${fai} P:${poo}`;

    // Slider
    const slider = document.getElementById('step-slider');
    slider.max   = data.total_steps - 1;
    slider.value = 0;

    // Show UI
    ['sec-stats','sec-v2v','sec-veh'].forEach(id =>
        document.getElementById(id).style.display = 'block');
    document.getElementById('step-control').style.display = 'flex';

    // Fit map to vehicle bounds
    const allPts = [];
    Object.values(data.trajectories).forEach(traj =>
        traj.forEach(pt => allPts.push([pt.lat, pt.lon])));
    if (allPts.length) map.fitBounds(L.latLngBounds(allPts), { padding: [40,40] });

    // Render step 0
    curStep = 0;
    renderStep(0);
    startPlay();
}

// ── Get point for vehicle at step ─────────────────────────────────
function getPt(traj, step) {
    // find closest point with time <= step
    let pt = traj[0];
    for (const p of traj) {
        if (p.time <= step) pt = p;
        else break;
    }
    return pt;
}

// ── Render step ────────────────────────────────────────────────────
function renderStep(step) {
    if (!simData) return;
    const time  = simData.times[step];
    const trajs = simData.trajectories;  // object: {veh0:[...], veh1:[...]}
    const links = simData.v2v_links[time] || [];

    // Update header
    document.getElementById('hdr-step').textContent = `${step}/${simData.total_steps-1}`;
    document.getElementById('step-val').textContent  = time;
    document.getElementById('v2v-time').textContent  = time;
    document.getElementById('hdr-links').textContent = links.length;

    // Move / create vehicle markers
    const activeIds = new Set();
    Object.entries(trajs).forEach(([vehId, traj]) => {
        const pt = getPt(traj, step);
        if (!pt) return;
        activeIds.add(vehId);
        if (markers[vehId]) {
            markers[vehId].setLatLng([pt.lat, pt.lon]);
            // update color by quality
            markers[vehId].setStyle({ fillColor: qualityColor(pt.quality) });
            markers[vehId].setTooltipContent(`${vehId} · ${pt.quality || '—'} · ${pt.speed || 0} m/s`);
        } else {
            markers[vehId] = carMarker(pt.lat, pt.lon, vehId, pt.quality).addTo(map);
        }
    });

    // Remove markers for vehicles not yet spawned / already done
    Object.keys(markers).forEach(id => {
        if (!activeIds.has(id)) { map.removeLayer(markers[id]); delete markers[id]; }
    });

    // Clear old V2V lines
    v2vLines.forEach(l => map.removeLayer(l));
    v2vLines = [];

    // Clear old range circles
    rangeCircles.forEach(c => map.removeLayer(c));
    rangeCircles = [];

    // Draw range circles if enabled
    if (showRanges) {
        Object.entries(trajs).forEach(([vehId, traj]) => {
            const pt = getPt(traj, step);
            if (!pt || !activeIds.has(vehId)) return;
            const col = qualityColor(pt.quality);
            const circle = L.circle([pt.lat, pt.lon], {
                radius: 300,           // 300m V2V range
                color: col,
                fillColor: col,
                fillOpacity: 0.04,
                weight: 1,
                opacity: 0.35,
                dashArray: '6,4'
            }).addTo(map);
            rangeCircles.push(circle);
        });
    }

    // Draw new V2V lines
    links.forEach(link => {
        const ti = trajs[link.i]; const tj = trajs[link.j];
        if (!ti || !tj) return;
        const pi = getPt(ti, step); const pj = getPt(tj, step);
        if (!pi || !pj) return;
        const line = L.polyline([[pi.lat,pi.lon],[pj.lat,pj.lon]], {
            color:     v2vColor(link.dist),
            weight:    2,
            opacity:   0.75,
            dashArray: link.dist > 250 ? '5,5' : null
        }).bindTooltip(`${link.i} ↔ ${link.j}  ${link.dist}m`, {
            className: 'vanet-tip'
        }).addTo(map);
        v2vLines.push(line);
    });

    // V2V list in panel
    const v2vList = document.getElementById('v2v-list');
    v2vList.innerHTML = links.length === 0
        ? '<div style="color:#556; font-size:0.72rem; text-align:center; padding:8px">No V2V links at this step</div>'
        : links.map(l => `
            <div class="link-item">
                <span style="color:var(--cyan); font-family:var(--mono)">
                    ${l.i} ↔ ${l.j}
                </span>
                <span class="link-dist" style="color:${v2vColor(l.dist)}">${l.dist}m</span>
            </div>`).join('');

    // Vehicle list
    const vehList = document.getElementById('veh-list');
    vehList.innerHTML = Object.entries(trajs).map(([vehId, traj]) => {
        const pt = getPt(traj, step);
        if (!pt) return '';
        const active = activeIds.has(vehId);
        const col = qualityColor(pt.quality);
        return `<div class="veh-item" onclick="focusVehicle('${vehId}')" style="${active?'':'opacity:0.35'}">
            <div class="veh-dot" style="background:${col}"></div>
            <div class="veh-id">${vehId}</div>
            <div class="veh-coords">${pt.lat.toFixed(4)}, ${pt.lon.toFixed(4)}</div>
            <div style="font-family:var(--mono);font-size:0.62rem;color:${col};margin-left:auto">${pt.quality||''}</div>
        </div>`;
    }).join('');
}

// ── Focus vehicle on map ──────────────────────────────────────────
function focusVehicle(id) {
    if (markers[id]) map.setView(markers[id].getLatLng(), 17);
}

// ── Playback ──────────────────────────────────────────────────────
function goToStep(step) {
    curStep = step;
    document.getElementById('step-slider').value = step;
    renderStep(step);
}

function togglePlay() {
    playing ? pausePlay() : startPlay();
}

function startPlay() {
    playing = true;
    document.getElementById('play-icon').className = 'fas fa-pause';
    playTimer = setInterval(() => {
        curStep++;
        if (curStep >= simData.total_steps) curStep = 0;
        document.getElementById('step-slider').value = curStep;
        renderStep(curStep);
    }, 500);
}

function pausePlay() {
    playing = false;
    document.getElementById('play-icon').className = 'fas fa-play';
    clearInterval(playTimer);
}
</script>
</body>
</html>
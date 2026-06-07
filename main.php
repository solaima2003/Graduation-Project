<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — Your Smart Ride</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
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

<!-- ═══════════════════ HERO ═══════════════════ -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-lg-7 col-md-10">
                <div class="hero-content">
                    <div class="hero-tag">
                        <i class="fas fa-bolt"></i>
                        <span>Powered by VANET Technology</span>
                    </div>
                    <h1 class="hero-title">
                        <span class="title-line-1">Your Ride,</span>
                        <span class="title-line-2">Your Way,</span>
                        <span class="title-line-3">Right Away!</span>
                    </h1>
                    <p class="hero-subtitle">
                        <i class="fas fa-map-marker-alt pulse-icon"></i>
                        <span class="subtitle-text">Smart routing · Just minutes away</span>
                    </p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <span class="stat-number">2</span>
                            <span class="stat-label">Min Avg</span>
                        </div>
                        <div class="stat-divider">|</div>
                        <div class="stat-item">
                            <span class="stat-number">24/7</span>
                            <span class="stat-label">Available</span>
                        </div>
                        <div class="stat-divider">|</div>
                        <div class="stat-item">
                            <span class="stat-number">100%</span>
                            <span class="stat-label">Safe</span>
                        </div>
                        <div class="stat-divider">|</div>
                        <div class="stat-item">
                            <span class="stat-number">50+</span>
                            <span class="stat-label">Vehicles</span>
                        </div>
                    </div>
                    <div class="hero-cta">
                        <a href="book_trip.php" class="cta-button primary">
                            <i class="fas fa-car"></i>
                            <span>Book Now</span>
                        </a>
                        <a href="learn_more.php" class="cta-button secondary">
                            <i class="fas fa-play"></i>
                            <span>Learn More</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Scroll hint -->
    <div class="scroll-hint">
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- ═══════════════════ WHY VRIDE — 3 CARDS ═══════════════════ -->
<section class="why-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-label">Why vRide?</span>
            <h2 class="section-main-title">Smart Rides, Smarter Technology</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h3 class="why-title">VANET-Powered</h3>
                    <p class="why-text">Our platform uses Vehicle-to-Vehicle network technology with NS-3 + SUMO simulation for real-time traffic-aware routing and optimal driver matching.</p>
                    <div class="why-badge">KD-Tree Matching</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="why-title">Safety First</h3>
                    <p class="why-text">Real-time GPS tracking, driver background checks, rider-driver ratings, and in-app emergency assistance — your safety is our top priority on every trip.</p>
                    <div class="why-badge">GPS Tracked</div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="why-title">Always On Time</h3>
                    <p class="why-text">With an average wait time under 2 minutes and 24/7 availability, vRide ensures you're never left waiting — whether day, night, rain, or shine.</p>
                    <div class="why-badge">~2 min pickup</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ ABOUT ROWS ═══════════════════ -->
<section class="about-section py-5">
    <div class="container">

        <!-- Row 1: Drive & Earn -->
        <div class="row align-items-center g-5 mb-section">
            <div class="col-lg-6 order-lg-2">
                <div class="about-image">
                    <img src="images/job.jfif" alt="Drive and earn" class="img-fluid rounded-img shadow">
                    <div class="img-badge"><i class="fas fa-star"></i> Earn on your schedule</div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="about-content">
                    <span class="content-label"><i class="fas fa-briefcase"></i> For Drivers</span>
                    <h2 class="section-title">Take a Trip &amp; Boost Your Earnings</h2>
                    <p class="section-text">
                        Make money on your own schedule with deliveries or rides — or both. Use your own car or explore rental options through vRide. Full flexibility, fair pay, no fixed hours.
                    </p>
                    <ul class="about-list">
                        <li><i class="fas fa-check"></i> Flexible working hours</li>
                        <li><i class="fas fa-check"></i> Weekly payouts</li>
                        <li><i class="fas fa-check"></i> In-app navigation & support</li>
                    </ul>
                    <a href="job.php" class="cta-button primary mt-3">
                        <i class="fas fa-car"></i><span>Start Driving</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Row 2: What is vRide -->
        <div class="row align-items-center g-5 mb-section">
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="images/what-is-uber.jfif" alt="What is vRide" class="img-fluid rounded-img shadow">
                    <div class="img-badge"><i class="fas fa-bolt"></i> VANET Simulation</div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content">
                    <span class="content-label"><i class="fas fa-info-circle"></i> About Us</span>
                    <h2 class="section-title">What Is vRide?</h2>
                    <p class="section-text">
                        vRide is a smart car booking platform powered by VANET technology. Enter your pickup and destination — our system instantly finds the nearest vehicle using Vehicle-to-Vehicle network data from a real NS-3 + SUMO simulation running in Tartus, Syria.
                    </p>
                    <ul class="about-list">
                        <li><i class="fas fa-check"></i> Real NS-3 & SUMO simulation data</li>
                        <li><i class="fas fa-check"></i> V2V network quality monitoring</li>
                        <li><i class="fas fa-check"></i> Nearest car via KD-Tree algorithm</li>
                    </ul>
                    <a href="learn_more.php" class="cta-button secondary mt-3">
                        <i class="fas fa-play"></i><span>Learn More</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Row 3: Safety -->
        <div class="row align-items-center g-5 mb-section">
            <div class="col-lg-6 order-lg-2">
                <div class="about-image">
                    <img src="images/safety.jpg" alt="Safety" class="img-fluid rounded-img shadow">
                    <div class="img-badge"><i class="fas fa-shield-alt"></i> 100% Verified Drivers</div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="about-content">
                    <span class="content-label"><i class="fas fa-shield-alt"></i> Safety</span>
                    <h2 class="section-title">Safety in Every Ride</h2>
                    <p class="section-text">
                        vRide prioritizes your safety with real-time GPS tracking, in-app emergency assistance, background-checked drivers, and regular vehicle inspections — so every trip feels secure.
                    </p>
                    <ul class="about-list">
                        <li><i class="fas fa-check"></i> Live GPS on every trip</li>
                        <li><i class="fas fa-check"></i> Emergency button in-app</li>
                        <li><i class="fas fa-check"></i> Verified & rated drivers</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Row 4: Pricing -->
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="images/cost.jpg" alt="Pricing" class="img-fluid rounded-img shadow">
                    <div class="img-badge"><i class="fas fa-tag"></i> Upfront Pricing</div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content">
                    <span class="content-label"><i class="fas fa-dollar-sign"></i> Pricing</span>
                    <h2 class="section-title">Transparent, Fair Pricing</h2>
                    <p class="section-text">
                        See your fare estimate before you book — no surprises. Pricing is calculated based on time, distance, and local demand. Choose from multiple ride options to fit your budget.
                    </p>
                    <ul class="about-list">
                        <li><i class="fas fa-check"></i> Upfront fare estimate</li>
                        <li><i class="fas fa-check"></i> Multiple ride categories</li>
                        <li><i class="fas fa-check"></i> Cashless & cash payment</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ═══════════════════ FEATURES STRIP ═══════════════════ -->
<section class="features-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-label">What we offer</span>
            <h2 class="section-main-title">Everything You Need in One Platform</h2>
        </div>
        <div class="row g-4 align-items-stretch">
            <!-- Main card -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-card main-feature h-100">
                    <div class="card-body p-4">
                        <div class="main-feature-icon"><i class="fas fa-route"></i></div>
                        <h3 class="feature-title">Let us do the drive, so you can save your time.</h3>
                        <p class="feature-text">
                            Riders enjoy on-demand availability, upfront pricing, cashless transactions,
                            and ride options to suit every need — all powered by VANET smart routing.
                        </p>
                        <a href="learn_more.php" class="cta-button primary">
                            <i class="fas fa-arrow-right"></i><span>Learn More</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Center image -->
            <div class="col-lg-4 d-none d-lg-flex align-items-center justify-content-center">
                <div class="text-center uber-app-showcase">
                    <img src="images/uberc.png" alt="vRide App" class="img-fluid uber-image">
                </div>
            </div>

            <!-- Small cards -->
            <div class="col-lg-4 col-md-6">
                <div class="feature-cards-container d-flex flex-column gap-3 h-100">
                    <div class="feature-card small-feature flex-fill">
                        <div class="d-flex align-items-center p-3 h-100">
                            <div class="small-icon me-3"><i class="fas fa-calendar-check"></i></div>
                            <div>
                                <h5 class="feature-small-title">Easy Booking</h5>
                                <p class="feature-small-text">Book a ride in seconds with our streamlined interface.</p>
                            </div>
                        </div>
                    </div>
                    <div class="feature-card small-feature featured flex-fill">
                        <div class="d-flex align-items-center p-3 h-100">
                            <div class="small-icon me-3"><i class="fas fa-wallet"></i></div>
                            <div>
                                <h5 class="feature-small-title text-white">Cashless Pay</h5>
                                <p class="feature-small-text text-white">Pay via cards, wallets, or cash in select areas.</p>
                            </div>
                        </div>
                    </div>
                    <div class="feature-card small-feature flex-fill">
                        <div class="d-flex align-items-center p-3 h-100">
                            <div class="small-icon me-3"><i class="fas fa-shield-alt"></i></div>
                            <div>
                                <h5 class="feature-small-title">Safety Features</h5>
                                <p class="feature-small-text">Tracking, driver details, and emergency assistance.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ VANET HIGHLIGHT BANNER ═══════════════════ -->
<section class="vanet-banner py-5">
    <div class="container">
        <div class="vanet-card">
            <div class="row align-items-center g-4">
                <div class="col-lg-2 text-center">
                    <div class="vanet-big-icon">
                        <i class="fas fa-satellite-dish"></i>
                    </div>
                </div>
                <div class="col-lg-7">
                    <h3 class="vanet-title">Backed by Real VANET Research</h3>
                    <p class="vanet-text">
                        This platform is part of a graduation project simulating Vehicle Ad-hoc Networks (VANET) in Tartus, Syria.
                        Using NS-3 + SUMO, it tracks <strong>50+ vehicles</strong>, measures V2V link quality, and assigns the optimal
                        nearest driver in real time using a <strong>KD-Tree algorithm</strong>.
                    </p>
                </div>
                <div class="col-lg-3 text-center">
                    <div class="vanet-stats-row">
                        <div class="vanet-stat">
                            <span class="vanet-num">50+</span>
                            <span class="vanet-lbl">Vehicles</span>
                        </div>
                        <div class="vanet-stat">
                            <span class="vanet-num">5k+</span>
                            <span class="vanet-lbl">V2V Links</span>
                        </div>
                        <div class="vanet-stat">
                            <span class="vanet-num">30ms</span>
                            <span class="vanet-lbl">Avg Delay</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ ALL SERVICES ═══════════════════ -->
<section class="services-hub-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-label">Explore Platform</span>
            <h2 class="section-main-title">Everything vRide Offers</h2>
            <p class="section-sub" style="color:rgba(255,255,255,0.5);font-size:0.95rem;margin-top:0.5rem;">Six powerful services — one smart platform</p>
        </div>

        <div class="services-hub-grid">

            <!-- Book Trip -->
            <a href="book_trip.php" class="srv-card srv-primary">
                <div class="srv-glow"></div>
                <div class="srv-icon-wrap">
                    <i class="fas fa-route"></i>
                </div>
                <div class="srv-body">
                    <h3 class="srv-title">Book a Trip</h3>
                    <p class="srv-desc">Enter pickup &amp; destination — VANET finds your nearest driver in seconds.</p>
                    <span class="srv-tag">KD-Tree Matching</span>
                </div>
                <div class="srv-arrow"><i class="fas fa-arrow-right"></i></div>
            </a>

            <!-- Delivery -->
            <a href="index.php" class="srv-card srv-delivery">
                <div class="srv-glow"></div>
                <div class="srv-icon-wrap">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <div class="srv-body">
                    <h3 class="srv-title">Delivery</h3>
                    <p class="srv-desc">Order food, pastries, electronics &amp; more from local shops — tracked live on the map.</p>
                    <span class="srv-tag">GPS Tracked</span>
                </div>
                <div class="srv-arrow"><i class="fas fa-arrow-right"></i></div>
            </a>

            <!-- VANET Simulation — Admin only -->
            <div class="srv-card srv-vanet" style="cursor:default; opacity:.7;">
                <div class="srv-glow"></div>
                <div class="srv-icon-wrap">
                    <i class="fas fa-satellite-dish"></i>
                </div>
                <div class="srv-body">
                    <h3 class="srv-title">VANET Simulation </h3>
                    <p class="srv-desc">Live NS-3 + SUMO vehicle network visualised in real time on Tartus roads — available through the admin interface.</p>
                    <span class="srv-tag">Live V2V Data</span>
                </div>
            </div>

            <!-- Accident Emergency — Admin only -->
            <div class="srv-card srv-emergency" style="cursor:default; opacity:.7;">
                <div class="srv-glow"></div>
                <div class="srv-icon-wrap">
                    <i class="fas fa-ambulance"></i>
                </div>
                <div class="srv-body">
                    <h3 class="srv-title">Emergency Response </h3>
                    <p class="srv-desc">Emergency dispatch, accident report submission &amp; hospital routing — available through the admin interface.</p>
                    <span class="srv-tag">Instant Dispatch</span>
                </div>
            </div>

            <!-- Drive with Us -->
            <a href="job.php" class="srv-card srv-drive">
                <div class="srv-glow"></div>
                <div class="srv-icon-wrap">
                    <i class="fas fa-car"></i>
                </div>
                <div class="srv-body">
                    <h3 class="srv-title">Drive with Us</h3>
                    <p class="srv-desc">Flexible hours, weekly payouts, and VANET-powered smart navigation built in.</p>
                    <span class="srv-tag">Earn on Schedule</span>
                </div>
                <div class="srv-arrow"><i class="fas fa-arrow-right"></i></div>
            </a>

        </div>
    </div>
</section>

<style>
/* ── Services Hub ── */
.services-hub-section { background: linear-gradient(180deg, #0f172a 0%, #0c1628 100%); }

.services-hub-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.25rem;
}

@media (max-width: 991px) { .services-hub-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 575px)  { .services-hub-grid { grid-template-columns: 1fr; } }

.srv-card {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 1.1rem;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(0,238,255,0.1);
    border-radius: 20px;
    padding: 1.6rem 1.4rem;
    text-decoration: none;
    overflow: hidden;
    transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
}
.srv-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    text-decoration: none;
}
.srv-card:hover .srv-arrow { opacity: 1; transform: translateX(0); }
.srv-card:hover .srv-glow  { opacity: 1; }

/* Glows per card */
.srv-glow {
    position: absolute; inset: 0;
    border-radius: 20px;
    opacity: 0;
    transition: opacity 0.4s;
    pointer-events: none;
}
.srv-primary   { border-color: rgba(0,238,255,0.18); }
.srv-primary:hover { border-color: rgba(0,238,255,0.5); }
.srv-primary   .srv-glow { background: radial-gradient(ellipse at top left, rgba(0,238,255,0.08), transparent 65%); }

.srv-delivery  { border-color: rgba(52,211,153,0.18); }
.srv-delivery:hover { border-color: rgba(52,211,153,0.5); }
.srv-delivery  .srv-glow { background: radial-gradient(ellipse at top left, rgba(52,211,153,0.08), transparent 65%); }

.srv-vanet     { border-color: rgba(0,238,255,0.12); }
.srv-vanet:hover { border-color: rgba(0,238,255,0.25); }
.srv-vanet     .srv-glow { background: radial-gradient(ellipse at top left, rgba(0,238,255,0.06), transparent 65%); }

.srv-emergency { border-color: rgba(11,45,158,0.3); }
.srv-emergency:hover { border-color: rgba(11,45,158,0.5); }
.srv-emergency .srv-glow { background: radial-gradient(ellipse at top left, rgba(11,45,158,0.1), transparent 65%); }

.srv-report    { border-color: rgba(0,238,255,0.18); }
.srv-report:hover { border-color: rgba(0,238,255,0.4); }
.srv-report    .srv-glow { background: radial-gradient(ellipse at top left, rgba(0,238,255,0.07), transparent 65%); }

.srv-drive     { border-color: rgba(249,115,22,0.18); }
.srv-drive:hover { border-color: rgba(249,115,22,0.5); }
.srv-drive     .srv-glow { background: radial-gradient(ellipse at top left, rgba(249,115,22,0.08), transparent 65%); }

/* Icon wrap */
.srv-icon-wrap {
    flex-shrink: 0;
    width: 52px; height: 52px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
    transition: transform 0.3s;
}
.srv-card:hover .srv-icon-wrap { transform: scale(1.1) rotate(-4deg); }

.srv-primary   .srv-icon-wrap { background: rgba(0,238,255,0.12);   color: #00eeff; }
.srv-delivery  .srv-icon-wrap { background: rgba(52,211,153,0.12);  color: #34d399; }
.srv-vanet     .srv-icon-wrap { background: rgba(0,238,255,0.08);   color: #00eeff; }
.srv-emergency .srv-icon-wrap { background: rgba(11,45,158,0.25);   color: #6ab3e4; }
.srv-report    .srv-icon-wrap { background: rgba(0,238,255,0.08);   color: #00eeff; }
.srv-drive     .srv-icon-wrap { background: rgba(249,115,22,0.12);  color: #fb923c; }

/* Body */
.srv-body { flex: 1; }
.srv-title { color: #fff; font-size: 1rem; font-weight: 700; margin: 0 0 0.35rem; }
.srv-desc  { color: rgba(255,255,255,0.5); font-size: 0.82rem; line-height: 1.5; margin: 0 0 0.7rem; }
.srv-tag {
    display: inline-block;
    font-size: 0.7rem; font-weight: 600; letter-spacing: 0.8px;
    padding: 3px 10px; border-radius: 50px;
    text-transform: uppercase;
}
.srv-primary   .srv-tag { background: rgba(0,238,255,0.1);   color: #00eeff;  border: 1px solid rgba(0,238,255,0.25); }
.srv-delivery  .srv-tag { background: rgba(52,211,153,0.1);  color: #34d399;  border: 1px solid rgba(52,211,153,0.25); }
.srv-vanet     .srv-tag { background: rgba(0,238,255,0.07);  color: rgba(0,238,255,.7);  border: 1px solid rgba(0,238,255,0.2); }
.srv-emergency .srv-tag { background: rgba(11,45,158,0.2);   color: #6ab3e4;              border: 1px solid rgba(11,45,158,0.4); }
.srv-report    .srv-tag { background: rgba(0,238,255,0.07);  color: rgba(0,238,255,.7);  border: 1px solid rgba(0,238,255,0.2); }
.srv-drive     .srv-tag { background: rgba(249,115,22,0.1);  color: #fb923c;  border: 1px solid rgba(249,115,22,0.25); }

/* Arrow */
.srv-arrow {
    align-self: center;
    color: rgba(255,255,255,0.25);
    font-size: 0.85rem;
    opacity: 0;
    transform: translateX(-6px);
    transition: opacity 0.3s, transform 0.3s;
    flex-shrink: 0;
}
</style>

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

<!-- ═══════════════════ VAN CHAT WIDGET ═══════════════════ -->
<style>
  #van-chat-widget {
    position: fixed; bottom: 28px; right: 28px; z-index: 9999;
    font-family: 'Poppins', sans-serif;
  }
  #van-chat-toggle {
    width: 56px; height: 56px; border-radius: 50%;
    background: linear-gradient(135deg, #00eeff, #0b2d9e);
    border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 20px rgba(0,238,255,0.4);
    transition: transform 0.3s, box-shadow 0.3s;
    margin-left: auto;
  }
  #van-chat-toggle:hover { transform: scale(1.08); box-shadow: 0 6px 28px rgba(0,238,255,0.6); }
  #van-chat-toggle svg { width: 24px; height: 24px; transition: opacity 0.2s; }
  #van-chat-toggle .icon-chat  { display: block; }
  #van-chat-toggle .icon-close { display: none; }
  #van-chat-toggle.open .icon-chat  { display: none; }
  #van-chat-toggle.open .icon-close { display: block; }
  #van-badge {
    position: absolute; top: -4px; right: -4px;
    width: 18px; height: 18px; background: #ff4757;
    border-radius: 50%; border: 2px solid #0f172a;
    display: none; align-items: center; justify-content: center;
    font-size: 10px; font-weight: 700; color: #fff;
  }
  #van-chat-box {
    width: 330px;
    background: rgba(15,23,42,0.97);
    border: 1px solid rgba(0,238,255,0.18);
    border-radius: 16px; overflow: hidden;
    margin-bottom: 12px;
    box-shadow: 0 12px 48px rgba(0,0,0,0.45);
    display: none; flex-direction: column; max-height: 460px;
  }
  #van-chat-box.visible { display: flex; animation: vanSlideUp 0.28s ease; }
  @keyframes vanSlideUp {
    from { opacity:0; transform: translateY(16px) scale(0.97); }
    to   { opacity:1; transform: translateY(0) scale(1); }
  }
  .van-header {
    padding: 12px 16px;
    background: linear-gradient(90deg, rgba(0,238,255,0.12), rgba(11,45,158,0.25));
    border-bottom: 1px solid rgba(0,238,255,0.12);
    display: flex; align-items: center; gap: 10px;
  }
  .van-avatar {
    width: 34px; height: 34px; border-radius: 50%;
    background: linear-gradient(135deg, #00eeff, #0b2d9e);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
  }
  .van-avatar svg { width: 16px; height: 16px; }
  .van-header-info { flex: 1; }
  .van-header-name  { font-size: 13px; font-weight: 600; color: #00eeff; line-height: 1.2; }
  .van-header-status { font-size: 11px; color: rgba(255,255,255,0.45); display: flex; align-items: center; gap: 4px; }
  .van-dot { width: 6px; height: 6px; border-radius: 50%; background: #2ecc71; display: inline-block; }
  #van-messages {
    flex: 1; padding: 14px 12px; overflow-y: auto;
    display: flex; flex-direction: column; gap: 8px; max-height: 300px;
  }
  #van-messages::-webkit-scrollbar { width: 4px; }
  #van-messages::-webkit-scrollbar-thumb { background: rgba(0,238,255,0.2); border-radius: 4px; }
  .van-msg {
    max-width: 82%; padding: 8px 12px; border-radius: 12px;
    font-size: 12.5px; line-height: 1.55; word-break: break-word;
  }
  .van-msg.bot  { background: rgba(0,238,255,0.08); border: 1px solid rgba(0,238,255,0.15); color: #d9d9d9; align-self: flex-start; border-bottom-left-radius: 4px; }
  .van-msg.user { background: linear-gradient(135deg, rgba(0,238,255,0.22), rgba(11,45,158,0.35)); border: 1px solid rgba(0,238,255,0.2); color: #fff; align-self: flex-end; border-bottom-right-radius: 4px; }
  .van-msg.typing { background: rgba(0,238,255,0.06); border: 1px solid rgba(0,238,255,0.1); color: rgba(255,255,255,0.4); font-style: italic; font-size: 12px; align-self: flex-start; }
  .van-input-row { display: flex; align-items: center; gap: 8px; padding: 10px 12px; border-top: 1px solid rgba(0,238,255,0.1); }
  #van-input {
    flex: 1; background: rgba(255,255,255,0.06); border: 1px solid rgba(0,238,255,0.18);
    border-radius: 20px; padding: 8px 14px; font-size: 12.5px; color: #fff;
    font-family: 'Poppins', sans-serif; outline: none; transition: border-color 0.2s;
  }
  #van-input::placeholder { color: rgba(255,255,255,0.3); }
  #van-input:focus { border-color: rgba(0,238,255,0.45); }
  #van-send {
    width: 36px; height: 36px; border-radius: 50%;
    background: linear-gradient(135deg, #00eeff, #0b2d9e);
    border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  #van-send:hover { transform: scale(1.08); box-shadow: 0 2px 12px rgba(0,238,255,0.35); }
  #van-send svg { width: 15px; height: 15px; }
</style>

<div id="van-chat-widget">
  <div id="van-chat-box" role="dialog" aria-label="VAN Chat">
    <div class="van-header">
      <div class="van-avatar">
        <svg viewBox="0 0 24 24" fill="none" stroke="#00eeff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.22 4.22l2.12 2.12M17.66 17.66l2.12 2.12M2 12h3M19 12h3M4.22 19.78l2.12-2.12M17.66 6.34l2.12-2.12"/>
        </svg>
      </div>
      <div class="van-header-info">
        <div class="van-header-name">VAN Assistant</div>
        <div class="van-header-status"><span class="van-dot"></span>Online · vRide Support</div>
      </div>
    </div>
    <div id="van-messages">
      <div class="van-msg bot">مرحباً! أنا VAN، مساعدك الذكي في vRide. كيف أقدر أساعدك؟ 👋</div>
    </div>
    <div class="van-input-row">
      <input id="van-input" type="text" placeholder="اكتب سؤالك..." autocomplete="off"/>
      <button id="van-send" aria-label="Send">
        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
        </svg>
      </button>
    </div>
  </div>
  <div style="position:relative;width:56px;">
    <button id="van-chat-toggle" aria-label="Open chat">
      <svg class="icon-chat" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
      </svg>
      <svg class="icon-close" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round">
        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
      </svg>
    </button>
    <div id="van-badge">1</div>
  </div>
</div>

<script>
(function(){
  const toggle=document.getElementById('van-chat-toggle'),box=document.getElementById('van-chat-box'),
        input=document.getElementById('van-input'),sendBtn=document.getElementById('van-send'),
        messages=document.getElementById('van-messages'),badge=document.getElementById('van-badge');
  let history=[],isOpen=false;
  setTimeout(()=>{ if(!isOpen) badge.style.display='flex'; },2000);
  toggle.addEventListener('click',()=>{
    isOpen=!isOpen; box.classList.toggle('visible',isOpen);
    toggle.classList.toggle('open',isOpen); badge.style.display='none';
    if(isOpen){input.focus();scrollBottom();}
  });
  input.addEventListener('keydown',e=>{ if(e.key==='Enter'&&!e.shiftKey) sendMessage(); });
  sendBtn.addEventListener('click',sendMessage);
  function scrollBottom(){ setTimeout(()=>{messages.scrollTop=messages.scrollHeight;},50); }
  function addMsg(text,role){
    const el=document.createElement('div'); el.className='van-msg '+role;
    el.textContent=text; messages.appendChild(el); scrollBottom(); return el;
  }
  async function sendMessage(){
    const text=input.value.trim(); if(!text) return;
    input.value=''; addMsg(text,'user'); history.push({role:'user',content:text});
    const typing=addMsg('جاري الكتابة...','typing');
    try{
      const res=await fetch('van_chat.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({messages:history})});
      const data=await res.json(); typing.remove();
      const reply=data.reply||data.error||'حدث خطأ، حاول مرة ثانية.';
      addMsg(reply,'bot'); history.push({role:'assistant',content:reply});
    }catch(err){ typing.remove(); addMsg('تعذّر الاتصال بالخادم.','bot'); }
  }
})();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
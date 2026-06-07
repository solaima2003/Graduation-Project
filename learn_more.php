<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — Learn More</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="learn-more-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
      /* ── Learn More Page extras ── */
      .lm-hero {
        min-height: 52vh;
        background: linear-gradient(rgba(15,23,42,0.78), rgba(44,71,102,0.85)),
                    url("images/pexels-aleksandr-sochnev-2149104692-30463342.jpg") center/cover no-repeat fixed;
        display: flex; align-items: center; padding-top: 80px;
      }
      .lm-hero-label {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(0,238,255,0.12); border: 1px solid rgba(0,238,255,0.3);
        color: #00eeff; font-size: 0.78rem; font-weight: 600;
        letter-spacing: 2px; text-transform: uppercase;
        padding: 5px 16px; border-radius: 50px; margin-bottom: 1rem;
      }
      .lm-hero .hero-title { align-items: center; }

      /* ── Info Tabs ── */
      .lm-tabs { border-bottom: 1px solid rgba(0,238,255,0.15); margin-bottom: 2.5rem; gap: 0.5rem; display: flex; flex-wrap: wrap; }
      .lm-tab-btn {
        background: transparent; border: 1px solid rgba(0,238,255,0.15);
        color: rgba(255,255,255,0.55); padding: 8px 22px; border-radius: 50px;
        font-size: 0.85rem; font-weight: 500; cursor: pointer;
        transition: all 0.25s; font-family: 'Poppins', sans-serif;
        margin-bottom: -1px;
      }
      .lm-tab-btn:hover { color: #fff; border-color: rgba(0,238,255,0.35); }
      .lm-tab-btn.active {
        background: linear-gradient(135deg, rgba(0,238,255,0.2), rgba(11,45,158,0.25));
        border-color: #00eeff; color: #00eeff;
      }
      .lm-tab-pane { display: none; }
      .lm-tab-pane.active { display: block; animation: fadeInUp 0.4s ease; }

      /* ── Steps ── */
      .step-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; }
      .step-card { position: relative; }

      /* ── Ride Options ── */
      .rides-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 1.2rem; }

      /* ── VANET Tech Cards ── */
      .tech-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-top: 1.5rem; }
      .tech-card {
        background: rgba(0,238,255,0.05); border: 1px solid rgba(0,238,255,0.18);
        border-radius: 16px; padding: 1.8rem 1.5rem;
        transition: all 0.3s;
      }
      .tech-card:hover { background: rgba(0,238,255,0.1); border-color: rgba(0,238,255,0.35); transform: translateY(-4px); }
      .tech-card-icon {
        width: 52px; height: 52px;
        background: linear-gradient(135deg, rgba(0,238,255,0.2), rgba(11,45,158,0.3));
        border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem; color: #00eeff; margin-bottom: 1rem;
      }
      .tech-card-title { color: #fff; font-weight: 700; font-size: 1rem; margin-bottom: 0.5rem; }
      .tech-card-text  { color: #d9d9d9; font-size: 0.88rem; line-height: 1.6; margin: 0; }

      /* ── Stats Bar ── */
      .stats-bar {
        background: linear-gradient(135deg, rgba(0,238,255,0.08), rgba(11,45,158,0.15));
        border: 1px solid rgba(0,238,255,0.2); border-radius: 18px;
        padding: 2rem; display: flex; justify-content: space-around;
        flex-wrap: wrap; gap: 1.5rem; margin-bottom: 2.5rem;
      }
      .stat-block { text-align: center; }
      .stat-block .num { font-size: 2.2rem; font-weight: 800; color: #00eeff; line-height: 1; display: block; }
      .stat-block .lbl { font-size: 0.75rem; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1.5px; }

      /* ── Driver Section ── */
      .driver-perks { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1.5rem; }
      .perk-item {
        background: rgba(255,255,255,0.04); border: 1px solid rgba(0,238,255,0.12);
        border-radius: 12px; padding: 1.2rem;
        display: flex; align-items: flex-start; gap: 14px;
        transition: all 0.3s;
      }
      .perk-item:hover { background: rgba(0,238,255,0.07); border-color: rgba(0,238,255,0.25); }
      .perk-icon { font-size: 1.4rem; color: #00eeff; flex-shrink: 0; margin-top: 2px; }
      .perk-title { color: #fff; font-weight: 600; font-size: 0.9rem; margin-bottom: 3px; }
      .perk-desc  { color: #d9d9d9; font-size: 0.82rem; margin: 0; }
    </style>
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
                <li class="nav-item"><a class="nav-link" href="main.php"><i class="fas fa-home nav-icon"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="learn_more.html"><i class="fas fa-info-circle nav-icon"></i>Learn More</a></li>
                <li class="nav-item"><a class="nav-link" href="book_trip.php"><i class="fas fa-route nav-icon"></i>Book Trip</a></li>
                <li class="nav-item"><a class="nav-link" href="job.php"><i class="fas fa-car nav-icon"></i>Drive</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle account-btn" href="#" role="button" data-bs-toggle="dropdown">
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
<section class="lm-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="hero-content">
                    <div class="lm-hero-label"><i class="fas fa-info-circle"></i> Platform Guide</div>
                    <h1 class="hero-title">
                        <span class="title-line-1">Discover</span>
                        <span class="title-line-2">vRide Services</span>
                    </h1>
                    <p class="hero-subtitle">
                        <i class="fas fa-route pulse-icon"></i>
                        <span class="subtitle-text">Smart rides · VANET-powered · Always available</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ MAIN CONTENT ═══════════════════ -->

<!-- Sticky side nav -->
<div class="lm-sidenav" id="lmSidenav">
    <a href="#sec-stats"    class="lm-dot active" data-label="Overview"><span></span></a>
    <a href="#sec-about"    class="lm-dot" data-label="About"><span></span></a>
    <a href="#sec-how"      class="lm-dot" data-label="How It Works"><span></span></a>
    <a href="#sec-rides"    class="lm-dot" data-label="Ride Options"><span></span></a>
    <a href="#sec-delivery" class="lm-dot" data-label="Delivery"><span></span></a>
    <a href="#sec-safety"   class="lm-dot" data-label="Safety"><span></span></a>
    <a href="#sec-vanet"    class="lm-dot" data-label="VANET Tech"><span></span></a>
    <a href="#sec-drivers"  class="lm-dot" data-label="For Drivers"><span></span></a>
    <a href="#sec-system"   class="lm-dot" data-label="The System"><span></span></a>
</div>

<section class="main-content">

    <!-- ── STATS ── -->
    <div class="lm-section" id="sec-stats">
        <div class="container">
            <div class="lm-stats-row">
                <div class="lm-stat-item reveal">
                    <span class="lm-stat-num">50<span class="lm-stat-plus">+</span></span>
                    <span class="lm-stat-lbl">Active Vehicles</span>
                    <div class="lm-stat-bar"><div style="width:85%"></div></div>
                </div>
                <div class="lm-stat-item reveal" style="--d:.1s">
                    <span class="lm-stat-num">5,071</span>
                    <span class="lm-stat-lbl">V2V Links</span>
                    <div class="lm-stat-bar"><div style="width:100%"></div></div>
                </div>
                <div class="lm-stat-item reveal" style="--d:.2s">
                    <span class="lm-stat-num">30<span class="lm-stat-plus">ms</span></span>
                    <span class="lm-stat-lbl">Avg Delay</span>
                    <div class="lm-stat-bar"><div style="width:40%"></div></div>
                </div>
                <div class="lm-stat-item reveal" style="--d:.3s">
                    <span class="lm-stat-num">24/7</span>
                    <span class="lm-stat-lbl">Available</span>
                    <div class="lm-stat-bar"><div style="width:100%"></div></div>
                </div>
                <div class="lm-stat-item reveal" style="--d:.4s">
                    <span class="lm-stat-num">~2<span class="lm-stat-plus">min</span></span>
                    <span class="lm-stat-lbl">Avg Pickup</span>
                    <div class="lm-stat-bar"><div style="width:20%"></div></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── ABOUT ── -->
    <div class="lm-section lm-split" id="sec-about">
        <div class="container">
            <div class="lm-split-inner">
                <div class="lm-split-label reveal">About vRide</div>
                <div class="lm-split-left reveal">
                    <h2 class="lm-heading">What is<br><span class="lm-cyan">vRide?</span></h2>
                </div>
                <div class="lm-split-right reveal" style="--d:.1s">
                    <p class="lm-body-text">vRide is a smart, VANET-powered ride booking platform connecting passengers with the nearest available driver in real time. Built as a graduation project simulating real vehicular networks in <strong style="color:#00eeff;">Tartus, Syria</strong>.</p>
                    <div class="lm-pill-list">
                        <span class="lm-pill"><i class="fas fa-map-marker-alt"></i> Enter pickup &amp; destination</span>
                        <span class="lm-pill"><i class="fas fa-network-wired"></i> KD-Tree driver matching</span>
                        <span class="lm-pill"><i class="fas fa-clock"></i> Under 2 min pickup</span>
                        <span class="lm-pill"><i class="fas fa-shield-alt"></i> GPS-tracked rides</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── HOW IT WORKS ── -->
    <div class="lm-section" id="sec-how">
        <div class="container">
            <div class="lm-section-label reveal">How It Works</div>
            <h2 class="lm-heading text-center reveal" style="--d:.05s">Book a ride in <span class="lm-cyan">4 steps</span></h2>
            <div class="lm-steps reveal" style="--d:.1s">
                <div class="lm-step">
                    <div class="lm-step-line"></div>
                    <div class="lm-step-num">01</div>
                    <div class="lm-step-icon"><i class="fas fa-user-plus"></i></div>
                    <h5>Sign Up</h5>
                    <p>Create your account with name, email, and password in seconds.</p>
                </div>
                <div class="lm-step">
                    <div class="lm-step-line"></div>
                    <div class="lm-step-num">02</div>
                    <div class="lm-step-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h5>Set Location</h5>
                    <p>Enter pickup &amp; destination — the map pins your route instantly.</p>
                </div>
                <div class="lm-step">
                    <div class="lm-step-line"></div>
                    <div class="lm-step-num">03</div>
                    <div class="lm-step-icon"><i class="fas fa-car"></i></div>
                    <h5>Match Driver</h5>
                    <p>VANET algorithm finds the nearest driver via real V2V network data.</p>
                </div>
                <div class="lm-step">
                    <div class="lm-step-line last"></div>
                    <div class="lm-step-num">04</div>
                    <div class="lm-step-icon"><i class="fas fa-flag-checkered"></i></div>
                    <h5>Ride &amp; Arrive</h5>
                    <p>Track your ride live on the map and arrive safely at your destination.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ── RIDE OPTIONS ── -->
    <div class="lm-section lm-dark-section" id="sec-rides">
        <div class="container">
            <div class="lm-section-label reveal">Ride Options</div>
            <h2 class="lm-heading text-center reveal" style="--d:.05s">Choose your <span class="lm-cyan">ride</span></h2>
            <div class="lm-rides reveal" style="--d:.1s">
                <div class="lm-ride-card">
                    <div class="lm-ride-icon"><i class="fas fa-car"></i></div>
                    <div class="lm-ride-tag">Budget</div>
                    <h4>vRide Go</h4>
                    <p>Affordable everyday rides for 1–3 passengers.</p>
                </div>
                <div class="lm-ride-card lm-ride-featured">
                    <div class="lm-ride-icon"><i class="fas fa-car-side"></i></div>
                    <div class="lm-ride-tag">Popular</div>
                    <h4>vRide Comfort</h4>
                    <p>Newer cars with extra legroom and quiet trips.</p>
                </div>
                <div class="lm-ride-card">
                    <div class="lm-ride-icon"><i class="fas fa-users"></i></div>
                    <div class="lm-ride-tag">Group</div>
                    <h4>vRide XL</h4>
                    <p>Larger vehicles for groups up to 6 people.</p>
                </div>
                <div class="lm-ride-card">
                    <div class="lm-ride-icon"><i class="fas fa-crown"></i></div>
                    <div class="lm-ride-tag">Premium</div>
                    <h4>vRide Black</h4>
                    <p>Top-rated drivers, premium cars, professional service.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ── DELIVERY ── -->
    <div class="lm-section lm-split" id="sec-delivery">
        <div class="container">
            <div class="lm-split-inner">
                <div class="lm-split-label reveal">Delivery Service</div>
                <div class="lm-split-left reveal">
                    <h2 class="lm-heading">Order anything,<br><span class="lm-cyan">tracked live.</span></h2>
                    <a href="index.php" class="lm-cta-btn reveal" style="--d:.2s"><i class="fas fa-motorcycle"></i> Open Delivery</a>
                </div>
                <div class="lm-split-right reveal" style="--d:.1s">
                    <p class="lm-body-text">Order from restaurants, bakeries, nut roasters, electronics shops and more — your GPS auto-selects nearby stores and assigns the closest driver.</p>
                    <div class="lm-cat-grid">
                        <div class="lm-cat"><i class="fas fa-hamburger"></i><span>Restaurants</span></div>
                        <div class="lm-cat"><i class="fas fa-bread-slice"></i><span>Pastries</span></div>
                        <div class="lm-cat"><i class="fas fa-seedling"></i><span>Nuts &amp; Seeds</span></div>
                        <div class="lm-cat"><i class="fas fa-plug"></i><span>Electronics</span></div>
                        <div class="lm-cat"><i class="fas fa-candy-cane"></i><span>Sweets</span></div>
                        <div class="lm-cat"><i class="fas fa-leaf"></i><span>Healthy</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── SAFETY ── -->
    <div class="lm-section lm-dark-section" id="sec-safety">
        <div class="container">
            <div class="lm-section-label reveal">Safety &amp; Pricing</div>
            <h2 class="lm-heading text-center reveal" style="--d:.05s">Built for <span class="lm-cyan">your trust</span></h2>
            <div class="lm-two-col reveal" style="--d:.1s">
                <div class="lm-info-block">
                    <div class="lm-info-header"><i class="fas fa-shield-alt"></i> Safety Features</div>
                    <ul class="lm-check-list">
                        <li>Driver background checks &amp; rating system</li>
                        <li>Real-time GPS tracking on every trip</li>
                        <li>In-app emergency assistance button</li>
                        <li>RideCheck alerts for unexpected stops</li>
                        <li>Share your trip with trusted contacts</li>
                        <li>Regular vehicle inspections</li>
                    </ul>
                </div>
                <div class="lm-info-block">
                    <div class="lm-info-header"><i class="fas fa-tag"></i> Transparent Pricing</div>
                    <ul class="lm-check-list">
                        <li>See your fare before you confirm</li>
                        <li>Time &amp; distance based calculation</li>
                        <li>Dynamic pricing shown upfront</li>
                        <li>Multiple payment methods accepted</li>
                        <li>No hidden fees, ever</li>
                        <li>Cashless &amp; cash options</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ── VANET TECH ── -->
    <div class="lm-section" id="sec-vanet">
        <div class="container">
            <div class="lm-section-label reveal">The Technology</div>
            <h2 class="lm-heading text-center reveal" style="--d:.05s">Powered by real <span class="lm-cyan">VANET research</span></h2>
            <p class="lm-subtext text-center reveal" style="--d:.1s">NS-3 + SUMO simulation running on actual Tartus, Syria road data</p>
            <div class="lm-tech-grid reveal" style="--d:.15s">
                <div class="lm-tech-card">
                    <i class="fas fa-broadcast-tower"></i>
                    <h5>NS-3 Simulation</h5>
                    <p>Models real V2V communication, packet delay, and link quality between vehicles in a realistic urban environment.</p>
                </div>
                <div class="lm-tech-card">
                    <i class="fas fa-road"></i>
                    <h5>SUMO Traffic</h5>
                    <p>Generates realistic vehicle movement and road topology, feeding live positions into the matching engine.</p>
                </div>
                <div class="lm-tech-card">
                    <i class="fas fa-project-diagram"></i>
                    <h5>KD-Tree Matching</h5>
                    <p>Spatial algorithm that instantly finds the nearest available vehicle from real-time GPS coordinates.</p>
                </div>
                <div class="lm-tech-card">
                    <i class="fas fa-wave-square"></i>
                    <h5>V2V Link Quality</h5>
                    <p>Each booking logs network quality and delay in milliseconds — visible to admins for research insights.</p>
                </div>
            </div>
            <!-- Admin-only note -->
            <div class="lm-admin-notice reveal" style="--d:.2s">
                <i class="fas fa-lock"></i>
                <div>
                    <strong>Live Simulation &amp; Emergency Dashboard</strong>
                    <span>The real-time VANET map, vehicle animation, emergency dispatch, and accident report system are available through the admin interface.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ── FOR DRIVERS ── -->
    <div class="lm-section lm-dark-section" id="sec-drivers">
        <div class="container">
            <div class="lm-split-inner">
                <div class="lm-split-label reveal">For Drivers</div>
                <div class="lm-split-left reveal">
                    <h2 class="lm-heading">Drive on your<br><span class="lm-cyan">own terms.</span></h2>
                    <a href="job.php" class="lm-cta-btn reveal" style="--d:.2s"><i class="fas fa-car"></i> Apply to Drive</a>
                </div>
                <div class="lm-split-right reveal" style="--d:.1s">
                    <div class="lm-perks-grid">
                        <div class="lm-perk"><i class="fas fa-calendar-alt"></i><div><strong>Your Schedule</strong><p>Drive whenever — mornings, evenings, weekends. Zero fixed hours.</p></div></div>
                        <div class="lm-perk"><i class="fas fa-money-bill-wave"></i><div><strong>Weekly Payouts</strong><p>Earnings deposited directly to your account every week.</p></div></div>
                        <div class="lm-perk"><i class="fas fa-map-marked-alt"></i><div><strong>Smart Navigation</strong><p>In-app GPS with VANET-aware optimal routing built in.</p></div></div>
                        <div class="lm-perk"><i class="fas fa-headset"></i><div><strong>24/7 Support</strong><p>Our team is always available via chat or phone.</p></div></div>
                        <div class="lm-perk"><i class="fas fa-car"></i><div><strong>Your Own Car</strong><p>Use your existing vehicle — no rental required.</p></div></div>
                        <div class="lm-perk"><i class="fas fa-star"></i><div><strong>Bonus Rewards</strong><p>Hit milestones and earn extra bonuses on top of your fare.</p></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── THE SYSTEM ── -->
    <div class="lm-section" id="sec-system">
        <div class="container">
            <div class="lm-section-label reveal">Platform Overview</div>
            <h2 class="lm-heading text-center reveal" style="--d:.05s">One platform, <span class="lm-cyan">many services</span></h2>
            <p class="lm-subtext text-center reveal" style="--d:.1s">Every piece of vRide, explained</p>
            <div class="lm-platform-list reveal" style="--d:.15s">
                <div class="lm-platform-item">
                    <div class="lm-pi-num">01</div>
                    <div class="lm-pi-icon"><i class="fas fa-route"></i></div>
                    <div class="lm-pi-body">
                        <h5>Book a Trip</h5>
                        <p>Set your pickup and destination — our VANET-powered engine assigns the optimal nearest driver in real time.</p>
                    </div>
                    <a href="book_trip.php" class="lm-pi-link">Book now <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="lm-platform-item">
                    <div class="lm-pi-num">02</div>
                    <div class="lm-pi-icon"><i class="fas fa-motorcycle"></i></div>
                    <div class="lm-pi-body">
                        <h5>Delivery</h5>
                        <p>Browse local shops by category, build a cart, and watch your order move on the live map from store to door.</p>
                    </div>
                    <a href="index.php" class="lm-pi-link">Order now <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="lm-platform-item">
                    <div class="lm-pi-num">03</div>
                    <div class="lm-pi-icon"><i class="fas fa-car"></i></div>
                    <div class="lm-pi-body">
                        <h5>Drive with Us</h5>
                        <p>Join the driver network — flexible hours, weekly payouts, and in-app smart navigation on every trip.</p>
                    </div>
                    <a href="job.php" class="lm-pi-link">Apply <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="lm-platform-item">
                    <div class="lm-pi-num">04</div>
                    <div class="lm-pi-icon"><i class="fas fa-satellite-dish"></i></div>
                    <div class="lm-pi-body">
                        <h5>VANET Simulation </h5>
                        <p>Live NS-3 + SUMO vehicle animation on Tartus roads with V2V link overlays and network stats dashboard.</p>
                    </div>
                </div>
                <div class="lm-platform-item">
                    <div class="lm-pi-num">05</div>
                    <div class="lm-pi-icon"><i class="fas fa-ambulance"></i></div>
                    <div class="lm-pi-body">
                        <h5>Emergency Response </h5>
                        <p>One-tap emergency dispatch with nearest driver &amp; hospital routing, plus structured accident report submission.</p>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="lm-cta-block reveal" style="--d:.2s">
                <h3>Ready to ride smarter?</h3>
                <p>Experience VANET-powered rides — fast, safe, always on time.</p>
                <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;margin-top:1.5rem;">
                    <a href="book_trip.php" class="lm-cta-btn"><i class="fas fa-car"></i> Book Your Ride</a>
                    <a href="main.php" class="lm-cta-btn lm-cta-outline"><i class="fas fa-home"></i> Back to Home</a>
                </div>
            </div>
        </div>
    </div>

</section>

<style>
/* ════════════════ LEARN MORE — NEW DESIGN ════════════════ */

/* Side nav dots */
.lm-sidenav {
    position: fixed; right: 24px; top: 50%; transform: translateY(-50%);
    display: flex; flex-direction: column; gap: 10px; z-index: 500;
}
.lm-dot {
    position: relative; width: 10px; height: 10px;
    display: flex; align-items: center; justify-content: center;
    text-decoration: none;
}
.lm-dot span {
    width: 8px; height: 8px; border-radius: 50%;
    background: rgba(0,238,255,0.25); border: 1px solid rgba(0,238,255,0.4);
    display: block; transition: all 0.3s;
}
.lm-dot::before {
    content: attr(data-label);
    position: absolute; right: 20px;
    background: rgba(15,23,42,0.95); border: 1px solid rgba(0,238,255,0.2);
    color: #00eeff; font-size: 0.7rem; font-weight: 600;
    padding: 3px 10px; border-radius: 20px; white-space: nowrap;
    opacity: 0; transform: translateX(4px); transition: all 0.2s; pointer-events: none;
}
.lm-dot:hover::before { opacity: 1; transform: translateX(0); }
.lm-dot:hover span, .lm-dot.active span {
    width: 10px; height: 10px;
    background: #00eeff; box-shadow: 0 0 8px rgba(0,238,255,0.6);
}
@media (max-width: 991px) { .lm-sidenav { display: none; } }

/* Reveal animation */
.reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.6s ease, transform 0.6s ease; transition-delay: var(--d, 0s); }
.reveal.visible { opacity: 1; transform: translateY(0); }

/* Sections */
.lm-section { padding: 80px 0; }
.lm-dark-section { background: rgba(0,0,0,0.2); }

.lm-section-label {
    text-align: center; font-size: 0.72rem; font-weight: 700; letter-spacing: 3px;
    text-transform: uppercase; color: rgba(0,238,255,0.6);
    margin-bottom: 0.8rem;
}
.lm-heading {
    font-family: 'Orbitron', sans-serif; font-size: clamp(1.6rem, 3vw, 2.4rem);
    font-weight: 800; color: #fff; line-height: 1.2; margin-bottom: 1.5rem;
}
.lm-cyan { color: #00eeff; }
.lm-subtext { color: rgba(255,255,255,0.45); font-size: 0.95rem; margin-bottom: 2.5rem; }
.lm-body-text { color: rgba(255,255,255,0.7); font-size: 0.95rem; line-height: 1.8; margin-bottom: 1.5rem; }

/* ── Stats row ── */
.lm-stats-row {
    display: grid; grid-template-columns: repeat(5,1fr); gap: 1px;
    background: rgba(0,238,255,0.08); border: 1px solid rgba(0,238,255,0.12); border-radius: 20px; overflow: hidden;
}
@media (max-width:767px){ .lm-stats-row { grid-template-columns: repeat(2,1fr); } }
.lm-stat-item {
    padding: 2rem 1.5rem; text-align: center;
    background: rgba(15,23,42,0.6);
    display: flex; flex-direction: column; gap: 8px;
    transition: background 0.3s;
}
.lm-stat-item:hover { background: rgba(0,238,255,0.05); }
.lm-stat-num { font-family:'Orbitron',sans-serif; font-size: 2rem; font-weight: 800; color: #00eeff; line-height:1; }
.lm-stat-plus { font-size:1.1rem; opacity:.7; }
.lm-stat-lbl  { font-size:.7rem; text-transform:uppercase; letter-spacing:1.5px; color:rgba(255,255,255,.4); }
.lm-stat-bar  { height:2px; background:rgba(0,238,255,0.1); border-radius:2px; overflow:hidden; }
.lm-stat-bar div { height:100%; background:linear-gradient(90deg,#00eeff,#0b2d9e); border-radius:2px; width:0; transition:width 1.2s ease; }
.reveal.visible .lm-stat-bar div { width: var(--w, 100%); }

/* ── Split layout ── */
.lm-split { }
.lm-split-inner { display:grid; grid-template-columns:1fr 1fr; gap:4rem; align-items:center; position:relative; }
.lm-split-label { grid-column:1/-1; font-size:.72rem; font-weight:700; letter-spacing:3px; text-transform:uppercase; color:rgba(0,238,255,.6); }
@media(max-width:767px){ .lm-split-inner { grid-template-columns:1fr; gap:2rem; } }

/* ── Pills ── */
.lm-pill-list { display:flex; flex-wrap:wrap; gap:.5rem; }
.lm-pill {
    display:inline-flex; align-items:center; gap:6px;
    background:rgba(0,238,255,0.06); border:1px solid rgba(0,238,255,0.18);
    color:rgba(255,255,255,.75); font-size:.78rem; padding:6px 14px; border-radius:50px;
    transition:all .2s;
}
.lm-pill:hover { background:rgba(0,238,255,0.12); color:#00eeff; }
.lm-pill i { color:#00eeff; font-size:.72rem; }

/* ── Steps ── */
.lm-steps { display:grid; grid-template-columns:repeat(4,1fr); gap:0; margin-top:3rem; }
@media(max-width:767px){ .lm-steps { grid-template-columns:1fr; } }
.lm-step { position:relative; padding:0 1.5rem 2rem; }
.lm-step-line {
    position:absolute; top:28px; left:calc(50% + 24px); right:0;
    height:1px; background:rgba(0,238,255,0.2);
}
.lm-step-line.last { display:none; }
@media(max-width:767px){ .lm-step-line { display:none; } }
.lm-step-num { font-family:'Orbitron',sans-serif; font-size:.65rem; font-weight:800; color:rgba(0,238,255,.4); letter-spacing:2px; margin-bottom:.75rem; }
.lm-step-icon {
    width:52px; height:52px; border-radius:14px; margin-bottom:1rem;
    background:linear-gradient(135deg,rgba(0,238,255,.15),rgba(11,45,158,.2));
    border:1px solid rgba(0,238,255,.25);
    display:flex; align-items:center; justify-content:center;
    font-size:1.2rem; color:#00eeff;
    transition: transform .3s, box-shadow .3s;
}
.lm-step:hover .lm-step-icon { transform:translateY(-4px); box-shadow:0 8px 24px rgba(0,238,255,.2); }
.lm-step h5 { color:#fff; font-weight:700; font-size:.95rem; margin-bottom:.4rem; }
.lm-step p  { color:rgba(255,255,255,.5); font-size:.82rem; line-height:1.6; }

/* ── Ride cards ── */
.lm-rides { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-top:2.5rem; }
@media(max-width:991px){ .lm-rides { grid-template-columns:repeat(2,1fr); } }
@media(max-width:575px) { .lm-rides { grid-template-columns:1fr; } }
.lm-ride-card {
    background:rgba(255,255,255,.03); border:1px solid rgba(0,238,255,.1);
    border-radius:18px; padding:1.8rem 1.4rem; text-align:center;
    transition:all .3s; position:relative; overflow:hidden;
}
.lm-ride-card::before {
    content:''; position:absolute; inset:0; border-radius:18px;
    background:radial-gradient(ellipse at top, rgba(0,238,255,.06), transparent 60%);
    opacity:0; transition:opacity .3s;
}
.lm-ride-card:hover { transform:translateY(-6px); border-color:rgba(0,238,255,.3); }
.lm-ride-card:hover::before { opacity:1; }
.lm-ride-featured { border-color:rgba(0,238,255,.3); background:rgba(0,238,255,.04); }
.lm-ride-featured::before { opacity:1; }
.lm-ride-icon { font-size:1.6rem; color:#00eeff; margin-bottom:1rem; }
.lm-ride-tag {
    font-size:.65rem; font-weight:700; letter-spacing:1.5px; text-transform:uppercase;
    color:#00eeff; background:rgba(0,238,255,.1); border:1px solid rgba(0,238,255,.2);
    display:inline-block; padding:2px 10px; border-radius:50px; margin-bottom:.75rem;
}
.lm-ride-card h4 { color:#fff; font-size:1rem; font-weight:700; margin-bottom:.5rem; }
.lm-ride-card p  { color:rgba(255,255,255,.5); font-size:.82rem; margin:0; }

/* ── Delivery categories ── */
.lm-cat-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:.6rem; margin-top:1rem; }
@media(max-width:575px){ .lm-cat-grid { grid-template-columns:repeat(2,1fr); } }
.lm-cat {
    background:rgba(0,238,255,.05); border:1px solid rgba(0,238,255,.12);
    border-radius:12px; padding:.7rem; text-align:center;
    display:flex; flex-direction:column; align-items:center; gap:6px;
    transition:all .2s;
}
.lm-cat:hover { background:rgba(0,238,255,.1); border-color:rgba(0,238,255,.3); }
.lm-cat i { color:#00eeff; font-size:1rem; }
.lm-cat span { color:rgba(255,255,255,.6); font-size:.72rem; font-weight:600; }

/* ── Two-col info ── */
.lm-two-col { display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; }
@media(max-width:767px){ .lm-two-col { grid-template-columns:1fr; } }
.lm-info-block {
    background:rgba(255,255,255,.03); border:1px solid rgba(0,238,255,.1);
    border-radius:18px; padding:1.8rem; transition:border-color .3s;
}
.lm-info-block:hover { border-color:rgba(0,238,255,.25); }
.lm-info-header {
    font-weight:700; color:#00eeff; font-size:.9rem; margin-bottom:1.2rem;
    display:flex; align-items:center; gap:8px;
}
.lm-info-header i { font-size:1rem; }
.lm-check-list { list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:.65rem; }
.lm-check-list li { color:rgba(255,255,255,.65); font-size:.85rem; padding-left:1.4rem; position:relative; }
.lm-check-list li::before { content:'\f00c'; font-family:'Font Awesome 6 Free'; font-weight:900; position:absolute; left:0; color:#00eeff; font-size:.7rem; top:2px; }

/* ── Tech grid ── */
.lm-tech-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-bottom:1.5rem; }
@media(max-width:991px){ .lm-tech-grid { grid-template-columns:repeat(2,1fr); } }
@media(max-width:575px) { .lm-tech-grid { grid-template-columns:1fr; } }
.lm-tech-card {
    background:rgba(0,238,255,.04); border:1px solid rgba(0,238,255,.12);
    border-radius:16px; padding:1.6rem 1.2rem; transition:all .3s;
}
.lm-tech-card:hover { background:rgba(0,238,255,.08); transform:translateY(-4px); border-color:rgba(0,238,255,.3); }
.lm-tech-card i { font-size:1.5rem; color:#00eeff; margin-bottom:.8rem; display:block; }
.lm-tech-card h5 { color:#fff; font-size:.9rem; font-weight:700; margin-bottom:.5rem; }
.lm-tech-card p  { color:rgba(255,255,255,.5); font-size:.8rem; line-height:1.6; margin:0; }

/* ── Admin notice ── */
.lm-admin-notice {
    display:flex; align-items:flex-start; gap:1rem;
    background:rgba(11,45,158,.15); border:1px solid rgba(0,238,255,.15);
    border-radius:14px; padding:1.2rem 1.5rem; margin-top:1.5rem;
}
.lm-admin-notice > i { color:rgba(0,238,255,.5); font-size:1.1rem; flex-shrink:0; margin-top:2px; }
.lm-admin-notice strong { color:#fff; font-size:.9rem; display:block; margin-bottom:4px; }
.lm-admin-notice span   { color:rgba(255,255,255,.45); font-size:.82rem; line-height:1.6; }

/* ── Driver perks ── */
.lm-perks-grid { display:grid; grid-template-columns:1fr 1fr; gap:.8rem; }
@media(max-width:575px){ .lm-perks-grid { grid-template-columns:1fr; } }
.lm-perk {
    display:flex; align-items:flex-start; gap:12px;
    background:rgba(255,255,255,.03); border:1px solid rgba(0,238,255,.1);
    border-radius:12px; padding:1rem; transition:all .2s;
}
.lm-perk:hover { background:rgba(0,238,255,.06); border-color:rgba(0,238,255,.22); }
.lm-perk > i { color:#00eeff; font-size:1.1rem; flex-shrink:0; margin-top:2px; }
.lm-perk strong { color:#fff; font-size:.85rem; display:block; margin-bottom:3px; }
.lm-perk p { color:rgba(255,255,255,.45); font-size:.78rem; margin:0; line-height:1.5; }

/* ── Platform list ── */
.lm-platform-list { display:flex; flex-direction:column; gap:0; margin:2.5rem 0; }
.lm-platform-item {
    display:grid; grid-template-columns:48px 56px 1fr auto;
    align-items:center; gap:1.5rem;
    padding:1.4rem 1.8rem; border-bottom:1px solid rgba(0,238,255,.08);
    transition:background .3s;
}
.lm-platform-item:first-child { border-top:1px solid rgba(0,238,255,.08); border-radius:18px 18px 0 0; }
.lm-platform-item:last-child  { border-radius:0 0 18px 18px; }
.lm-platform-item:hover { background:rgba(0,238,255,.04); }
.lm-pi-locked { opacity:.6; }
.lm-pi-locked:hover { background:transparent; }
@media(max-width:767px){
    .lm-platform-item { grid-template-columns:36px 44px 1fr; }
    .lm-pi-link { display:none; }
}
.lm-pi-num { font-family:'Orbitron',sans-serif; font-size:.6rem; font-weight:800; color:rgba(0,238,255,.35); letter-spacing:2px; }
.lm-pi-icon { width:44px; height:44px; border-radius:12px; background:rgba(0,238,255,.08); border:1px solid rgba(0,238,255,.15); display:flex; align-items:center; justify-content:center; font-size:1.1rem; color:#00eeff; }
.lm-pi-body h5 { color:#fff; font-size:.92rem; font-weight:700; margin:0 0 3px; display:flex; align-items:center; gap:.6rem; flex-wrap:wrap; }
.lm-pi-body p  { color:rgba(255,255,255,.45); font-size:.8rem; margin:0; line-height:1.5; }
.lm-lock-badge { font-size:.62rem; font-weight:700; letter-spacing:1px; text-transform:uppercase; background:rgba(0,238,255,.08); border:1px solid rgba(0,238,255,.2); color:rgba(0,238,255,.6); padding:2px 8px; border-radius:20px; display:inline-flex; align-items:center; gap:4px; }
.lm-pi-link { color:rgba(0,238,255,.7); font-size:.8rem; font-weight:600; text-decoration:none; white-space:nowrap; transition:color .2s; display:flex; align-items:center; gap:5px; }
.lm-pi-link:hover { color:#00eeff; }

/* ── CTA block ── */
.lm-cta-block {
    background:linear-gradient(135deg,rgba(0,238,255,.08),rgba(11,45,158,.15));
    border:1px solid rgba(0,238,255,.2); border-radius:22px;
    padding:3rem 2rem; text-align:center; margin-top:2rem;
}
.lm-cta-block h3 { font-family:'Orbitron',sans-serif; font-size:1.8rem; color:#00eeff; margin-bottom:.75rem; }
.lm-cta-block p  { color:rgba(255,255,255,.55); font-size:.95rem; margin:0; }

/* ── CTA buttons ── */
.lm-cta-btn {
    display:inline-flex; align-items:center; gap:8px;
    background:linear-gradient(135deg,#00eeff,#0b2d9e);
    color:#fff; font-size:.88rem; font-weight:700;
    padding:12px 26px; border-radius:50px; text-decoration:none;
    border:none; transition:all .3s; margin-top:1rem;
}
.lm-cta-btn:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(0,238,255,.3); color:#fff; }
.lm-cta-outline {
    background:transparent; border:1px solid rgba(0,238,255,.4); color:#00eeff;
}
.lm-cta-outline:hover { background:rgba(0,238,255,.08); color:#00eeff; }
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── Scroll reveal ──
const reveals = document.querySelectorAll('.reveal');
const revealObs = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
}, { threshold: 0.12 });
reveals.forEach(el => revealObs.observe(el));

// ── Side nav active dot ──
const sections = document.querySelectorAll('.lm-section[id], .lm-section > .container');
const dots = document.querySelectorAll('.lm-dot');
const sectionIds = ['sec-stats','sec-about','sec-how','sec-rides','sec-delivery','sec-safety','sec-vanet','sec-drivers','sec-system'];
const sectionEls = sectionIds.map(id => document.getElementById(id)).filter(Boolean);

const navObs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            dots.forEach(d => d.classList.remove('active'));
            const dot = document.querySelector(`.lm-dot[href="#${e.target.id}"]`);
            if (dot) dot.classList.add('active');
        }
    });
}, { threshold: 0.4 });
sectionEls.forEach(el => navObs.observe(el));

// ── Smooth scroll for sidenav dots ──
document.querySelectorAll('.lm-dot').forEach(dot => {
    dot.addEventListener('click', e => {
        e.preventDefault();
        const target = document.querySelector(dot.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});
</script>
</body>
</html>
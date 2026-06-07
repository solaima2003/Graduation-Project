<?php
include("connection.php");

// JOIN مع drivers عشان نجيب اسم السائق
$stmt = $conn->prepare('
    SELECT p.*, 
           COALESCE(d.name, p.driver_name, "—")  AS driver_display,
           COALESCE(d.car_model, "—")             AS driver_car
    FROM passengers p
    LEFT JOIN drivers d ON d.id = p.driver_id
    ORDER BY p.id DESC
');
$stmt->execute();
$passengers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — Passenger Management</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
 <style>
.passengers-hero{
    background:linear-gradient(135deg,rgba(31,41,58,.95),rgba(44,71,102,.95));
    min-height:50vh;
    display:flex;
    align-items:center;
    position:relative;
    margin-top:80px;
}

.passengers-table-section{
    padding:80px 0;
    background:linear-gradient(135deg,rgba(31,41,58,.95),rgba(44,71,102,.95));
}

.table-container{
    background:white;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,.1);
    padding:30px;
    overflow:hidden;
}

.table-header{
    margin-bottom:30px;
    text-align:center;
}

.table-header h2{
    color:#1f293a;
    font-family:'Orbitron',sans-serif;
    font-weight:700;
    font-size:2.3rem;
    margin-bottom:12px;
}

.table-header p{
    color:#666;
    font-family:'Poppins',sans-serif;
    font-size:1rem;
}

/* TABLE */
.table-responsive{
    width:100%;
    overflow-x:auto;
}

.passengers-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.passengers-table thead{
    background:linear-gradient(135deg,#00bcd4,#0097a7);
}

.passengers-table thead th{
    padding:15px 10px;
    font-family:'Orbitron',sans-serif;
    font-weight:600;
    font-size:.75rem;
    text-transform:uppercase;
    color:white;
    text-align:center;
    white-space:nowrap;
}

.passengers-table tbody td{
    padding:14px 10px;
    font-family:'Poppins',sans-serif;
    font-size:.84rem;
    color:#333;
    text-align:center;
    border-bottom:1px solid #f2f2f2;
    vertical-align:middle;
    word-break:break-word;
}

.passengers-table tbody tr{
    transition:.25s;
}

.passengers-table tbody tr:hover{
    background:#f8fdff;
}

.passengers-table tbody tr:last-child td{
    border-bottom:none;
}

/* Location + Destination */
.passengers-table td:nth-child(5),
.passengers-table td:nth-child(6){
    max-width:150px;
    font-size:.76rem;
}

/* Driver column */
.passengers-table td:nth-child(4){
    max-width:140px;
}

/* ACTIONS */
.passengers-table th:last-child,
.passengers-table td:last-child{
    min-width:170px;
    white-space:nowrap;
}

.action-btn{
    padding:7px 12px;
    border:none;
    border-radius:25px;
    font-size:.73rem;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
    text-decoration:none;
    display:inline-block;
    margin:3px;
    white-space:nowrap;
    font-family:'Poppins',sans-serif;
}

.update-btn{
    background:linear-gradient(135deg,#43a047,#2e7d32);
    color:white;
}

.update-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 14px rgba(67,160,71,.3);
    color:white;
    text-decoration:none;
}

.delete-btn{
    background:linear-gradient(135deg,#f44336,#d32f2f);
    color:white;
}

.delete-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 14px rgba(244,67,54,.25);
    color:white;
    text-decoration:none;
}

/* Ride badge */
.ride-badge{
    padding:5px 12px;
    border-radius:20px;
    font-size:.74rem;
    font-weight:600;
    white-space:nowrap;
}

.ride-uberx{
    background:rgba(0,188,212,.12);
    color:#0097a7;
    border:1px solid rgba(0,188,212,.25);
}

.ride-uberxl{
    background:rgba(76,175,80,.12);
    color:#388e3c;
    border:1px solid rgba(76,175,80,.25);
}

.ride-uberblack{
    background:rgba(50,50,50,.12);
    color:#333;
    border:1px solid rgba(0,0,0,.2);
}

/* HERO */
.hero-content-passengers h1{
    font-family:'Orbitron',sans-serif;
    font-weight:800;
    color:white;
    font-size:3rem;
    margin-bottom:20px;
}

.hero-content-passengers p{
    font-family:'Poppins',sans-serif;
    color:rgba(255,255,255,.9);
    font-size:1.1rem;
    margin-bottom:30px;
}

/* STATS */
.stats-card{
    background:rgba(255,255,255,.1);
    border-radius:15px;
    padding:25px;
    text-align:center;
    backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.1);
}

.stats-number{
    font-family:'Orbitron',sans-serif;
    font-size:2rem;
    font-weight:800;
    color:#00bcd4;
    display:block;
}

.stats-label{
    color:white;
    margin-top:5px;
}

/* BACK BUTTON */
.back-to-admin{
    background:linear-gradient(135deg,#00bcd4,#0097a7);
    color:white;
    padding:12px 25px;
    border-radius:50px;
    font-size:15px;
    font-weight:600;
    text-decoration:none;
    display:inline-block;
    margin-bottom:25px;
    transition:.3s;
}

.back-to-admin:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(0,188,212,.3);
    color:white;
}

/* MOBILE */
@media(max-width:768px){

.table-container{
    padding:15px;
}

.passengers-table{
    min-width:900px;
}

.passengers-table thead th,
.passengers-table tbody td{
    padding:8px 5px;
    font-size:.68rem;
}

.action-btn{
    padding:6px 10px;
    font-size:.68rem;
}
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

                        <li>
                            <a class="dropdown-item" href="admin.php">
                                <i class="fas fa-user-shield"></i>
                                Admin
                            </a>
                        </li>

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

    <section class="passengers-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content-passengers">
                        <h1><i class="fas fa-user-friends me-3"></i>Passenger Management</h1>
                        <p><i class="fas fa-route pulse-icon me-2"></i>Comprehensive passenger database and trip management</p>
                        <div class="hero-stats">
                            <div class="stat-item"><span class="stat-number"><?= count($passengers) ?></span><span class="stat-label">Total Trips</span></div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item"><span class="stat-number"><?= count(array_filter($passengers, function($p) { return !empty($p['driver_id']); })) ?></span><span class="stat-label">With Driver</span></div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item"><span class="stat-number">Real-time</span><span class="stat-label">Tracking</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4"><div class="stats-card"><span class="stats-number"><i class="fas fa-user-friends"></i></span><div class="stats-label">Passenger Records</div></div></div>
            </div>
        </div>
    </section>

    <section class="passengers-table-section">
        <div class="container">
            <div class="table-container">
                <div class="table-header">
                    <h2><i class="fas fa-table me-3"></i>Passengers Database</h2>
                    <p>Manage and monitor all passenger bookings and trip information</p>
                </div>
                <div class="mb-4">
                    <a href="admin.php" class="back-to-admin"><i class="fas fa-arrow-left me-2"></i>Back to Admin Dashboard</a>
                </div>
                <div class="table-responsive">
                    <table class="passengers-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-id-card me-1"></i>ID</th>
                                <th><i class="fas fa-user me-1"></i>Name</th>
                                <th><i class="fas fa-car me-1"></i>Ride Type</th>
                                <th><i class="fas fa-user-tie me-1"></i>Driver</th>
                                <th><i class="fas fa-map-marker-alt me-1"></i>Location</th>
                                <th><i class="fas fa-flag-checkered me-1"></i>Destination</th>
                                <th><i class="fas fa-dollar-sign me-1"></i>Price</th>
                                <th><i class="fas fa-clock me-1"></i>Arrival</th>
                                <th><i class="fas fa-wifi me-1"></i>Network</th>
                                <th><i class="fas fa-cogs me-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(count($passengers) > 0): ?>
                            <?php foreach($passengers as $p): 
                                $rt = $p['ride_type'] ?? 'uberx';
                                $rtLabels = ['uberx'=>'🚗 UberX','uberxl'=>'🚙 UberXL','uberblack'=>'🖤 Black'];
                                $rtLabel  = $rtLabels[$rt] ?? $rt;
                                $q = $p['network_quality'] ?? null;
                                $qColors = ['Excellent'=>'#00c853','Good'=>'#00bcd4','Fair'=>'#ff9800','Poor'=>'#f44336'];
                                $qCol = $qColors[$q] ?? '#aaa';
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($p['id']) ?></strong></td>
                                <td><?= htmlspecialchars($p['name']) ?></td>
                                <td><span class="ride-badge ride-<?= htmlspecialchars($rt) ?>"><?= $rtLabel ?></span></td>
                                <td>
                                    <?php if (!empty($p['driver_id'])): ?>
                                    <span style="font-weight:600; color:#1f293a;"><?= htmlspecialchars($p['driver_display']) ?></span>
                                    <div style="font-size:0.7rem; color:#888;"><?= htmlspecialchars($p['driver_car']) ?></div>
                                    <?php else: ?>
                                    <span style="color:#aaa; font-size:0.8rem;">—</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size:0.78rem;"><?= htmlspecialchars($p['location']) ?></td>
                                <td style="font-size:0.78rem;"><?= htmlspecialchars($p['destination']) ?></td>
                                <td><strong style="color:#00897b;">$<?= htmlspecialchars($p['price']) ?></strong></td>
                                <td style="font-size:0.82rem;"><?= htmlspecialchars($p['car_arrival_time']) ?></td>
                                <td>
                                    <?php if($q): ?>
                                    <span style="background:<?= $qCol ?>22;color:<?= $qCol ?>;padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:600;border:1px solid <?= $qCol ?>55">
                                        <?= htmlspecialchars($q) ?>
                                    </span>
                                    <?php else: ?><span style="color:#aaa">—</span><?php endif; ?>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?= $p['id'] ?>" class="action-btn update-btn"><i class="fas fa-edit me-1"></i>Edit</a>
                                    <a href="delete_passenger.php?id=<?= $p['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Delete this record?')"><i class="fas fa-trash me-1"></i>Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="10" style="padding:40px;text-align:center;color:#666;">
                                <i class="fas fa-inbox fa-3x mb-3 text-muted"></i><br>
                                <strong>No passengers found</strong>
                            </td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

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
</body>
</html>
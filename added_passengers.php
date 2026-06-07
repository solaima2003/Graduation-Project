<?php
session_start();
include("connection.php");

$stmt = $conn->prepare('
    SELECT p.*,
           COALESCE(d.name, p.driver_name, "—")  AS driver_display,
           COALESCE(d.car_model, "—")             AS driver_car,
           d.rating                               AS driver_rating
    FROM passengers p
    LEFT JOIN drivers d ON d.id = p.driver_id
    WHERE p.user_id = ?
    ORDER BY p.id DESC
');
$stmt->execute([$_SESSION['user_id']]);
$passengers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — My Trips</title>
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
    font-size:2.3rem;
    font-weight:700;
}

.table-header p{
    color:#666;
    font-family:'Poppins',sans-serif;
}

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
    font-size:.75rem;
    color:white;
    text-align:center;
    white-space:nowrap;
}

.passengers-table tbody td{
    padding:14px 10px;
    font-family:'Poppins',sans-serif;
    font-size:.84rem;
    text-align:center;
    color:#333;
    border-bottom:1px solid #f2f2f2;
    vertical-align:middle;
    word-break:break-word;
}

.passengers-table tbody tr:hover{
    background:#f8fdff;
}

.passengers-table tbody tr:last-child td{
    border-bottom:none;
}

/* Driver column */
.passengers-table td:nth-child(4){
    max-width:150px;
}

/* From + To */
.passengers-table td:nth-child(5),
.passengers-table td:nth-child(6){
    max-width:140px;
    font-size:.75rem;
}

/* Actions */
.passengers-table th:last-child,
.passengers-table td:last-child{
    min-width:130px;
    white-space:nowrap;
}

.action-btn{
    padding:7px 12px;
    border:none;
    border-radius:25px;
    font-size:.72rem;
    font-weight:600;
    display:inline-block;
    margin:3px;
    text-decoration:none;
    transition:.3s;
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
}

.back-btn{
    background:linear-gradient(135deg,#00bcd4,#0097a7);
    color:white;
    padding:12px 25px;
    border-radius:50px;
    text-decoration:none;
    display:inline-block;
    margin-bottom:25px;
    transition:.3s;
}

.back-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(0,188,212,.3);
    color:white;
}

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

.driver-card-inline{
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:2px;
}

.star-mini{
    color:#ffcc00;
    font-size:.72rem;
}

.hero-content-passengers h1{
    font-family:'Orbitron',sans-serif;
    font-weight:800;
    color:white;
    font-size:3rem;
}

.hero-content-passengers p{
    color:rgba(255,255,255,.9);
}

.stats-card{
    background:rgba(255,255,255,.1);
    border-radius:15px;
    padding:25px;
    text-align:center;
    backdrop-filter:blur(10px);
}

.stats-number{
    font-family:'Orbitron',sans-serif;
    font-size:2rem;
    color:#00bcd4;
}

.stats-label{
    color:white;
}

/* MOBILE */
@media(max-width:768px){

.table-container{
    padding:15px;
}

.passengers-table{
    min-width:1050px;
}

.passengers-table thead th,
.passengers-table tbody td{
    padding:8px 5px;
    font-size:.68rem;
}

.action-btn{
    font-size:.66rem;
    padding:6px 9px;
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

    <section class="passengers-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content-passengers">
                        <h1><i class="fas fa-route me-3"></i>My Trips</h1>
                        <p><i class="fas fa-car pulse-icon me-2"></i>View all your booked trips and driver information</p>
                        <div class="hero-stats">
                            <div class="stat-item"><span class="stat-number"><?= count($passengers) ?></span><span class="stat-label">Total Trips</span></div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">$<?= number_format(array_sum(array_column($passengers,'price')),2) ?></span>
                                <span class="stat-label">Total Spent</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item"><span class="stat-number"><?= count(array_filter($passengers, function($p){
                            return !empty($p['driver_id']);})) ?></span><span class="stat-label">With Driver</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4"><div class="stats-card"><span class="stats-number"><i class="fas fa-route"></i></span><div class="stats-label">Your Trip Records</div></div></div>
            </div>
        </div>
    </section>

    <section class="passengers-table-section">
        <div class="container">
            <div class="table-container">
                <div class="table-header">
                    <h2><i class="fas fa-table me-3"></i>Your Trip Records</h2>
                    <p>All your booked rides with driver and pricing details</p>
                </div>
                <div class="mb-4">
                    <a href="my_account.php" class="back-btn"><i class="fas fa-arrow-left me-2"></i>Back to My Account</a>
                </div>
                <div class="table-responsive">
                    <table class="passengers-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-id-card me-1"></i>ID</th>
                                <th><i class="fas fa-user me-1"></i>Name</th>
                                <th><i class="fas fa-car me-1"></i>Ride Type</th>
                                <th><i class="fas fa-user-tie me-1"></i>Driver</th>
                                <th><i class="fas fa-map-marker-alt me-1"></i>From</th>
                                <th><i class="fas fa-flag-checkered me-1"></i>To</th>
                                <th><i class="fas fa-dollar-sign me-1"></i>Price</th>
                                <th><i class="fas fa-road me-1"></i>Distance</th>
                                <th><i class="fas fa-clock me-1"></i>Arrival</th>
                                <th><i class="fas fa-calendar me-1"></i>Date</th>
                                <th><i class="fas fa-cogs me-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(count($passengers) > 0): ?>
                            <?php foreach($passengers as $p):
                                $rt = $p['ride_type'] ?? 'uberx';
                                $rtLabels = ['uberx'=>'🚗 UberX','uberxl'=>'🚙 UberXL','uberblack'=>'🖤 Black'];
                                $rtLabel  = $rtLabels[$rt] ?? $rt;
                                $stars = round(floatval($p['driver_rating'] ?? 5));
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($p['id']) ?></strong></td>
                                <td><?= htmlspecialchars($p['name']) ?></td>
                                <td><span class="ride-badge ride-<?= htmlspecialchars($rt) ?>"><?= $rtLabel ?></span></td>
                                <td>
                                    <?php if (!empty($p['driver_id'])): ?>
                                    <div class="driver-card-inline">
                                        <span style="font-weight:600;color:#1f293a;font-size:0.85rem;"><?= htmlspecialchars($p['driver_display']) ?></span>
                                        <span style="color:#888;font-size:0.72rem;"><?= htmlspecialchars($p['driver_car']) ?></span>
                                        <span class="star-mini"><?= str_repeat('★',$stars) . str_repeat('☆',5-$stars) ?></span>
                                    </div>
                                    <?php else: ?>
                                    <span style="color:#aaa;font-size:0.8rem;">—</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-size:0.75rem;"><?= htmlspecialchars($p['location']) ?></td>
                                <td style="font-size:0.75rem;"><?= htmlspecialchars($p['destination']) ?></td>
                                <td><strong style="color:#00897b;">$<?= htmlspecialchars($p['price']) ?></strong></td>
                                <td><?= htmlspecialchars($p['distance']) ?> km</td>
                                <td style="font-size:0.8rem;"><?= htmlspecialchars($p['car_arrival_time']) ?></td>
                                <td style="font-size:0.8rem;"><?= htmlspecialchars($p['booking_date']) ?></td>
                                <td>
    <a href="edit.php?id=<?= $p['id'] ?>"
       class="action-btn update-btn">
       <i class="fas fa-edit me-1"></i>Edit
    </a>

    <a href="delete_passenger.php?id=<?= $p['id'] ?>"
       class="action-btn delete-btn"
       onclick="return confirm('Delete this trip?')">
       <i class="fas fa-trash me-1"></i>Delete
    </a>
</td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="11" style="padding:40px;text-align:center;color:#666;">
                                <i class="fas fa-car fa-3x mb-3 text-muted"></i><br>
                                <strong>No trips yet!</strong><br>
                                <small><a href="book_trip.php" style="color:#00bcd4;">Book your first ride</a></small>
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
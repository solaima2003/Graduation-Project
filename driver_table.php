<?php
include("connection.php");

// جيب السائقين من جدول drivers مع عدد رحلاتهم
try {
    $stmt = $conn->prepare('
        SELECT d.*,
               COUNT(p.id) AS actual_trips
        FROM drivers d
        LEFT JOIN passengers p ON p.driver_id = d.id
        GROUP BY d.id
        ORDER BY d.rating DESC, actual_trips DESC
    ');
    $stmt->execute();
    $drivers = $stmt->fetchAll();
} catch(Exception $e) {
    $drivers = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Management - Uber Service</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
<style>
.drivers-hero{
    background:linear-gradient(135deg,rgba(31,41,58,.95),rgba(44,71,102,.95));
    min-height:50vh;
    display:flex;
    align-items:center;
    position:relative;
    margin-top:80px;
}

.drivers-table-section{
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

.drivers-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.drivers-table thead{
    background:linear-gradient(135deg,#00bcd4,#0097a7);
}

.drivers-table thead th{
    padding:15px 10px;
    font-family:'Orbitron',sans-serif;
    font-size:.75rem;
    font-weight:600;
    text-transform:uppercase;
    color:white;
    text-align:center;
    white-space:nowrap;
}

.drivers-table tbody td{
    padding:14px 10px;
    font-family:'Poppins',sans-serif;
    font-size:.84rem;
    color:#333;
    text-align:center;
    border-bottom:1px solid #f2f2f2;
    vertical-align:middle;
    word-break:break-word;
}

.drivers-table tbody tr{
    transition:.25s;
}

.drivers-table tbody tr:hover{
    background:#f8fdff;
}

.drivers-table tbody tr:last-child td{
    border-bottom:none;
}

/* Email */
.drivers-table td:nth-child(9){
    max-width:180px;
    font-size:.74rem;
}

/* ACTIONS COLUMN */
.drivers-table th:last-child,
.drivers-table td:last-child{
    min-width:190px;
    white-space:nowrap;
}

/* BUTTONS */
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

.toggle-btn-active{
    background:linear-gradient(135deg,#ff9800,#f57c00);
    color:white;
}

.toggle-btn-active:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 14px rgba(255,152,0,.35);
    color:white;
    text-decoration:none;
}

.toggle-btn-inactive{
    background:linear-gradient(135deg,#43a047,#2e7d32);
    color:white;
}

.toggle-btn-inactive:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 14px rgba(67,160,71,.35);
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

/* Ride badges */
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

/* STATUS */
.status-active{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#edfdf0,#dcf8df);
    color:#2e7d32;
    border:1px solid rgba(46,125,50,.2);
    padding:7px 14px;
    border-radius:30px;
    font-size:.78rem;
    font-weight:600;
    min-width:95px;
    white-space:nowrap;
    box-shadow:0 3px 10px rgba(46,125,50,.08);
}

.status-inactive{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#ffecec,#ffdede);
    color:#d32f2f;
    border:1px solid rgba(211,47,47,.2);
    padding:7px 14px;
    border-radius:30px;
    font-size:.78rem;
    font-weight:600;
    min-width:95px;
    white-space:nowrap;
    box-shadow:0 3px 10px rgba(211,47,47,.08);
}

/* Stars */
.star-row{
    color:#ffcc00;
    font-size:.85rem;
}

/* Avatar */
.avatar-sm{
    width:38px;
    height:38px;
    border-radius:50%;
    overflow:hidden;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(45deg,#0ef,#0b2d9e);
    border:2px solid rgba(0,188,212,.3);
}

.avatar-sm img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.avatar-sm i{
    color:white;
    font-size:1rem;
}

/* Hero */
.hero-content-drivers h1{
    font-family:'Orbitron',sans-serif;
    font-weight:800;
    color:white;
    font-size:3rem;
    margin-bottom:20px;
}

.hero-content-drivers p{
    font-family:'Poppins',sans-serif;
    color:rgba(255,255,255,.9);
    font-size:1.1rem;
    margin-bottom:30px;
}

/* Stats */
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

/* Back button */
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

.drivers-table{
    min-width:950px;
}

.drivers-table thead th,
.drivers-table tbody td{
    padding:8px 5px;
    font-size:.68rem;
}

.action-btn{
    padding:6px 10px;
    font-size:.68rem;
}

.status-active,
.status-inactive{
    min-width:auto;
    padding:5px 10px;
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

    <section class="drivers-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content-drivers">
                        <h1><i class="fas fa-users-cog me-3"></i>Driver Management</h1>
                        <p><i class="fas fa-database pulse-icon me-2"></i>Active drivers approved from job applications</p>
                        <div class="hero-stats">
                            <div class="stat-item"><span class="stat-number"><?= count($drivers) ?></span><span class="stat-label">Total Drivers</span></div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item"><span class="stat-number"><?= count(array_filter($drivers,function($d) { return $d['is_active']; })) ?></span><span class="stat-label">Active</span></div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number"><?= $drivers ? number_format(array_sum(array_column($drivers,'rating'))/count($drivers),1) : '—' ?></span>
                                <span class="stat-label">Avg Rating</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4"><div class="stats-card"><span class="stats-number"><i class="fas fa-car"></i></span><div class="stats-label">Driver Records</div></div></div>
            </div>
        </div>
    </section>

    <section class="drivers-table-section">
        <div class="container">
            <div class="table-container">
                <div class="table-header">
                    <h2><i class="fas fa-table me-3"></i>Drivers Database</h2>
                    <p>All active drivers — approved from job applications</p>
                </div>
                <div class="mb-4">
                    <a href="admin.php" class="back-to-admin"><i class="fas fa-arrow-left me-2"></i>Back to Admin Dashboard</a>
                </div>
                <div class="table-responsive">
                    <table class="drivers-table">
                        <thead>
                            <tr>
                                <th></th>
                                <th><i class="fas fa-user me-1"></i>Name</th>
                                <th><i class="fas fa-car me-1"></i>Ride Type</th>
                                <th><i class="fas fa-car-side me-1"></i>Car</th>
                                <th><i class="fas fa-id-badge me-1"></i>Plate</th>
                                <th><i class="fas fa-star me-1"></i>Rating</th>
                                <th><i class="fas fa-route me-1"></i>Trips</th>
                                <th><i class="fas fa-phone me-1"></i>Phone</th>
                                <th><i class="fas fa-envelope me-1"></i>Email</th>
                                <th><i class="fas fa-toggle-on me-1"></i>Status</th>
                                <th><i class="fas fa-cogs me-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(count($drivers) > 0): ?>
                            <?php foreach($drivers as $d):
                                $rt = $d['car_type'];
                                $rtLabels = ['uberx'=>'🚗 UberX','uberxl'=>'🚙 UberXL','uberblack'=>'🖤 Black'];
                                $rtLabel  = $rtLabels[$rt] ?? $rt;
                                $stars    = round(floatval($d['rating']));
                            ?>
                            <tr>
                                <td>
                                    <div class="avatar-sm">
                                        <?php if(!empty($d['avatar_url'])): ?>
                                        <img src="<?= htmlspecialchars($d['avatar_url']) ?>" alt="<?= htmlspecialchars($d['name']) ?>" onerror="this.parentElement.innerHTML='<i class=\'fas fa-user\'></i>'">
                                        <?php else: ?><i class="fas fa-user"></i><?php endif; ?>
                                    </div>
                                </td>
                                <td><strong><?= htmlspecialchars($d['name']) ?></strong></td>
                                <td><span class="ride-badge ride-<?= htmlspecialchars($rt) ?>"><?= $rtLabel ?></span></td>
                                <td><?= htmlspecialchars($d['car_model']) ?></td>
                                <td><code><?= htmlspecialchars($d['plate']) ?></code></td>
                                <td>
                                    <div class="star-row"><?= str_repeat('★',$stars).str_repeat('☆',5-$stars) ?></div>
                                    <div style="font-size:0.75rem;color:#888;"><?= htmlspecialchars($d['rating']) ?></div>
                                </td>
                                <td>
                                    <strong style="color:#00897b;"><?= intval($d['actual_trips']) ?></strong>
                                    <div style="font-size:0.7rem;color:#aaa;">actual</div>
                                </td>
                                <td style="font-size:0.82rem;"><?= htmlspecialchars($d['phone']) ?></td>
                                <td style="font-size:0.78rem;"><?= htmlspecialchars($d['email']) ?></td>
                                <td>
                                    <span class="<?= $d['is_active'] ? 'status-active' : 'status-inactive' ?>">
                                        <?= $d['is_active'] ? '✓ Active' : '✗ Inactive' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="toggle_driver.php?id=<?= $d['id'] ?>"
                                       class="action-btn <?= $d['is_active'] ? 'toggle-btn-active' : 'toggle-btn-inactive' ?>"
                                       onclick="return confirm('<?= $d['is_active'] ? 'Deactivate' : 'Activate' ?> this driver?')">
                                        <i class="fas fa-<?= $d['is_active'] ? 'pause' : 'play' ?> me-1"></i><?= $d['is_active'] ? 'Deactivate' : 'Activate' ?>
                                    </a>
                                    <a href="delete_driver_active.php?id=<?= $d['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Remove this driver permanently?')">
                                        <i class="fas fa-trash me-1"></i>Remove
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="11" style="padding:40px;text-align:center;color:#666;">
                                <i class="fas fa-user-slash fa-3x mb-3 text-muted"></i><br>
                                <strong>No active drivers yet</strong><br>
                                <small><a href="admin.php#driver-applications" style="color:#00bcd4;">Approve drivers from job applications</a></small>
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
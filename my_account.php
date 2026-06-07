<?php
session_start(); // Start session at the top of the file

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Invalid or missing ID. Please log in.";
    exit();
}

include("connection.php");

// Retrieve the user's data using the session user_id
$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);

if ($stmt->rowCount() > 0) {
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $welcomeMessage = "Welcome, " . htmlspecialchars($user['name']);
} else {
    $welcomeMessage = "User not found.";
}

// إحصائيات الرحلات
$stats_q = $conn->prepare("SELECT COUNT(*) as total_trips,
                                   COALESCE(SUM(distance),0) as total_distance,
                                   COALESCE(SUM(price),0) as total_spent
                            FROM passengers WHERE user_id = ?");
$stats_q->execute([$user_id]);
$trip_stats = $stats_q->fetch(PDO::FETCH_ASSOC);

// آخر 5 رحلات
$last_q = $conn->prepare("SELECT booking_date, location, destination,
                                  distance, price, network_quality, vanet_delay
                           FROM passengers WHERE user_id = ?
                           ORDER BY booking_date DESC, id DESC
                           LIMIT 5");
$last_q->execute([$user_id]);
$last_trips = $last_q->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — My Account</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        .account-hero {
            background: linear-gradient(135deg, rgba(31, 41, 58, 0.95), rgba(44, 71, 102, 0.95));
            min-height: 60vh;
            display: flex;
            align-items: center;
            position: relative;
            margin-top: 80px;
        }

        .account-form-section {
            padding: 80px 0;
            background-color: #2c4766;
        }

        .account-form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            margin-bottom: 40px;
        }

        .account-form-card h2 {
            color: #1f293a;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            color: #1f293a;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
            font-family: 'Poppins', sans-serif;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus {
            border-color: #00bcd4;
            box-shadow: 0 0 0 0.2rem rgba(0, 188, 212, 0.25);
        }

        .submit-btn {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            margin-right: 15px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 188, 212, 0.3);
        }

        .secondary-btn {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            display: inline-block;
        }

        .secondary-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(108, 117, 125, 0.3);
            color: white;
            text-decoration: none;
        }

        .hero-content-account h1 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            color: white;
            font-size: 3.5rem;
            margin-bottom: 20px;
        }

        .hero-content-account p {
            font-family: 'Poppins', sans-serif;
            color: rgba(255,255,255,0.9);
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .welcome-section {
            padding: 60px 0;
            background: #1f293a;
        }

        .welcome-card {
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .welcome-card h2 {
            color: #00bcd4;
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .welcome-card p {
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: 800;
            margin: 0 auto 20px;
            font-family: 'Orbitron', sans-serif;
        }

        .account-features {
            padding: 80px 0;
            background-color: #2c4766;
        }

        .feature-card-account {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
            border: 5px solid transparent;
        }

        .feature-card-account:hover {
            transform: translateY(-10px);
            border-color: #00bcd4;
            box-shadow: 0 20px 40px rgba(0, 188, 212, 0.1);
        }

        .feature-card-account .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.5rem;
            color: white;
        }

        .feature-card-account h4 {
            color: #1f293a;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .feature-card-account p {
            color: #666;
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .hero-content-account h1 {
                font-size: 2.5rem;
            }
            
            .account-form-card {
                padding: 30px 20px;
            }
            
            .submit-btn, .secondary-btn {
                width: 100%;
                margin-bottom: 15px;
                margin-right: 0;
            }
        }
    </style>
</head>

<body>
     <!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top custom-navbar">
    <div class="container">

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
                    <a class="nav-link " href="book_trip.php">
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

    <!-- Account Hero Section -->
    <section class="account-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content-account">
                        <h1>
                            <i class="fas fa-user-circle me-3"></i>
                            My Account
                        </h1>
                        <p>
                            <i class="fas fa-cog pulse-icon me-2"></i>
                            Manage your profile and account settings
                        </p>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <span class="stat-number">Secure</span>
                                <span class="stat-label">Profile</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">Easy</span>
                                <span class="stat-label">Updates</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">24/7</span>
                                <span class="stat-label">Access</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Welcome Section -->
    <section class="welcome-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="welcome-card">
                        <div class="user-avatar">
                            <?= strtoupper(substr(htmlspecialchars($user['name']), 0, 1)) ?>
                        </div>
                        <h2><?= $welcomeMessage ?></h2>
                        <p>Manage your account information and preferences from this dashboard</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trip Statistics -->
    <section style="padding:40px 0 0; background:#1f293a;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
                                gap:16px; margin-bottom:40px;">

                        <div style="background:rgba(0,188,212,0.10); border:1px solid rgba(0,188,212,0.35);
                                    border-radius:16px; padding:24px; text-align:center;">
                            <div style="font-size:1.8rem; margin-bottom:6px;">🗺️</div>
                            <div style="font-family:'Orbitron',sans-serif; font-size:1.6rem;
                                        font-weight:800; color:#00bcd4;">
                                <?= (int)$trip_stats['total_trips'] ?>
                            </div>
                            <div style="font-family:'Poppins',sans-serif; color:rgba(255,255,255,0.6);
                                        font-size:0.82rem; margin-top:4px;">Total Trips</div>
                        </div>

                        <div style="background:rgba(46,204,113,0.10); border:1px solid rgba(46,204,113,0.35);
                                    border-radius:16px; padding:24px; text-align:center;">
                            <div style="font-size:1.8rem; margin-bottom:6px;">📍</div>
                            <div style="font-family:'Orbitron',sans-serif; font-size:1.6rem;
                                        font-weight:800; color:#2ecc71;">
                                <?= number_format((float)$trip_stats['total_distance'], 1) ?>
                            </div>
                            <div style="font-family:'Poppins',sans-serif; color:rgba(255,255,255,0.6);
                                        font-size:0.82rem; margin-top:4px;">Total km</div>
                        </div>

                        <div style="background:rgba(243,156,18,0.10); border:1px solid rgba(243,156,18,0.35);
                                    border-radius:16px; padding:24px; text-align:center;">
                            <div style="font-size:1.8rem; margin-bottom:6px;">💵</div>
                            <div style="font-family:'Orbitron',sans-serif; font-size:1.6rem;
                                        font-weight:800; color:#f39c12;">
                                $<?= number_format((float)$trip_stats['total_spent'], 2) ?>
                            </div>
                            <div style="font-family:'Poppins',sans-serif; color:rgba(255,255,255,0.6);
                                        font-size:0.82rem; margin-top:4px;">Total Spent</div>
                        </div>

                    </div>

                    <!-- Last 5 Trips Table -->
                    <?php if (!empty($last_trips)): ?>
                    <div style="background:rgba(255,255,255,0.04); border:1px solid rgba(0,188,212,0.25);
                                border-radius:18px; padding:28px; margin-bottom:10px;">
                        <h5 style="color:#00bcd4; font-family:'Poppins',sans-serif;
                                   font-weight:600; margin-bottom:20px; font-size:0.95rem;">
                            <i class="fas fa-history me-2"></i>Last 5 Trips
                        </h5>
                        <div style="overflow-x:auto;">
                            <table style="width:100%; border-collapse:collapse;
                                          font-family:'Poppins',sans-serif; font-size:0.85rem;">
                                <thead>
                                    <tr style="background:rgba(0,188,212,0.15);
                                               border-bottom:1px solid rgba(0,188,212,0.3);">
                                        <th style="padding:10px 14px; text-align:left; color:#00bcd4;">Date</th>
                                        <th style="padding:10px 14px; text-align:left; color:#00bcd4;">Distance</th>
                                        <th style="padding:10px 14px; text-align:left; color:#00bcd4;">Price</th>
                                        <th style="padding:10px 14px; text-align:left; color:#00bcd4;">Quality</th>
                                        <th style="padding:10px 14px; text-align:left; color:#00bcd4;">Delay</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($last_trips as $i => $trip):
                                    $row_bg = $i % 2 === 0 ? "rgba(255,255,255,0.03)" : "transparent";
                                    $q = $trip["network_quality"];
                                    switch($q) {
                                        case "Excellent": $qc = "#2ecc71"; break;
                                        case "Good":      $qc = "#00bcd4"; break;
                                        case "Fair":      $qc = "#f39c12"; break;
                                        case "Poor":      $qc = "#e74c3c"; break;
                                        default:          $qc = "#aaa";
                                    }
                                ?>
                                    <tr style="background:<?= $row_bg ?>; border-bottom:1px solid rgba(255,255,255,0.05);">
                                        <td style="padding:10px 14px; color:rgba(255,255,255,0.75);"><?= htmlspecialchars($trip["booking_date"]) ?></td>
                                        <td style="padding:10px 14px; color:rgba(255,255,255,0.75);"><?= number_format((float)$trip["distance"],1) ?> km</td>
                                        <td style="padding:10px 14px; color:#f39c12; font-weight:600;">$<?= number_format((float)$trip["price"],2) ?></td>
                                        <td style="padding:10px 14px;">
                                            <span style="background:<?= $qc ?>22; color:<?= $qc ?>; border:1px solid <?= $qc ?>55;
                                                          border-radius:20px; padding:2px 10px; font-size:0.78rem; font-weight:600;">
                                                <?= htmlspecialchars($q) ?>
                                            </span>
                                        </td>
                                        <td style="padding:10px 14px; color:rgba(255,255,255,0.75); font-family:'Orbitron',sans-serif; font-size:0.8rem;">
                                            <?= number_format((float)$trip["vanet_delay"],1) ?> ms
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </section>

    <!-- Account Form Section -->
    <section class="account-form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="account-form-card">
                        <h2>
                            <i class="fas fa-edit me-3"></i>
                            Edit Account Details
                        </h2>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">
                                            <i class="fas fa-user me-2"></i>
                                            Full Name
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" placeholder="Enter your full name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">
                                            <i class="fas fa-envelope me-2"></i>
                                            Email Address
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" placeholder="Enter your email" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="password">
                                            <i class="fas fa-lock me-2"></i>
                                            Password
                                        </label>
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password (leave blank to keep current)">
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" name="edit_user_data" class="submit-btn">
                                    <i class="fas fa-save me-2"></i>
                                    Update Account
                                </button>
                                <a href="added_passengers.php" class="secondary-btn">
                                    <i class="fas fa-users me-2"></i>
                                    View Passengers
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Account Features Section -->
    <section class="account-features">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 style="color: white; font-family: 'Orbitron', sans-serif; font-weight: 700; font-size: 2.5rem; margin-bottom: 20px;">
                        Account Features
                    </h2>
                    <p style="color: #00bcd4; font-family: 'Poppins', sans-serif; font-size: 1.1rem;">
                        Explore the features available in your account dashboard
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-account">
                        <div class="card-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <h4>Profile Management</h4>
                        <p>Update your personal information, contact details, and account preferences easily.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-account">
                        <div class="card-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Security Settings</h4>
                        <p>Manage your password and security settings to keep your account safe and secure.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-account">
                        <div class="card-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h4>Trip History</h4>
                        <p>View your ride history, passenger records, and manage your transportation data.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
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

<?php
include("connection.php");
if (isset($_POST["edit_user_data"]) && isset($_POST["id"])) {
    if (!empty($_POST["name"]) && !empty($_POST["email"])) {
        $user_id  = $_POST["id"];
        $name     = trim($_POST["name"]);
        $email    = trim($_POST["email"]);
        $password = trim($_POST["password"] ?? "");

        if (!empty($password)) {
            $sql  = "UPDATE users SET name=?, email=?, password=? WHERE id=?";
            $args = [$name, $email, sha1($password), $user_id];
        } else {
            $sql  = "UPDATE users SET name=?, email=? WHERE id=?";
            $args = [$name, $email, $user_id];
        }
        $stmt2 = $conn->prepare($sql);
        $stmt2->execute($args);
        echo "<script>alert('Account updated successfully!'); window.location.href='my_account.php';</script>";
    } else {
        echo "<script>alert('Name and email are required.');</script>";
    }
}
?>
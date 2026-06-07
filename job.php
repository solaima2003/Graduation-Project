<?php
session_start();
include("connection.php");

// عداد السائقين
$stmt = $conn->query("SELECT COUNT(*) FROM job");
$driver_count = $stmt->fetchColumn();

// معالجة التقديم
$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $email   = trim($_POST['email']   ?? '');
    $car     = trim($_POST['car']     ?? '');
    $license = trim($_POST['license'] ?? '');

    // Validation ذكي
    if (empty($name))                                    $errors[] = "Full name is required.";
    if (!preg_match('/^[0-9]{7,15}$/', $phone))          $errors[] = "Phone must be 7–15 digits.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $errors[] = "Invalid email address.";
    if (empty($car))                                     $errors[] = "Car type is required.";
    if (!preg_match('/^[A-Za-z0-9\-]{4,20}$/', $license)) $errors[] = "License must be 4–20 alphanumeric characters.";

    if (empty($errors)) {
        // تحقق من إنو الإيميل مو مكرر
        $chk = $conn->prepare("SELECT COUNT(*) FROM job WHERE email = ?");
        $chk->execute([$email]);
        if ($chk->fetchColumn() > 0) {
            $errors[] = "This email is already registered as a driver.";
        } else {
            $ins = $conn->prepare("INSERT INTO job (name, phone, email, car, license) VALUES (?,?,?,?,?)");
            $ins->execute([$name, $phone, $email, $car, $license]);
            $success = true;
            // تحديث العداد
            $stmt2 = $conn->query("SELECT COUNT(*) FROM job");
            $driver_count = $stmt2->fetchColumn();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — Join Our Team</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        body {
          background-color: #2c4766;
        }
        .job-hero {
            background: linear-gradient(135deg, rgba(31, 41, 58, 0.95), rgba(44, 71, 102, 0.95));
            min-height: 60vh;
            display: flex;
            align-items: center;
            position: relative;
            margin-top: 80px;
        }

        .job-form-section {
            padding: 80px 0;
            background-color: #2c4766;
        }

        .job-form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            margin-bottom: 40px;
        }

        .job-form-card h2 {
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
            background-color: #2c4766;
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-family: 'Poppins', sans-serif;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 188, 212, 0.3);
        }

        .why-work-section {
            padding: 80px 0;
            background-color: #2c4766;
        }

        .why-work-title {
            color:rgb(255, 255, 255);
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            text-align: center;
            margin-bottom: 60px;
            font-size: 3rem;
        }

        .why-work-title::after {
            content: '';
            width: 100px;
            height: 4px;
            background: #00bcd4;
            display: block;
            margin: 20px auto 0;
            border-radius: 3px;
        }

        .feature-card-job {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            transition: transform 0.3s ease;
            border: solid white 5px;
        }

        .feature-card-job:hover {
            transform: translateY(-10px);
            border-color: #00bcd4;
        }

        .feature-card-content {
            padding: 30px;
        }

        .feature-card-content h3 {
            color: #1f293a;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .feature-card-content p {
            color: #666;
            font-family: 'Poppins', sans-serif;
            line-height: 1.7;
            font-size: 16px;
        }

        .hero-content-job h1 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            color: white;
            font-size: 3.5rem;
            margin-bottom: 20px;
        }

        .hero-content-job p {
            font-family: 'Poppins', sans-serif;
            color: rgba(255,255,255,0.9);
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .job-hero {
                background: linear-gradient(135deg, rgba(31, 41, 58, 0.95), rgba(44, 71, 102, 0.95));
            }
            .job-form-card {
                padding: 30px 20px;
            }
            
            .why-work-title {
                font-size: 2rem;
            }
            
            .hero-content-job h1 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>

<body>

<?php if ($success): ?>
<!-- ══════ SUCCESS PAGE ══════ -->
<div style="min-height:100vh; background:linear-gradient(135deg,#1f293a,#2c4766);
            display:flex; align-items:center; justify-content:center; padding:40px 20px;">
    <div style="background:rgba(0,188,212,0.08); border:1px solid rgba(0,188,212,0.4);
                border-radius:24px; padding:60px 50px; text-align:center; max-width:550px; width:100%;">

        <div style="width:90px; height:90px; background:linear-gradient(135deg,#00bcd4,#0097a7);
                    border-radius:50%; display:flex; align-items:center; justify-content:center;
                    margin:0 auto 30px; font-size:2.5rem;">
            ✅
        </div>

        <h1 style="font-family:'Orbitron',sans-serif; color:#00bcd4; font-size:2rem;
                   font-weight:800; margin-bottom:15px;">
            Application Submitted!
        </h1>

        <p style="font-family:'Poppins',sans-serif; color:rgba(255,255,255,0.8);
                  font-size:1.05rem; margin-bottom:30px; line-height:1.7;">
            Welcome to the team! You've joined <strong style="color:#00bcd4;">
            <?= number_format($driver_count) ?> drivers</strong> on our platform.
            We'll review your application and get back to you soon.
        </p>

        <div style="display:flex; gap:15px; justify-content:center; flex-wrap:wrap;">
            <a href="job.php" style="background:linear-gradient(135deg,#00bcd4,#0097a7);
               color:white; padding:14px 32px; border-radius:50px; text-decoration:none;
               font-family:'Poppins',sans-serif; font-weight:600; font-size:0.95rem;">
                <i class="fas fa-plus me-2"></i>New Application
            </a>
            <a href="main.php" style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3);
               color:white; padding:14px 32px; border-radius:50px; text-decoration:none;
               font-family:'Poppins',sans-serif; font-weight:600; font-size:0.95rem;">
                <i class="fas fa-home me-2"></i>Go Home
            </a>
        </div>
    </div>
</div>
<?php else: ?>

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
                    <a class="nav-link " href="book_trip.php">
                        <i class="fas fa-route nav-icon"></i>
                        Book Trip
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="job.php">
                        <i class="fas fa-car nav-icon"></i>
                        Drive
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle account-btn"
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

    <!-- Hero Section -->
    <section class="job-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content-job">
                        <h1>Join Our Team</h1>
                        <p>
                            <i class="fas fa-briefcase pulse-icon me-2"></i>
                            Start earning with flexible hours and competitive rates
                        </p>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <span class="stat-number">Flexible</span>
                                <span class="stat-label">Schedule</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">High</span>
                                <span class="stat-label">Earnings</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">24/7</span>
                                <span class="stat-label">Support</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Driver Count Banner -->
    <section style="padding:40px 0 0; background:#2c4766;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div style="background:linear-gradient(135deg,rgba(0,188,212,0.15),rgba(0,188,212,0.05));
                                border:1px solid rgba(0,188,212,0.4); border-radius:20px;
                                padding:28px 36px; display:flex; align-items:center;
                                justify-content:space-between; flex-wrap:wrap; gap:20px;">
                        <div style="display:flex; align-items:center; gap:20px;">
                            <div style="width:65px; height:65px; background:linear-gradient(135deg,#00bcd4,#0097a7);
                                        border-radius:50%; display:flex; align-items:center;
                                        justify-content:center; font-size:1.8rem; flex-shrink:0;">
                                🚗
                            </div>
                            <div>
                                <div style="font-family:'Orbitron',sans-serif; font-size:2.2rem;
                                            font-weight:800; color:#00bcd4; line-height:1;">
                                    <?= number_format($driver_count) ?>
                                </div>
                                <div style="font-family:'Poppins',sans-serif; color:rgba(255,255,255,0.8);
                                            font-size:0.95rem; margin-top:4px;">
                                    Drivers Already Joined!
                                </div>
                            </div>
                        </div>
                        <div style="font-family:'Poppins',sans-serif; color:rgba(255,255,255,0.65);
                                    font-size:0.9rem; max-width:280px; line-height:1.6;">
                            <i class="fas fa-users" style="color:#00bcd4; margin-right:6px;"></i>
                            Join our growing community of drivers and start earning today!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Application Form -->
    <section class="job-form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <?php if (!empty($errors)): ?>
                    <div style="background:rgba(231,76,60,0.15); border:1px solid rgba(231,76,60,0.5);
                                border-radius:14px; padding:20px 28px; margin-bottom:24px;">
                        <div style="color:#e74c3c; font-family:'Poppins',sans-serif;
                                    font-weight:600; margin-bottom:10px; font-size:0.95rem;">
                            <i class="fas fa-exclamation-circle me-2"></i>Please fix the following:
                        </div>
                        <?php foreach ($errors as $err): ?>
                        <div style="color:rgba(255,255,255,0.8); font-family:'Poppins',sans-serif;
                                    font-size:0.88rem; padding:3px 0;">
                            <i class="fas fa-times me-2" style="color:#e74c3c;"></i><?= htmlspecialchars($err) ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <div class="job-form-card">
                        <h2>
                            <i class="fas fa-user-plus me-3"></i>
                            Driver Application Form
                        </h2>
                        <form method="post">
                            <div class="row" style="display: flex; justify-content: center;">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">
                                            <i class="fas fa-user me-2"></i>
                                            Full Name
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">
                                            <i class="fas fa-phone me-2"></i>
                                            Phone Number
                                        </label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">
                                            <i class="fas fa-envelope me-2"></i>
                                            Email Address
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="car">
                                            <i class="fas fa-car me-2"></i>
                                            Car Type
                                        </label>
                                        <input type="text" class="form-control" id="car" name="car" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="license">
                                            <i class="fas fa-id-badge me-2"></i>
                                            License Number
                                        </label>
                                        <input type="text" class="form-control" id="license" name="license" required>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="submit-btn">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Submit Application
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Work With Us Section -->
    <section class="why-work-section">
        <div class="container">
            <h1 class="why-work-title">Why Work With Us?</h1>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-job">
                        <div class="feature-card-content">
                            <h3>
                                <i class="fas fa-clock me-2 text-primary"></i>
                                Flexible Working Hours
                            </h3>
                            <p>Drive on your own schedule and earn whenever you want. Perfect for part-time or full-time income.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-job">
                        <div class="feature-card-content">
                            <h3>
                                <i class="fas fa-dollar-sign me-2 text-success"></i>
                                High Earning Potential
                            </h3>
                            <p>Maximize your earnings with high demand during peak hours and performance-based bonuses.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card-job">
                        <div class="feature-card-content">
                            <h3>
                                <i class="fas fa-headset me-2 text-info"></i>
                                24/7 Support Team
                            </h3>
                            <p>Our dedicated support team is here to assist you anytime, ensuring safe driving experience.</p>
                        </div>
                    </div>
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
<?php endif; ?>
</body>
</html>
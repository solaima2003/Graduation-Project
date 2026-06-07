<?php
include("connection.php");
$id = $_GET['id'];
$query = "SELECT * FROM job WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Driver Details - Uber Service</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <style>
        .edit-hero {
            background: linear-gradient(135deg, rgba(31, 41, 58, 0.95), rgba(44, 71, 102, 0.95));
            min-height: 60vh;
            display: flex;
            align-items: center;
            position: relative;
            margin-top: 80px;
        }

        .edit-form-section {
            padding: 80px 0;
            background: linear-gradient(135deg, rgba(31, 41, 58, 0.95), rgba(44, 71, 102, 0.95));
        }

        .edit-form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            margin-bottom: 40px;
        }

        .edit-form-card h2 {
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
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 188, 212, 0.3);
        }

        .hero-content-edit h1 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            color: white;
            font-size: 3.5rem;
            margin-bottom: 20px;
        }

        .hero-content-edit p {
            font-family: 'Poppins', sans-serif;
            color: rgba(255,255,255,0.9);
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .back-btn {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-family: 'Poppins', sans-serif;
            margin-bottom: 30px;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(108, 117, 125, 0.3);
            color: white;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .hero-content-edit h1 {
                font-size: 2.5rem;
            }
            
            .edit-form-card {
                padding: 30px 20px;
            }
            
            .submit-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top custom-navbar">
        <div class="container">
            <a class="navbar-brand" href="main.html">
                <div class="brand-container">
                    <div class="brand-icon">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <span class="brand-text">Uber</span>
                </div>
            </a>
            
            <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="toggler-line"></span>
                <span class="toggler-line"></span>
                <span class="toggler-line"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="main.php">
                            <i class="fas fa-home nav-icon"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="learn_more.html">
                            <i class="fas fa-info-circle nav-icon"></i>
                            <span>Learn More</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="fas fa-sign-in-alt nav-icon"></i>
                            <span>Login</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my_account.php">
                            <i class="fas fa-user nav-icon"></i>
                            <span>Account</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php">
                            <i class="fas fa-users-cog nav-icon"></i>
                            <span>Admin</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="job.php">
                            <i class="fas fa-car nav-icon"></i>
                            <span>Job</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="book_trip.php">
                            <i class="fas fa-route nav-icon"></i>
                            <span>Book Trip</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link logout-btn" href="logout.php">
                            <i class="fas fa-sign-out-alt nav-icon"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Edit Hero Section -->
    <section class="edit-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content-edit">
                        <h1>
                            <i class="fas fa-user-cog me-3"></i>
                            Edit Driver Details
                        </h1>
                        <p>
                            <i class="fas fa-car pulse-icon me-2"></i>
                            Update driver information and vehicle details
                        </p>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <span class="stat-number">Driver</span>
                                <span class="stat-label">Management</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">Secure</span>
                                <span class="stat-label">Updates</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">Real-time</span>
                                <span class="stat-label">Changes</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Edit Form Section -->
    <section class="edit-form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="edit-form-card">
                        <h2>
                            <i class="fas fa-user-cog me-3"></i>
                            Update Driver Information
                        </h2>
                        
                        <div class="mb-4">
                            <a href="driver_table.php" class="back-btn">
                                <i class="fas fa-arrow-left me-2"></i>
                                Back to Drivers
                            </a>
                        </div>

                        <form method="post">
                            <input type="hidden" name="id" value="<?= $job['id'] ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">
                                            <i class="fas fa-user me-2"></i>
                                            Full Name
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($job['name']) ?>" placeholder="Enter full name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">
                                            <i class="fas fa-phone me-2"></i>
                                            Phone Number
                                        </label>
                                        <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($job['phone']) ?>" placeholder="Enter phone number" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">
                                            <i class="fas fa-envelope me-2"></i>
                                            Email Address
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($job['email']) ?>" placeholder="Enter email address" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="car">
                                            <i class="fas fa-car me-2"></i>
                                            Vehicle Information
                                        </label>
                                        <input type="text" class="form-control" id="car" name="car" value="<?= htmlspecialchars($job['car']) ?>" placeholder="Enter vehicle details" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="license">
                                            <i class="fas fa-id-badge me-2"></i>
                                            License Number
                                        </label>
                                        <input type="text" class="form-control" id="license" name="license" value="<?= htmlspecialchars($job['license']) ?>" placeholder="Enter license number" required>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" name="edit2_data" class="submit-btn">
                                    <i class="fas fa-save me-2"></i>
                                    Update Driver Details
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="custom-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-section">
                        <h5 class="footer-title">About Us</h5>
                        <p class="footer-text">
                            We provide premium transportation services with a focus on comfort and reliability. 
                            Our team is dedicated to ensuring the best experience for every journey.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-section">
                        <h5 class="footer-title">Authors</h5>
                        <p class="footer-text">
                            Solaima Ismander<br>
                            Dana Hassek<br>
                            Yara Nibhan
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-section">
                        <h5 class="footer-title">Contact Us</h5>
                        <p class="footer-text">
                            <a href="mailto:example@email.com" class="footer-link">uber@email.com</a>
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
                            <li><a href="main.php" class="footer-link">Home</a></li>
                            <li><a href="main.php" class="footer-link">Services</a></li>
                            <li><a href="main.php" class="footer-link">About</a></li>
                            <li><a href="main.php" class="footer-link">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="text-center">
                <p class="footer-copyright">&copy; 2024 Uber. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("connection.php");
if (isset($_POST['edit2_data']) && isset($_POST['id'])) {
  if (!empty($_POST['name']) && !empty($_POST['phone']) && !empty($_POST['email']) && !empty($_POST['car']) && !empty($_POST['license'])) {
	$id = $_POST['id'];
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
	$email = trim($_POST['email']);
	$car = trim($_POST['car']);
    $license = trim($_POST['license']);

	$sql = "UPDATE job SET name=?, phone=?, email=?, car=?, license=? WHERE id=?";
	$stmt= $conn->prepare($sql);
	$stmt->execute([$name, $phone, $email, $car, $license, $id]);

    echo "<script> alert('Data successfully updated!')</script>";
  } else echo "<script> alert('Please enter all fields')</script>";
}
?>

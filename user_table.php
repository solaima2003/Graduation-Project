<?php /* Database connection and data fetching */
    include ("connection.php");
    $stmt=$conn->prepare('SELECT * FROM users');
    $stmt->execute();
    $users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vRide — User Management</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <style>
        .users-hero {
            background: linear-gradient(135deg, rgba(31, 41, 58, 0.95), rgba(44, 71, 102, 0.95));
            min-height: 50vh;
            display: flex;
            align-items: center;
            position: relative;
            margin-top: 80px;
        }

        .users-table-section {
            padding: 80px 0;
            background: linear-gradient(135deg, rgba(31, 41, 58, 0.95), rgba(44, 71, 102, 0.95));
        }

        .table-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 40px;
            overflow: hidden;
        }

        .table-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .table-header h2 {
            color: #1f293a;
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .table-header p {
            color: #666;
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
        }

        .users-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .users-table thead {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
        }

        .users-table thead th {
            padding: 20px 15px;
            font-family: 'Orbitron', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            color: white;
            text-align: center;
            border: none;
            letter-spacing: 0.5px;
        }

        .users-table tbody td {
            padding: 20px 15px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            color: #333;
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .users-table tbody tr {
            transition: all 0.3s ease;
        }

        .users-table tbody tr:hover {
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.05), rgba(0, 151, 167, 0.05));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 188, 212, 0.1);
        }

        .users-table tbody tr:last-child td {
            border-bottom: none;
        }

        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin: 0 3px;
            font-family: 'Poppins', sans-serif;
        }

        .delete-btn {
            background: linear-gradient(135deg, #f44336, #d32f2f);
            color: white;
        }

        .delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(244, 67, 54, 0.3);
            color: white;
            text-decoration: none;
        }

        .hero-content-users h1 {
            font-family: 'Orbitron', sans-serif;
            font-weight: 800;
            color: white;
            font-size: 3.5rem;
            margin-bottom: 20px;
        }

        .hero-content-users p {
            font-family: 'Poppins', sans-serif;
            color: rgba(255,255,255,0.9);
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .stats-card {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .stats-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: #00bcd4;
            display: block;
        }

        .stats-label {
            font-family: 'Poppins', sans-serif;
            color: white;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .back-to-admin {
            background: linear-gradient(135deg, #00bcd4, #0097a7);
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

        .back-to-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 188, 212, 0.3);
            color: white;
            text-decoration: none;
        }

        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #00bcd4, #0097a7);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 10px;
        }

        @media (max-width: 768px) {
    .hero-content-users h1 {
        font-size: 2rem;
    }
    
    .hero-content-users p {
        font-size: 1rem;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 10px;
    }
    
    .stat-item {
        margin-bottom: 10px;
    }
    
    .stat-divider {
        display: none;
    }
    
    .table-container {
        padding: 15px;
        margin: 0 10px;
    }
    
    .table-header h2 {
        font-size: 1.8rem;
    }
    
    .users-table {
        font-size: 0.75rem;
    }
    
    .users-table thead th,
    .users-table tbody td {
        padding: 10px 5px;
        font-size: 0.7rem;
    }
    
    .action-btn {
        padding: 4px 8px;
        font-size: 0.65rem;
        margin: 1px;
        display: block;
        width: 100%;
        margin-bottom: 5px;
    }
    
    .user-avatar {
        width: 30px;
        height: 30px;
        font-size: 0.8rem;
        margin-right: 5px;
    }
    
    .back-to-admin {
        width: 100%;
        text-align: center;
        margin-bottom: 20px;
    }
    
    .stats-card {
        margin: 0 15px;
    }
}

@media (max-width: 576px) {
    .users-hero {
        min-height: 40vh;
        padding: 20px 0;
    }
    
    .hero-content-users h1 {
        font-size: 1.5rem;
    }
    
    .table-container {
        padding: 10px;
        margin: 0 5px;
    }
    
    .users-table thead th {
        padding: 8px 3px;
        font-size: 0.6rem;
    }
    
    .users-table tbody td {
        padding: 8px 3px;
        font-size: 0.65rem;
    }
    
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .user-avatar {
        width: 25px;
        height: 25px;
        font-size: 0.7rem;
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

    <!-- Users Hero Section -->
    <section class="users-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content-users">
                        <h1>
                            <i class="fas fa-users me-3"></i>
                            User Management
                        </h1>
                        <p>
                            <i class="fas fa-user-shield pulse-icon me-2"></i>
                            Comprehensive user database and account management system
                        </p>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <span class="stat-number"><?= count($users) ?></span>
                                <span class="stat-label">Total Users</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">Secure</span>
                                <span class="stat-label">Accounts</span>
                            </div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number">Active</span>
                                <span class="stat-label">Management</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="stats-card">
                        <span class="stats-number">
                            <i class="fas fa-users"></i>
                        </span>
                        <div class="stats-label">User Accounts</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Users Table Section -->
    <section class="users-table-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="table-container">
                        <div class="table-header">
                            <h2>
                                <i class="fas fa-table me-3"></i>
                                Users Database
                            </h2>
                            <p>Manage and monitor all registered user accounts in the system</p>
                        </div>

                        <div class="mb-4">
                            <a href="admin.php" class="back-to-admin">
                                <i class="fas fa-arrow-left me-2"></i>
                                Back to Admin Dashboard
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="users-table">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-id-card me-2"></i>ID</th>
                                        <th><i class="fas fa-user me-2"></i>Full Name</th>
                                        <th><i class="fas fa-envelope me-2"></i>Email</th>
                                        <th><i class="fas fa-cogs me-2"></i>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($users) > 0): ?>
                                        <?php foreach($users as $user): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($user['id']) ?></strong></td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-center">
                                                    <div class="user-avatar">
                                                        <?= strtoupper(substr(htmlspecialchars($user['name']), 0, 1)) ?>
                                                    </div>
                                                    <?= htmlspecialchars($user['name']) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="fas fa-envelope me-1 text-muted"></i>
                                                <?= htmlspecialchars($user['email']) ?>
                                            </td>
                                            <td>
                                                <a href="delete_user.php?id=<?= $user['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this user account? This action cannot be undone.')">
                                                    <i class="fas fa-trash me-1"></i>
                                                    Delete
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" style="padding: 40px; text-align: center; color: #666;">
                                                <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                                <br>
                                                <strong>No users found</strong>
                                                <br>
                                                <small>No user accounts are currently available in the database.</small>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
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

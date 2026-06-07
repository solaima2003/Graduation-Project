<?php
// ── Direct mysqli connection (mirrors save.php) ──
$conn = new mysqli("localhost", "root", "", "bee_order");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Fetch all orders newest first
$orders = [];
$result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Quick stats
// order_status: 0 = pending, 1 = inprogress, 2 = completed, 3 = cancelled
$totalOrders    = count($orders);
$pendingOrders  = count(array_filter($orders, function($o) { return (int)($o['order_status'] ?? 0) === 0; }));
$completedOrders = count(array_filter($orders, function($o) { return (int)($o['order_status'] ?? 0) === 2; }));
$totalRevenue   = array_sum(array_column($orders, 'total_price'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Management - vOrder</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Orbitron:wght@400;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main-styles.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
<style>
.delivery-hero{
    background:linear-gradient(135deg,rgba(31,41,58,.95),rgba(44,71,102,.95));
    min-height:50vh;
    display:flex;
    align-items:center;
    position:relative;
    margin-top:80px;
}

.delivery-table-section{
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

.delivery-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.delivery-table thead{
    background:linear-gradient(135deg,#00bcd4,#0097a7);
}

.delivery-table thead th{
    padding:15px 10px;
    font-family:'Orbitron',sans-serif;
    font-size:.75rem;
    font-weight:600;
    text-transform:uppercase;
    color:white;
    text-align:center;
    white-space:nowrap;
}

.delivery-table tbody td{
    padding:14px 10px;
    font-family:'Poppins',sans-serif;
    font-size:.84rem;
    color:#333;
    text-align:center;
    border-bottom:1px solid #f2f2f2;
    vertical-align:middle;
    word-break:break-word;
}

.delivery-table tbody tr{
    transition:.25s;
}

.delivery-table tbody tr:hover{
    background:#f8fdff;
}

.delivery-table tbody tr:last-child td{
    border-bottom:none;
}

/* ACTIONS COLUMN */
.delivery-table th:last-child,
.delivery-table td:last-child{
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

.complete-btn{
    background:linear-gradient(135deg,#43a047,#2e7d32);
    color:white;
}

.complete-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 14px rgba(67,160,71,.35);
    color:white;
    text-decoration:none;
}

.cancel-btn{
    background:linear-gradient(135deg,#ff9800,#f57c00);
    color:white;
}

.cancel-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 14px rgba(255,152,0,.35);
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

/* STATUS */
.status-pending{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#fff8e1,#ffecb3);
    color:#f57c00;
    border:1px solid rgba(255,152,0,.2);
    padding:7px 14px;
    border-radius:30px;
    font-size:.78rem;
    font-weight:600;
    min-width:95px;
    white-space:nowrap;
    box-shadow:0 3px 10px rgba(255,152,0,.08);
}

.status-completed{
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

.status-cancelled{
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

.status-inprogress{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#e3f2fd,#bbdefb);
    color:#1976d2;
    border:1px solid rgba(25,118,210,.2);
    padding:7px 14px;
    border-radius:30px;
    font-size:.78rem;
    font-weight:600;
    min-width:95px;
    white-space:nowrap;
    box-shadow:0 3px 10px rgba(25,118,210,.08);
}

/* Order code badge */
.order-code{
    background:rgba(0,188,212,.12);
    color:#0097a7;
    border:1px solid rgba(0,188,212,.25);
    padding:5px 12px;
    border-radius:20px;
    font-size:.74rem;
    font-weight:600;
    font-family:monospace;
}

/* Hero */
.hero-content-delivery h1{
    font-family:'Orbitron',sans-serif;
    font-weight:800;
    color:white;
    font-size:3rem;
    margin-bottom:20px;
}

.hero-content-delivery p{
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

/* Order items preview */
.order-items-preview{
    max-width:200px;
    font-size:.75rem;
    color:#666;
    text-align:left;
}

/* MOBILE */
@media(max-width:768px){

.table-container{
    padding:15px;
}

.delivery-table{
    min-width:1100px;
}

.delivery-table thead th,
.delivery-table tbody td{
    padding:8px 5px;
    font-size:.68rem;
}

.action-btn{
    padding:6px 10px;
    font-size:.68rem;
}

.status-pending,
.status-completed,
.status-cancelled,
.status-inprogress{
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

    <section class="delivery-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content-delivery">
                        <h1><i class="fas fa-motorcycle me-3"></i>Delivery Management</h1>
                        <p><i class="fas fa-box pulse-icon me-2"></i>Track and manage all delivery orders</p>
                        <div class="hero-stats">
                            <div class="stat-item"><span class="stat-number"><?= $totalOrders ?></span><span class="stat-label">Total Orders</span></div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item"><span class="stat-number"><?= $pendingOrders ?></span><span class="stat-label">Pending</span></div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item"><span class="stat-number"><?= $completedOrders ?></span><span class="stat-label">Completed</span></div>
                            <div class="stat-divider">•</div>
                            <div class="stat-item">
                                <span class="stat-number"><?= number_format($totalRevenue) ?></span>
                                <span class="stat-label">Total Revenue (S.P)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4"><div class="stats-card"><span class="stats-number"><i class="fas fa-motorcycle"></i></span><div class="stats-label">Order Records</div></div></div>
            </div>
        </div>
    </section>

    <section class="delivery-table-section">
        <div class="container">
            <div class="table-container">
                <div class="table-header">
                    <h2><i class="fas fa-clipboard-list me-3"></i>Orders Database</h2>
                    <p>All delivery orders from vOrder platform</p>
                </div>
                <div class="mb-4">
                    <a href="admin.php" class="back-to-admin"><i class="fas fa-arrow-left me-2"></i>Back to Admin Dashboard</a>
                </div>
                <div class="table-responsive">
                    <table class="delivery-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag me-1"></i>Code</th>
                                <th><i class="fas fa-user me-1"></i>Customer</th>
                                <th><i class="fas fa-phone me-1"></i>Phone</th>
                                <th><i class="fas fa-motorcycle me-1"></i>Driver</th>
                                <th><i class="fas fa-shopping-cart me-1"></i>Items</th>
                                <th><i class="fas fa-coins me-1"></i>Total</th>
                                <th><i class="fas fa-map-marker-alt me-1"></i>Location</th>
                                <th><i class="fas fa-clock me-1"></i>Date</th>
                                <th><i class="fas fa-toggle-on me-1"></i>Status</th>
                                <th><i class="fas fa-cogs me-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(count($orders) > 0): ?>
                            <?php foreach($orders as $o):
                                // order_status: 0 = pending, 1 = inprogress, 2 = completed, 3 = cancelled
                                $statusCode = (int)($o['order_status'] ?? 0);
                                $statusMap = [0 => 'pending', 1 => 'inprogress', 2 => 'completed', 3 => 'cancelled'];
                                $status = $statusMap[$statusCode] ?? 'pending';
                                $statusClass = 'status-' . $status;
                                $statusLabel = ucfirst($status);
                                
                                // Parse order items from order_content (JSON)
                                $items = json_decode($o['order_content'] ?? '[]', true);
                                $itemsPreview = '';
                                if(is_array($items)) {
                                    $itemNames = array_map(function($i) { return $i['name'] ?? $i['n'] ?? ''; }, $items);
                                    $itemsPreview = implode(', ', array_slice($itemNames, 0, 3));
                                    if(count($itemNames) > 3) $itemsPreview .= '...';
                                }
                            ?>
                            <tr>
                                <td><span class="order-code"><?= htmlspecialchars($o['delivery_code'] ?? $o['id']) ?></span></td>
                                <td><strong><?= htmlspecialchars($o['customer_name'] ?? '—') ?></strong></td>
                                <td style="font-size:0.82rem;"><?= htmlspecialchars($o['phone_number'] ?? '—') ?></td>
                                <td>
                                    <?php if(!empty($o['driver_name'])): ?>
                                        <strong style="color:#00897b;"><?= htmlspecialchars($o['driver_name']) ?></strong>
                                    <?php else: ?>
                                        <span style="color:#999;">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="order-items-preview" title="<?= htmlspecialchars($itemsPreview) ?>">
                                        <?= htmlspecialchars($itemsPreview) ?: '—' ?>
                                    </div>
                                </td>
                                <td>
                                    <strong style="color:#00bcd4;"><?= number_format($o['total_price'] ?? 0) ?></strong>
                                    <div style="font-size:0.7rem;color:#aaa;">S.P</div>
                                </td>
                                <td style="font-size:0.75rem;">
                                    <?php if(!empty($o['latitude']) && !empty($o['longitude'])): ?>
                                        <a href="https://www.google.com/maps?q=<?= $o['latitude'] ?>,<?= $o['longitude'] ?>" target="_blank" style="color:#00bcd4;">
                                            <i class="fas fa-external-link-alt me-1"></i>View
                                        </a>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                                <td style="font-size:0.75rem;"><?= date('M j, Y H:i', strtotime($o['order_date'] ?? 'now')) ?></td>
                                <td>
                                    <span class="<?= $statusClass ?>">
                                        <?php 
                                        $icons = ['pending' => '', 'inprogress' => '', 'completed' => '', 'cancelled' => ''];
                                        echo $statusLabel;
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($statusCode === 0): ?>
                                        <a href="update_order_status.php?id=<?= $o['id'] ?>&status=1"
                                           class="action-btn complete-btn"
                                           onclick="return confirm('Mark as In Progress?')">
                                            <i class="fas fa-play me-1"></i>Start
                                        </a>
                                    <?php elseif($statusCode === 1): ?>
                                        <a href="update_order_status.php?id=<?= $o['id'] ?>&status=2"
                                           class="action-btn complete-btn"
                                           onclick="return confirm('Mark as Completed?')">
                                            <i class="fas fa-check me-1"></i>Complete
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if($statusCode !== 2 && $statusCode !== 3): ?>
                                        <a href="update_order_status.php?id=<?= $o['id'] ?>&status=3"
                                           class="action-btn cancel-btn"
                                           onclick="return confirm('Cancel this order?')">
                                            <i class="fas fa-times me-1"></i>Cancel
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="delete_order.php?id=<?= $o['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Delete this order permanently?')">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="10" style="padding:40px;text-align:center;color:#666;">
                                <i class="fas fa-box-open fa-3x mb-3 text-muted"></i><br>
                                <strong>No delivery orders yet</strong><br>
                                <small>Orders from <a href="index.php" style="color:#00bcd4;">vOrder delivery app</a> will appear here</small>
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
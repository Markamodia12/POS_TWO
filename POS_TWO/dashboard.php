<?php
session_start();
require_once 'config/db_connection.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];


$today = date('Y-m-d');



$orders_today_query = "SELECT COUNT(*) as total FROM orders WHERE DATE(date_added) = ?";
$stmt = $conn->prepare($orders_today_query);
$stmt->execute([$today]);
$orders_today = $stmt->fetch(PDO::FETCH_ASSOC)['total'];


$sales_today_query = "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE DATE(date_added) = ?";
$stmt = $conn->prepare($sales_today_query);
$stmt->execute([$today]);
$sales_today = $stmt->fetch(PDO::FETCH_ASSOC)['total'];


$products_query = "SELECT COUNT(*) as total FROM products";
$stmt = $conn->prepare($products_query);
$stmt->execute();
$total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total'];


$total_orders_query = "SELECT COUNT(*) as total FROM orders";
$stmt = $conn->prepare($total_orders_query);
$stmt->execute();
$total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];


$total_sales_query = "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders";
$stmt = $conn->prepare($total_sales_query);
$stmt->execute();
$total_sales = $stmt->fetch(PDO::FETCH_ASSOC)['total'];


$total_users = 0;
if ($role == 'super_admin') {
    $users_query = "SELECT COUNT(*) as total FROM users";
    $stmt = $conn->prepare($users_query);
    $stmt->execute();
    $total_users = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}


$my_orders_today = 0;
$my_sales_today = 0;
if ($role == 'admin') {
    $my_orders_query = "SELECT COUNT(*) as total FROM orders WHERE cashier_id = ? AND DATE(date_added) = ?";
    $stmt = $conn->prepare($my_orders_query);
    $stmt->execute([$user_id, $today]);
    $my_orders_today = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $my_sales_query = "SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE cashier_id = ? AND DATE(date_added) = ?";
    $stmt = $conn->prepare($my_sales_query);
    $stmt->execute([$user_id, $today]);
    $my_sales_today = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
}


$recent_orders_query = "SELECT o.*, u.username as cashier_name FROM orders o 
                        LEFT JOIN users u ON o.cashier_id = u.id 
                        ORDER BY o.date_added DESC LIMIT 5";
$recent_orders = $conn->query($recent_orders_query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ETIVAC ROADHOUSE POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5e6d3 0%, #fff8dc 100%);
            color: #2b1a12;
            line-height: 1.6;
        }
        .navbar {
            background: linear-gradient(180deg, #3e2723 0%, #2b1a12 100%);
            border-bottom: 3px solid #8b4513;
            padding: 0 2rem;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        .navbar-brand {
            font-family: 'Roboto Slab', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: #d4a574;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .navbar-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            display: block;
        }
        .navbar-nav {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            color: #d4a574;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.2s;
        }
        .nav-link:hover {
            background: rgba(212, 165, 116, 0.1);
            color: #fff8dc;
        }
        .nav-link.active {
            background: rgba(212, 165, 116, 0.2);
            color: #fff8dc;
        }
        .nav-link svg {
            width: 18px;
            height: 18px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        .dashboard-header {
            margin-bottom: 2rem;
        }
        .dashboard-title {
            font-family: 'Roboto Slab', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #8b4513;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .dashboard-subtitle {
            color: #6b4423;
            font-size: 1.125rem;
            font-weight: 500;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .kpi-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 1.5rem;
            border: 2px solid #d4a574;
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.15);
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
        }
        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #d4a574, #b8864a, #d4a574);
        }
        .kpi-card:hover {
            box-shadow: 0 6px 20px rgba(107, 68, 35, 0.25);
            transform: translateY(-2px);
        }
        .kpi-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .kpi-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #6b4423;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5e6d3 0%, #fff8dc 100%);
            border: 2px solid #d4a574;
        }
        .kpi-value {
            font-family: 'Roboto Slab', serif;
            font-size: 2.25rem;
            font-weight: 700;
            color: #2b1a12;
        }
        .kpi-value.currency {
            color: #8b4513;
        }
        .section-title {
            font-family: 'Roboto Slab', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #8b4513;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .action-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 2rem;
            border: 2px solid #d4a574;
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.15);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
            overflow: hidden;
        }
        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #d4a574, #b8864a, #d4a574);
        }
        .action-card:hover {
            box-shadow: 0 6px 20px rgba(107, 68, 35, 0.25);
            transform: translateY(-2px);
            border-color: #b8864a;
        }
        .action-card-icon {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f5e6d3 0%, #fff8dc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            border: 2px solid #d4a574;
        }
        .action-card-title {
            font-family: 'Roboto Slab', serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: #8b4513;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        .action-card-desc {
            font-size: 0.875rem;
            color: #6b4423;
        }
        .recent-orders {
            background: #ffffff;
            border-radius: 12px;
            padding: 1.5rem;
            border: 2px solid #d4a574;
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.15);
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th {
            text-align: left;
            padding: 0.875rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: #6b4423;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #d4a574;
            background: linear-gradient(135deg, #f5e6d3 0%, #fff8dc 100%);
        }
        .table td {
            padding: 1rem 0.875rem;
            border-bottom: 1px solid #f5e6d3;
            font-size: 0.875rem;
            color: #2b1a12;
        }
        .table tbody tr:hover {
            background: #f5e6d3;
        }
        @media (max-width: 768px) {
            .kpi-grid, .action-grid {
                grid-template-columns: 1fr;
            }
            .navbar {
                padding: 0 1rem;
            }
            .container {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <img src="logo.png" alt="ETIVAC ROADHOUSE Logo" class="navbar-logo" onerror="this.style.display='none'">
            <span>ETIVAC ROADHOUSE</span>
        </div>
        <div class="navbar-nav">
            <?php if ($role == 'super_admin'): ?>
                <a href="dashboard.php" class="nav-link active">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="admin_dashboard.php" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    POS
                </a>
                <a href="superadmin_dashboard.php" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    User Management
                </a>
            <?php else: ?>
                <a href="dashboard.php" class="nav-link active">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="admin_dashboard.php" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    POS
                </a>
            <?php endif; ?>
            <a href="products.php" class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Products
            </a>
            <a href="reports.php" class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Reports
            </a>
            <a href="logout.php" class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard</h1>
            <p class="dashboard-subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>!</p>
        </div>

        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">Total Orders Today</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="28" height="28"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
                <div class="kpi-value"><?php echo $role == 'admin' ? $my_orders_today : $orders_today; ?></div>
            </div>

            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">Sales Today (₱)</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="28" height="28"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="kpi-value currency">₱<?php echo number_format($role == 'admin' ? $my_sales_today : $sales_today, 2); ?></div>
            </div>

            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">Total Products</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="28" height="28"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                </div>
                <div class="kpi-value"><?php echo $total_products; ?></div>
            </div>

            <?php if ($role == 'super_admin'): ?>
                <div class="kpi-card">
                    <div class="kpi-header">
                        <span class="kpi-label">Total Users</span>
                        <div class="kpi-icon">
                            <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="28" height="28"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>
                    <div class="kpi-value"><?php echo $total_users; ?></div>
                </div>
            <?php endif; ?>

            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">Total Orders (All Time)</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="28" height="28"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                </div>
                <div class="kpi-value"><?php echo $total_orders; ?></div>
            </div>

            <div class="kpi-card">
                <div class="kpi-header">
                    <span class="kpi-label">Total Sales (All Time)</span>
                    <div class="kpi-icon">
                        <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="28" height="28"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="kpi-value currency">₱<?php echo number_format($total_sales, 2); ?></div>
            </div>
        </div>

        <h2 class="section-title">Quick Actions</h2>
        <div class="action-grid">
            <a href="admin_dashboard.php" class="action-card">
                <div class="action-card-icon">
                    <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="32" height="32"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div class="action-card-title">Point of Sale</div>
                <div class="action-card-desc">Process orders and manage transactions</div>
            </a>

            <a href="products.php" class="action-card">
                <div class="action-card-icon">
                    <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="32" height="32"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
                <div class="action-card-title">Products</div>
                <div class="action-card-desc">Manage menu items and inventory</div>
            </a>

            <a href="reports.php" class="action-card">
                <div class="action-card-icon">
                    <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="32" height="32"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <div class="action-card-title">Reports</div>
                <div class="action-card-desc">View transaction history and analytics</div>
            </a>

            <?php if ($role == 'super_admin'): ?>
                <a href="superadmin_dashboard.php" class="action-card">
                    <div class="action-card-icon">
                        <svg fill="none" stroke="#8b4513" viewBox="0 0 24 24" width="32" height="32"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div class="action-card-title">Users</div>
                    <div class="action-card-desc">Manage admins and user accounts</div>
                </a>
            <?php endif; ?>
        </div>

        <h2 class="section-title">Recent Orders</h2>
        <div class="recent-orders">
            <?php if (count($recent_orders) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Total Amount</th>
                            <th>Cashier</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                <td><strong>₱<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['cashier_name']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['date_added'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="color: #6b4423; text-align: center; padding: 2rem;">No orders yet</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php
session_start();
require_once 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$date_start = $_GET['date_start'] ?? date('Y-m-01');
$date_end = $_GET['date_end'] ?? date('Y-m-d');

$orders_query = "SELECT o.*, u.username as cashier_name FROM orders o 
                 LEFT JOIN users u ON o.cashier_id = u.id 
                 WHERE DATE(o.date_added) BETWEEN ? AND ?
                 ORDER BY o.date_added DESC";
$stmt = $conn->prepare($orders_query);
$stmt->execute([$date_start, $date_end]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_query = "SELECT SUM(total_amount) as total FROM orders 
                WHERE DATE(date_added) BETWEEN ? AND ?";
$stmt = $conn->prepare($total_query);
$stmt->execute([$date_start, $date_end]);
$total_result = $stmt->fetch(PDO::FETCH_ASSOC);
$grand_total = $total_result['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Reports - ETIVAC ROADHOUSE</title>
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
        .page-header {
            margin-bottom: 2rem;
        }
        .page-title {
            font-family: 'Roboto Slab', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #8b4513;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .page-subtitle {
            color: #6b4423;
            font-size: 1.125rem;
            font-weight: 500;
        }
        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 2rem;
            border: 2px solid #d4a574;
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.15);
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #d4a574, #b8864a, #d4a574);
        }
        .filter-section {
            display: grid;
            grid-template-columns: 1fr 1fr auto auto;
            gap: 1rem;
            align-items: end;
        }
        .form-group {
            margin-bottom: 0;
        }
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #6b4423;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #d4a574;
            border-radius: 8px;
            font-size: 0.875rem;
            color: #2b1a12;
            transition: all 0.2s;
            font-family: inherit;
            background: #fff8dc;
        }
        .form-input:focus {
            outline: none;
            border-color: #8b4513;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
            background: #ffffff;
        }
        .btn {
            padding: 0.875rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Roboto Slab', serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 2px 8px rgba(107, 68, 35, 0.2);
        }
        .btn-primary {
            background: linear-gradient(135deg, #8b4513 0%, #6b4423 100%);
            color: #ffffff;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #6b4423 0%, #5a3416 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.3);
        }
        .btn-success {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            transform: translateY(-1px);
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
        .table tfoot {
            background: linear-gradient(135deg, #f5e6d3 0%, #fff8dc 100%);
            font-weight: 700;
        }
        .table tfoot td {
            padding: 1.25rem 0.875rem;
            font-family: 'Roboto Slab', serif;
            font-size: 1.125rem;
            color: #8b4513;
            border-top: 2px solid #b8864a;
        }
        @media (max-width: 768px) {
            .filter-section {
                grid-template-columns: 1fr;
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
            <a href="dashboard.php" class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>
            <a href="admin_dashboard.php" class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                POS
            </a>
            <?php if ($_SESSION['role'] == 'super_admin'): ?>
                <a href="superadmin_dashboard.php" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Users
                </a>
            <?php endif; ?>
            <a href="products.php" class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Products
            </a>
            <a href="reports.php" class="nav-link active">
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
        <div class="page-header">
            <h1 class="page-title">Transaction Reports</h1>
            <p class="page-subtitle">View and filter transaction history</p>
        </div>

        <div class="card">
            <form method="GET" action="">
                <div class="filter-section">
                    <div class="form-group">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="date_start" class="form-input" value="<?php echo htmlspecialchars($date_start); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">End Date</label>
                        <input type="date" name="date_end" class="form-input" value="<?php echo htmlspecialchars($date_end); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                    <div class="form-group">
                        <label class="form-label">&nbsp;</label>
                        <a href="generate_pdf.php?date_start=<?php echo urlencode($date_start); ?>&date_end=<?php echo urlencode($date_end); ?>" target="_blank" class="btn btn-success">Generate PDF</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Total Amount (₱)</th>
                        <th>Cashier</th>
                        <th>Date Added</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                <td><strong>₱<?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['cashier_name']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['date_added'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 2rem; color: #6b4423;">No orders found for the selected date range</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right;">TOTAL:</td>
                        <td><strong>₱<?php echo number_format($grand_total, 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
</html>

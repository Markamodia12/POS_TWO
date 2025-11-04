<?php
session_start();
require_once 'config/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $image_path = $_POST['image_path'] ?? '';
    
    if (!empty($name) && $price > 0) {
        try {
            $stmt = $conn->prepare("INSERT INTO products (name, price, image_path, added_by) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $price, $image_path, $_SESSION['user_id']]);
            $message = 'Product added successfully!';
        } catch(PDOException $e) {
            $error = 'Error adding product: ' . $e->getMessage();
        }
    } else {
        $error = 'Please fill all fields correctly!';
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $product_id = $_POST['product_id'] ?? 0;
    try {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $message = 'Product deleted successfully!';
    } catch(PDOException $e) {
        $error = 'Error deleting product: ' . $e->getMessage();
    }
}

$products_query = "SELECT p.*, u.username as added_by_username FROM products p 
                   LEFT JOIN users u ON p.added_by = u.id 
                   ORDER BY p.date_added DESC";
$products = $conn->query($products_query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management - ETIVAC ROADHOUSE</title>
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
        .message {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            border: 2px solid;
        }
        .message.success {
            background: #d1fae5;
            color: #065f46;
            border-color: #6ee7b7;
        }
        .message.error {
            background: #fee;
            color: #c53030;
            border-color: #fc8181;
        }
        .content-grid {
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 2rem;
        }
        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 2rem;
            border: 2px solid #d4a574;
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.15);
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
        .card-title {
            font-family: 'Roboto Slab', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #8b4513;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }
        .form-group {
            margin-bottom: 1.5rem;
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
        .btn-danger {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: #ffffff;
        }
        .btn-danger:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            transform: translateY(-1px);
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .product-card {
            background: #ffffff;
            border: 2px solid #d4a574;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.15);
            position: relative;
        }
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #d4a574, #b8864a, #d4a574);
            z-index: 1;
        }
        .product-card:hover {
            box-shadow: 0 6px 20px rgba(107, 68, 35, 0.25);
            transform: translateY(-2px);
            border-color: #b8864a;
        }
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f5e6d3;
        }
        .product-card-content {
            padding: 1.25rem;
        }
        .product-card-name {
            font-size: 1rem;
            font-weight: 600;
            color: #2b1a12;
            margin-bottom: 0.5rem;
        }
        .product-card-price {
            font-family: 'Roboto Slab', serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: #8b4513;
            margin-bottom: 0.75rem;
        }
        .product-card-meta {
            font-size: 0.75rem;
            color: #6b4423;
            margin-bottom: 1rem;
        }
        .product-card-actions {
            display: flex;
            gap: 0.5rem;
        }
        .delete-form {
            display: inline;
        }
        @media (max-width: 1024px) {
            .content-grid {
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
            <a href="products.php" class="nav-link active">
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
        <div class="page-header">
            <h1 class="page-title">Products Management</h1>
            <p class="page-subtitle">Add and manage menu items</p>
        </div>

        <?php if ($message): ?>
            <div class="message success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="message error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="content-grid">
            <div class="card">
                <h2 class="card-title">Add New Product</h2>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add">
                    <div class="form-group">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-input" required placeholder="Enter product name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Price (₱)</label>
                        <input type="number" name="price" step="0.01" min="0" class="form-input" required placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image_path" class="form-input" required placeholder="https://example.com/image.jpg">
                    </div>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </form>
            </div>

            <div>
                <h2 class="card-title" style="margin-bottom: 1.5rem;">All Products</h2>
                <?php if (count($products) > 0): ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='https://via.placeholder.com/250x200?text=No+Image'">
                                <div class="product-card-content">
                                    <div class="product-card-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                    <div class="product-card-price">₱<?php echo number_format($product['price'], 2); ?></div>
                                    <div class="product-card-meta">
                                        Added by: <?php echo htmlspecialchars($product['added_by_username']); ?><br>
                                        <?php echo date('M d, Y', strtotime($product['date_added'])); ?>
                                    </div>
                                    <div class="product-card-actions">
                                        <form method="POST" action="" class="delete-form" onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <p style="color: #6b4423; text-align: center; padding: 2rem;">No products yet. Add your first product!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

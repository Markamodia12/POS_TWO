<?php
session_start();
require_once 'config/db_connection.php';


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'super_admin')) {
    header('Location: login.php');
    exit;
}


$products_query = "SELECT * FROM products ORDER BY date_added DESC";
$products = $conn->query($products_query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Terminal - ETIVAC ROADHOUSE</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;700;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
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
            overflow: hidden;
            height: 100vh;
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
        .pos-container {
            display: grid;
            grid-template-columns: 1fr 420px;
            height: calc(100vh - 70px);
            background: transparent;
        }
        .products-section {
            background: #ffffff;
            padding: 1.5rem;
            overflow-y: auto;
            border-right: 3px solid #8b4513;
        }
        .section-header {
            margin-bottom: 1.5rem;
        }
        .section-title {
            font-family: 'Roboto Slab', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #8b4513;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .section-subtitle {
            font-size: 0.875rem;
            color: #6b4423;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }
        .product-card {
            background: #ffffff;
            border: 2px solid #d4a574;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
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
            height: 160px;
            object-fit: cover;
            background: #f5e6d3;
        }
        .product-card-content {
            padding: 1rem;
        }
        .product-card-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: #2b1a12;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        .product-card-price {
            font-family: 'Roboto Slab', serif;
            font-size: 1.125rem;
            font-weight: 700;
            color: #8b4513;
            margin-bottom: 0.75rem;
        }
        .add-btn {
            width: 100%;
            padding: 0.625rem;
            background: linear-gradient(135deg, #8b4513 0%, #6b4423 100%);
            color: #ffffff;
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
        .add-btn:hover {
            background: linear-gradient(135deg, #6b4423 0%, #5a3416 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.3);
        }
        .add-btn:active {
            transform: translateY(0);
        }
        .cart-section {
            background: #ffffff;
            padding: 1.5rem;
            overflow-y: auto;
            border-left: 3px solid #8b4513;
            display: flex;
            flex-direction: column;
        }
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #d4a574;
        }
        .cart-title {
            font-family: 'Roboto Slab', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #8b4513;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .clear-cart-btn {
            padding: 0.5rem 1rem;
            background: #fee;
            color: #c53030;
            border: 2px solid #fc8181;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            text-transform: uppercase;
        }
        .clear-cart-btn:hover {
            background: #fc8181;
            color: #ffffff;
        }
        .cart-items {
            flex: 1;
            margin-bottom: 1.5rem;
            min-height: 200px;
        }
        .cart-item {
            background: linear-gradient(135deg, #f5e6d3 0%, #fff8dc 100%);
            padding: 1rem;
            margin-bottom: 0.75rem;
            border-radius: 8px;
            border: 2px solid #d4a574;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-item-info {
            flex: 1;
        }
        .cart-item-name {
            font-weight: 600;
            color: #2b1a12;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }
        .cart-item-details {
            font-size: 0.75rem;
            color: #6b4423;
        }
        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .qty-btn {
            width: 32px;
            height: 32px;
            border: 2px solid #d4a574;
            background: #ffffff;
            color: #8b4513;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .qty-btn:hover {
            background: #f5e6d3;
            border-color: #b8864a;
        }
        .qty-display {
            font-weight: 700;
            font-size: 0.875rem;
            min-width: 24px;
            text-align: center;
            color: #2b1a12;
        }
        .remove-btn {
            padding: 0.5rem 0.75rem;
            background: #fee;
            color: #c53030;
            border: 2px solid #fc8181;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            text-transform: uppercase;
        }
        .remove-btn:hover {
            background: #fc8181;
            color: #ffffff;
        }
        .cart-summary {
            background: linear-gradient(135deg, #f5e6d3 0%, #fff8dc 100%);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 2px solid #d4a574;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
            color: #6b4423;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            padding-top: 1rem;
            border-top: 2px solid #b8864a;
            font-family: 'Roboto Slab', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #8b4513;
            text-transform: uppercase;
        }
        .process-order-btn {
            width: 100%;
            padding: 1.125rem;
            background: linear-gradient(135deg, #8b4513 0%, #6b4423 100%);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1.125rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Roboto Slab', serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.3);
        }
        .process-order-btn:hover {
            background: linear-gradient(135deg, #6b4423 0%, #5a3416 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(107, 68, 35, 0.4);
        }
        .process-order-btn:active {
            transform: translateY(0);
        }
        .process-order-btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
            transform: none;
        }
        .empty-cart {
            text-align: center;
            color: #6b4423;
            padding: 3rem 1rem;
            font-size: 0.875rem;
        }
        .success-message {
            position: fixed;
            top: 90px;
            right: 2rem;
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            display: none;
            font-weight: 700;
            font-size: 0.875rem;
            animation: slideInRight 0.3s ease-out;
            border: 2px solid #6ee7b7;
        }
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @media (max-width: 1024px) {
            .pos-container {
                grid-template-columns: 1fr;
                grid-template-rows: 1fr 400px;
            }
            .cart-section {
                border-left: none;
                border-top: 3px solid #8b4513;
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
            <a href="admin_dashboard.php" class="nav-link active">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                POS
            </a>
            <a href="products.php" class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Products
            </a>
            <a href="reports.php" class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Reports
            </a>
            <?php if ($_SESSION['role'] == 'super_admin'): ?>
                <a href="superadmin_dashboard.php" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Users
                </a>
            <?php endif; ?>
            <a href="logout.php" class="nav-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout
            </a>
        </div>
    </nav>

    <div class="pos-container">
        <div class="products-section">
            <div class="section-header">
                <h1 class="section-title">Available Products</h1>
                <p class="section-subtitle">Select items to add to cart</p>
            </div>
            <div class="products-grid" id="products-container">
                <?php if (count($products) > 0): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-card" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars(addslashes($product['name'])); ?>', <?php echo $product['price']; ?>)">
                            <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='https://via.placeholder.com/200x160?text=No+Image'">
                            <div class="product-card-content">
                                <div class="product-card-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="product-card-price">₱<?php echo number_format($product['price'], 2); ?></div>
                                <button type="button" class="add-btn" onclick="event.stopPropagation(); addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars(addslashes($product['name'])); ?>', <?php echo $product['price']; ?>)">Add to Cart</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 3rem; color: #6b4423;">
                        <p style="margin-bottom: 1rem;">No products available. Please add products first.</p>
                        <a href="products.php" style="color: #8b4513; text-decoration: none; font-weight: 700;">Go to Products Management →</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="cart-section">
            <div class="cart-header">
                <h2 class="cart-title">Order Cart</h2>
                <button type="button" class="clear-cart-btn" onclick="clearCart()">Clear</button>
            </div>
            
            <div class="cart-items" id="cart-items">
                <div class="empty-cart">Cart is empty</div>
            </div>

            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="subtotal">₱0.00</span>
                </div>
                <div class="summary-total">
                    <span>TOTAL:</span>
                    <span id="cart-total">₱0.00</span>
                </div>
            </div>

            <button type="button" class="process-order-btn" id="process-btn" onclick="processOrder()" disabled>PROCESS ORDER</button>
        </div>
    </div>

    <div class="success-message" id="success-message"></div>

    <script>
        let cart = [];

        function addToCart(productId, productName, price) {
            const existingItem = cart.find(item => item.id === productId);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({id: productId, name: productName, price: parseFloat(price), quantity: 1});
            }
            updateCartDisplay();
        }

        function updateCartDisplay() {
            const cartContainer = document.getElementById('cart-items');
            const totalElement = document.getElementById('cart-total');
            const subtotalElement = document.getElementById('subtotal');
            const processBtn = document.getElementById('process-btn');

            if (cart.length === 0) {
                cartContainer.innerHTML = '<div class="empty-cart">Cart is empty</div>';
                totalElement.textContent = '₱0.00';
                subtotalElement.textContent = '₱0.00';
                processBtn.disabled = true;
                return;
            }

            let html = '';
            let total = 0;

            cart.forEach((item, index) => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                html += `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-details">₱${item.price.toFixed(2)} × ${item.quantity}</div>
                        </div>
                        <div class="cart-item-controls">
                            <button type="button" class="qty-btn" onclick="updateQuantity(${index}, -1)">−</button>
                            <span class="qty-display">${item.quantity}</span>
                            <button type="button" class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
                            <button type="button" class="remove-btn" onclick="removeFromCart(${index})">×</button>
                        </div>
                    </div>
                `;
            });

            cartContainer.innerHTML = html;
            totalElement.textContent = '₱' + total.toFixed(2);
            subtotalElement.textContent = '₱' + total.toFixed(2);
            processBtn.disabled = false;
        }

        function updateQuantity(index, change) {
            cart[index].quantity += change;
            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }
            updateCartDisplay();
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCartDisplay();
        }

        function clearCart() {
            if (cart.length === 0) return;
            if (confirm('Clear all items from cart?')) {
                cart = [];
                updateCartDisplay();
            }
        }

        function processOrder() {
            if (cart.length === 0) {
                alert('Cart is empty!');
                return;
            }

            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            if (total <= 0) {
                alert('Invalid total amount!');
                return;
            }

            const processBtn = document.getElementById('process-btn');
            processBtn.disabled = true;
            processBtn.textContent = 'PROCESSING...';

            $.ajax({
                url: 'api/process_order.php',
                method: 'POST',
                dataType: 'json',
                data: {
                    items: JSON.stringify(cart),
                    total: total
                },
                success: function(result) {
                    if (result && result.success) {
                        showSuccess('Order processed! Order #: ' + result.order_number);
                        cart = [];
                        updateCartDisplay();
                    } else {
                        const message = result && result.message ? result.message : 'Unexpected response from server';
                        alert('Error: ' + message);
                        processBtn.disabled = false;
                        processBtn.textContent = 'PROCESS ORDER';
                    }
                },
                error: function(xhr, status, error) {
                    const serverMsg = xhr && xhr.responseText ? ('\nServer said: ' + xhr.responseText) : '';
                    alert('Error processing order! ' + error + serverMsg);
                    processBtn.disabled = false;
                    processBtn.textContent = 'PROCESS ORDER';
                }
            });
        }

        function showSuccess(message) {
            const msgDiv = document.getElementById('success-message');
            msgDiv.textContent = message;
            msgDiv.style.display = 'block';
            setTimeout(() => {
                msgDiv.style.display = 'none';
            }, 3000);
        }
    </script>
</body>
</html>

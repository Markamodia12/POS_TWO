<?php
require_once 'config/db_connection.php';

$products_query = "SELECT * FROM products ORDER BY date_added DESC";
$products = $conn->query($products_query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>ETIVAC ROADHOUSE Menu</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Roboto&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <style>
  body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      background: linear-gradient(135deg, #2b1a12 0%, #1a0f0a 100%);
      background-image: 
        url('https://images.unsplash.com/photo-1601050690597-df0568f70950?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'),
        linear-gradient(135deg, rgba(43, 26, 18, 0.95) 0%, rgba(26, 15, 10, 0.95) 100%);
      background-blend-mode: overlay;
      background-size: cover;
      background-attachment: fixed;
      background-position: center;
      color: #fff;
      min-height: 100vh;
    }

    header {
      text-align: center;
      padding: 2rem 1.5rem;
      background: linear-gradient(180deg, rgba(43, 26, 18, 0.98) 0%, rgba(30, 18, 12, 0.98) 100%);
      box-shadow: 0 4px 20px rgba(0,0,0,0.6);
      border-bottom: 3px solid #ffcc00;
      position: relative;
    }

    header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #ffcc00, #ffaa00, #ffcc00);
    }

    header h1 {
      font-family: 'Anton', sans-serif;
      font-size: 3rem;
      color: #ffcc00;
      letter-spacing: 3px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
      margin: 0;
    }

    .menu-container {
      display: flex;
    }

    .menu-section {
      width: calc(100% - 320px);
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
      padding: 2rem;
    }

    .item {
      background: linear-gradient(145deg, rgba(43, 26, 18, 0.95) 0%, rgba(30, 18, 12, 0.95) 100%);
      border-radius: 15px;
      width: 300px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
      overflow: hidden;
      border: 2px solid rgba(255, 204, 0, 0.2);
      transition: all 0.3s;
      position: relative;
    }
    .item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #ffcc00, #ffaa00);
      opacity: 0;
      transition: opacity 0.3s;
      z-index: 1;
    }
    .item:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 12px 30px rgba(255, 204, 0, 0.4);
      border-color: #ffcc00;
    }
    .item:hover::before {
      opacity: 1;
    }

    .item img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .item-content {
      padding: 1rem;
    }

    .item h3 {
      margin: 0 0 0.5rem;
      color: #ffcc00;
      font-family: 'Anton', sans-serif;
    }

    .item p {
      font-size: 0.95rem;
      margin-bottom: 0.5rem;
    }

    .item-price {
      font-weight: bold;
      color: #ffcc00;
      margin-bottom: 1rem;
      display: block;
    }

    .item button {
      background: linear-gradient(135deg, #ffcc00 0%, #ffaa00 100%);
      color: #1a0f0a;
      border: none;
      padding: 0.75rem 1.5rem;
      font-size: 1rem;
      font-weight: bold;
      cursor: pointer;
      border-radius: 10px;
      transition: all 0.3s;
      width: 100%;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 4px 15px rgba(255, 204, 0, 0.3);
    }

    .item button:hover {
      background: linear-gradient(135deg, #ffaa00 0%, #ff9900 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255, 204, 0, 0.4);
    }
    .item button:active {
      transform: translateY(0);
    }

    .cart {
      position: fixed;
      right: 0;
      top: 0;
      width: 320px;
      height: 100%;
      background: linear-gradient(180deg, rgba(43, 26, 18, 0.98) 0%, rgba(30, 18, 12, 0.98) 100%);
      color: white;
      padding: 1.5rem;
      overflow-y: auto;
      box-shadow: -4px 0 20px rgba(0,0,0,0.6);
      border-left: 4px solid #ffcc00;
      position: relative;
    }
    .cart::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #ffcc00, #ffaa00, #ffcc00);
    }

    .cart h2 {
      font-family: 'Anton', sans-serif;
      font-size: 1.8rem;
      color: #ffcc00;
      letter-spacing: 2px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
      margin-top: 0.5rem;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 2px solid rgba(255, 204, 0, 0.3);
    }

    .cart ul {
      list-style: none;
      padding: 0;
    }

    .cart li {
      margin: 0.75rem 0;
      padding: 0.75rem;
      background: linear-gradient(145deg, rgba(62, 36, 22, 0.9) 0%, rgba(43, 26, 18, 0.9) 100%);
      border-radius: 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border: 1px solid rgba(255, 204, 0, 0.2);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    .cart-item-controls {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .cart-item-controls button {
      background: linear-gradient(135deg, #ffcc00 0%, #ffaa00 100%);
      color: #1a0f0a;
      border: none;
      width: 30px;
      height: 30px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      font-size: 1.1rem;
      transition: all 0.3s;
      box-shadow: 0 2px 8px rgba(255, 204, 0, 0.3);
    }
    .cart-item-controls button:hover {
      background: linear-gradient(135deg, #ffaa00 0%, #ff9900 100%);
      transform: scale(1.1);
      box-shadow: 0 4px 12px rgba(255, 204, 0, 0.4);
    }

    .checkout-btn {
      margin-top: 1.5rem;
      background: linear-gradient(135deg, #00cc44 0%, #00aa33 100%);
      color: white;
      border: none;
      padding: 1rem;
      width: 100%;
      font-size: 1.1rem;
      font-weight: bold;
      cursor: pointer;
      border-radius: 12px;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 6px 20px rgba(0, 204, 68, 0.4);
      transition: all 0.3s;
      font-family: 'Anton', sans-serif;
    }
    .checkout-btn:hover {
      background: linear-gradient(135deg, #00aa33 0%, #008822 100%);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 204, 68, 0.5);
    }
    .checkout-btn:active {
      transform: translateY(0);
    }

    .cart-total {
      font-weight: bold;
      font-size: 1.4rem;
      margin-top: 1.5rem;
      border-top: 3px solid #ffcc00;
      padding-top: 1rem;
      color: #ffcc00;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
      letter-spacing: 1px;
    }

    .receipt-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.9);
      z-index: 999;
    }

    .receipt {
      display: none;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: linear-gradient(145deg, rgba(43, 26, 18, 0.98) 0%, rgba(30, 18, 12, 0.98) 100%);
      color: #fff;
      padding: 2.5rem;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.8);
      z-index: 1000;
      width: 85%;
      max-width: 550px;
      max-height: 85vh;
      overflow-y: auto;
      border: 3px solid #ffcc00;
      background-image: 
        url('https://images.unsplash.com/photo-1514933651103-005eec06c04b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'),
        linear-gradient(145deg, rgba(43, 26, 18, 0.95) 0%, rgba(30, 18, 12, 0.95) 100%);
      background-blend-mode: overlay;
      background-size: cover;
      position: relative;
      overflow: hidden;
    }
    .receipt::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #ffcc00, #ffaa00, #ffcc00);
    }

    .receipt h3 {
      color: #ffcc00;
      font-family: 'Anton', sans-serif;
      text-align: center;
      font-size: 2rem;
      margin-bottom: 1.5rem;
      letter-spacing: 2px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
      text-transform: uppercase;
    }

    .receipt-header {
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .receipt-header img {
      width: 100px;
      height: auto;
      margin-bottom: 0.5rem;
    }

    .receipt-header h2 {
      font-family: 'Anton', sans-serif;
      color: #ffcc00;
      margin: 0;
      font-size: 2rem;
      letter-spacing: 3px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
    }

    .receipt-header p {
      margin: 0.2rem 0;
      font-size: 0.9rem;
    }

    .receipt-items {
      width: 100%;
      border-collapse: collapse;
      margin: 1rem 0;
    }

    .receipt-items th {
      text-align: left;
      padding: 0.5rem;
      border-bottom: 1px solid #ffcc00;
    }

    .receipt-items td {
      padding: 0.5rem;
      border-bottom: 1px solid #444;
    }

    .receipt-total {
      text-align: right;
      font-size: 1.5rem;
      font-weight: bold;
      margin-top: 1.5rem;
      padding-top: 1rem;
      border-top: 3px solid #ffcc00;
      color: #ffcc00;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
      letter-spacing: 1px;
    }

    .receipt-footer {
      text-align: center;
      margin-top: 1.5rem;
      font-size: 0.9rem;
    }

    .close-receipt {
      position: absolute;
      top: 10px;
      right: 10px;
      background: none;
      border: none;
      color: #ffcc00;
      font-size: 1.2rem;
      cursor: pointer;
    }

    .order-type {
      margin: 1.5rem 0;
      padding: 1rem;
      background: linear-gradient(145deg, rgba(43, 26, 18, 0.9) 0%, rgba(30, 18, 12, 0.9) 100%);
      border-radius: 12px;
      border: 2px solid rgba(255, 204, 0, 0.3);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    .order-type label {
      display: block;
      margin: 0.75rem 0;
      cursor: pointer;
      color: #d4a574;
      font-weight: 600;
      font-size: 1rem;
      transition: color 0.3s;
    }
    .order-type label:hover {
      color: #ffcc00;
    }

    .order-type input[type="radio"] {
      margin-right: 0.5rem;
    }

    .order-number {
      font-weight: bold;
      color: #ffcc00;
      margin-bottom: 0.5rem;
    }
  </style>
</head>
<body>
  <header>
    <h1>ETIVAC ROADHOUSE MENU</h1>
  </header>

  <div class="menu-container">
    <div class="menu-section">
      <?php if (count($products) > 0): ?>
        <?php foreach ($products as $product): ?>
          <div class="item" data-name="<?php echo htmlspecialchars($product['name']); ?>" data-price="<?php echo $product['price']; ?>">
            <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <div class="item-content">
              <h3><?php echo htmlspecialchars($product['name']); ?></h3>
              <span class="item-price">₱<?php echo number_format($product['price'], 2); ?></span>
                                <button type="button" class="add-to-cart">Add to Cart</button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div style="width: 100%; text-align: center; padding: 2rem; color: #ccc;">
          <p>No products available. Please contact admin.</p>
        </div>
      <?php endif; ?>
    </div>

    <div class="cart">
      <h2>Your Cart</h2>
      <ul id="cart-items"></ul>
      <div class="cart-total">Total: ₱<span id="cart-total-amount">0.00</span></div>
      
      <div class="order-type">
        <label><input type="radio" name="orderType" value="Dine In" checked> Dine In</label>
        <label><input type="radio" name="orderType" value="Take Out"> Take Out</label>
      </div>
      
      <button type="button" class="checkout-btn">Checkout</button>
    </div>
  </div>

  <div class="receipt-overlay" id="receipt-overlay"></div>

  <div class="receipt" id="receipt">
    <button type="button" class="close-receipt" onclick="closeReceipt()">×</button>
    <div class="receipt-header">
      <h2>ETIVAC ROADHOUSE</h2>
      <p>123 Highway Road, Cavite, Philippines</p>
      <p>Tel: (046) 123-4567</p>
      <p>Order #: <span id="receipt-order-number"></span></p>
      <p>Type: <span id="receipt-order-type"></span></p>
      <p>Date: <span id="receipt-date"></span></p>
    </div>
    <h3>ORDER RECEIPT</h3>
    <table class="receipt-items">
      <thead>
        <tr>
          <th>Item</th>
          <th>Qty</th>
          <th>Price</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody id="receipt-list">
      </tbody>
    </table>
    <div class="receipt-total">
      <strong>Total: ₱<span id="receipt-total-amount">0.00</span></strong>
    </div>
    <div class="receipt-footer">
      <p>Thank you for dining with us!</p>
      <p>Please come again</p>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      let cart = [];
      
      if (localStorage.getItem('cart')) {
        cart = JSON.parse(localStorage.getItem('cart'));
        updateCartDisplay();
      }

      $('.add-to-cart').on('click', function() {
        const itemElement = $(this).closest('.item');
        const itemName = itemElement.data('name');
        const itemPrice = parseFloat(itemElement.data('price'));
        
        const existingItem = cart.find(item => item.name === itemName);
        
        if (existingItem) {
          existingItem.quantity += 1;
        } else {
          cart.push({
            name: itemName,
            price: itemPrice,
            quantity: 1
          });
        }
        
        saveCart();
        updateCartDisplay();
      });

      function updateCartDisplay() {
        const $cartItems = $('#cart-items');
        $cartItems.empty();
        
        let total = 0;
        
        cart.forEach((item, index) => {
          const itemTotal = item.price * item.quantity;
          total += itemTotal;
          
          $cartItems.append(`
            <li>
              <div>
                ${item.name} 
                <div class="cart-item-controls">
                  <button type="button" onclick="updateQuantity(${index}, -1)">-</button>
                  <span>${item.quantity}</span>
                  <button type="button" onclick="updateQuantity(${index}, 1)">+</button>
                </div>
              </div>
              <div>₱${itemTotal.toFixed(2)}</div>
            </li>
          `);
        });
        
        $('#cart-total-amount').text(total.toFixed(2));
      }

      function saveCart() {
        localStorage.setItem('cart', JSON.stringify(cart));
      }

      $('.checkout-btn').on('click', function() {
        if (cart.length === 0) {
          alert('Your cart is empty!');
          return;
        }
        
        const $receipt = $('#receipt');
        const $receiptList = $('#receipt-list');
        $receiptList.empty();
        
        let total = 0;
        
        cart.forEach(item => {
          const itemTotal = item.price * item.quantity;
          total += itemTotal;
          $receiptList.append(`
            <tr>
              <td>${item.name}</td>
              <td>${item.quantity}</td>
              <td>₱${item.price.toFixed(2)}</td>
              <td>₱${itemTotal.toFixed(2)}</td>
            </tr>
          `);
        });
        
        const now = new Date();
        const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
        $('#receipt-date').text(now.toLocaleDateString('en-US', options));
        
        const orderType = $('input[name="orderType"]:checked').val();
        $('#receipt-order-type').text(orderType);
        
        const orderNumber = 'ETV-' + Math.floor(Math.random() * 10000).toString().padStart(4, '0');
        $('#receipt-order-number').text(orderNumber);
        
        $('#receipt-total-amount').text(total.toFixed(2));
        $('#receipt-overlay').show();
        $receipt.show();
        
        cart = [];
        saveCart();
        updateCartDisplay();
      });

      $(document).on('click', function(e) {
        if ($(e.target).hasClass('receipt-overlay')) {
          closeReceipt();
        }
      });
    });

    function updateQuantity(index, change) {
      const cart = JSON.parse(localStorage.getItem('cart')) || [];
      
      cart[index].quantity += change;
      
      if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
      }
      
      localStorage.setItem('cart', JSON.stringify(cart));
      location.reload();
    }

    function removeItem(index) {
      const cart = JSON.parse(localStorage.getItem('cart')) || [];
      cart.splice(index, 1);
      localStorage.setItem('cart', JSON.stringify(cart));
      location.reload();
    }

    function closeReceipt() {
      $('#receipt-overlay').hide();
      $('#receipt').hide();
    }
  </script>
</body>
</html>


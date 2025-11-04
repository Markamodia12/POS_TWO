<?php
session_start();
require_once 'config/db_connection.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        
        $passwordMatch = false;
        if ($user) {
            
            if (password_verify($password, $user['password']) || $user['password'] === $password) {
                $passwordMatch = true;
            }
        }
        
        if ($user && $passwordMatch) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password!';
        }
    } else {
        $error = 'Please fill all fields!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ETIVAC ROADHOUSE POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;700;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5e6d3 0%, #fff8dc 100%);
            background-image: 
                url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="wood" patternUnits="userSpaceOnUse" width="100" height="100"><rect width="100" height="100" fill="%23d4a574"/><path d="M0 20 Q50 15 100 20" stroke="%23b8864a" stroke-width="2" fill="none" opacity="0.3"/><path d="M0 40 Q50 35 100 40" stroke="%23b8864a" stroke-width="2" fill="none" opacity="0.3"/><path d="M0 60 Q50 55 100 60" stroke="%23b8864a" stroke-width="2" fill="none" opacity="0.3"/><path d="M0 80 Q50 75 100 80" stroke="%23b8864a" stroke-width="2" fill="none" opacity="0.3"/></pattern></defs><rect width="100%" height="100%" fill="url(%23wood)"/></svg>');
            background-size: 200px 200px;
            background-blend-mode: overlay;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 1rem;
        }
        .login-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(107, 68, 35, 0.3);
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            border: 3px solid #8b4513;
            position: relative;
            overflow: hidden;
        }
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #d4a574, #b8864a, #d4a574);
        }
        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .logo-image {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            display: block;
            object-fit: contain;
        }
        .restaurant-logo {
            font-family: 'Roboto Slab', serif;
            font-size: 2.5rem;
            font-weight: 900;
            color: #8b4513;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(107, 68, 35, 0.2);
        }
        .pos-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #b8864a;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 0.5rem;
        }
        .login-subtitle {
            color: #6b4423;
            font-size: 0.875rem;
            margin-top: 1rem;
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
        .login-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #8b4513 0%, #6b4423 100%);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Roboto Slab', serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 12px rgba(107, 68, 35, 0.3);
        }
        .login-btn:hover {
            background: linear-gradient(135deg, #6b4423 0%, #5a3416 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(107, 68, 35, 0.4);
        }
        .login-btn:active {
            transform: translateY(0);
        }
        .error {
            background: #fee;
            color: #c53030;
            padding: 0.875rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            border: 2px solid #fc8181;
            text-align: center;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="logo.png" alt="ETIVAC ROADHOUSE Logo" class="logo-image" onerror="this.style.display='none'">
            <div class="restaurant-logo">ETIVAC ROADHOUSE</div>
            <div class="pos-label">Point of Sale System</div>
            <p class="login-subtitle">Sign in to your account</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input" required placeholder="Enter your username">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required placeholder="Enter your password">
            </div>
            <button type="submit" class="login-btn">Sign In</button>
        </form>
    </div>
</body>
</html>

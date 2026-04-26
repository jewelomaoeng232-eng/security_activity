<?php require 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>🔐 Secure Login</title>
    <style>
        body { font-family: Arial; max-width: 400px; margin: 100px auto; padding: 20px; }
        input, button { width: 100%; padding: 12px; margin: 10px 0; }
        button { background: #4CAF50; color: white; border: none; cursor: pointer; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h2>Secure E-commerce Login</h2>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
        $password = $_POST['password'];
        
        if (empty($username) || strlen($password) < 6) {
            echo '<p class="error">❌ Invalid credentials!</p>';
        } elseif (isset($users[$username]) && password_verify($password, $users[$username])) {
            session_regenerate_id(true);
            $_SESSION['user'] = $username;
            $_SESSION['login_time'] = time();
            $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
            echo '<p class="success">✅ Login Successful! Redirecting...</p>';
            echo '<script>setTimeout(() => window.location="dashboard.php", 1500);</script>';
        } else {
            echo '<p class="error">❌ Wrong username/password!</p>';
        }
    }
    ?>
    
    <form method="POST">
        <input type="text" name="username" placeholder="customer1 or admin" required>
        <input type="password" name="password" placeholder="Enter password" required minlength="6">
        <button type="submit">LOGIN 🔐</button>
    </form>
    
    <h4>Demo Accounts:</h4>
    <p>👤 customer1 / Shop123!</p>
    <p>👑 admin / Admin2024!</p>
</body>
</html>
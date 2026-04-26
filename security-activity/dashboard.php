<?php 
require 'config.php'; 
if (!isset($_SESSION['user'])) {
    header('Location: index.php'); 
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title>
<style>
    body { font-family: Arial; max-width: 600px; margin: 50px auto; padding: 20px; }
    .session-info { background: #e8f5e8; padding: 20px; border-radius: 10px; margin: 20px 0; }
    .logout { background: #f44336; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
</style>
</head>
<body>
    <h1>🏪 E-commerce Dashboard</h1>
    
    <div class="session-info">
        <h3>🔍 Session Details:</h3>
        <p><strong>User:</strong> <?php echo $_SESSION['user']; ?></p>
        <p><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s', $_SESSION['login_time']); ?></p>
        <p><strong>Your IP:</strong> <?php echo $_SESSION['ip']; ?></p>
        <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
    </div>
    
    <h3>🛒 Your Orders:</h3>
    <p>Order #123 - iPhone 15 (Delivered)</p>
    <p>Order #124 - Laptop (Pending)</p>
    
    <a href="logout.php" class="logout">🚪 LOGOUT</a>
</body>
</html>
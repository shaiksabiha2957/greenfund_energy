<?php
// dashboard.php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Check remember me cookie
    if (isset($_COOKIE['remember_token'])) {
        $database = new Database();
        $db = $database->getConnection();
        
        $stmt = $db->prepare("SELECT user_id FROM user_sessions WHERE session_token = :token AND expires_at > NOW()");
        $stmt->execute([':token' => $_COOKIE['remember_token']]);
        $session = $stmt->fetch();
        
        if ($session) {
            // Get user data
            $stmt = $db->prepare("SELECT id, name, email FROM users WHERE id = :id");
            $stmt->execute([':id' => $session['user_id']]);
            $user = $stmt->fetch();
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['logged_in'] = true;
            }
        }
    }
    
    // If still not logged in, redirect to login
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header('Location: login.php');
        exit();
    }
}

$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GreenFund Energy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7f0;
            margin: 0;
            padding: 20px;
        }
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        h1 {
            color: #1a3a1f;
            margin-bottom: 20px;
        }
        .welcome-card {
            background: linear-gradient(135deg, #2d5a2a, #1a3a1f);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .logout-btn {
            background: #c00;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .logout-btn:hover {
            background: #a00;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="welcome-card">
            <h1>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
            <p>You are now logged into your GreenFund Energy account.</p>
        </div>
        
        <div style="margin-top: 30px;">
            <h2>Your Dashboard</h2>
            <p>This is your protected dashboard area. Only logged-in users can see this page.</p>
            <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</body>
</html>
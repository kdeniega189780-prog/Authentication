
<?php
session_start();

// PROTECTION: If session data is missing, redirect to form
if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit();
}

$name = $_SESSION['name'];
$email = $_SESSION['email'];

// Retrieve cookie if it exists
$cookieName = $_COOKIE['name'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard · Vehicle Maintenance</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(145deg, #1d3a4a, #12303f);
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" opacity="0.08"><path d="M30 130 L70 70 L130 70 L170 130 L140 170 L60 170 L30 130" stroke="white" fill="none" stroke-width="4"/><circle cx="80" cy="170" r="12" fill="white"/><circle cx="120" cy="170" r="12" fill="white"/></svg>');
            background-size: 220px, cover;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .dashboard-card {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(8px);
            width: 100%;
            max-width: 600px;
            padding: 2.5rem;
            border-radius: 50px 20px 50px 20px;
            box-shadow: 0 30px 50px rgba(0,0,0,0.6), 0 0 0 4px #fbbf24 inset;
        }
        .badge {
            background: #fbbf24;
            color: #0b2b3f;
            display: inline-block;
            padding: 0.3rem 1.5rem;
            border-radius: 40px;
            font-weight: 800;
            font-size: 0.8rem;
            letter-spacing: 1px;
            margin-bottom: 1.2rem;
        }
        h2 {
            font-size: 2.4rem;
            color: #0b2b3f;
            border-left: 10px solid #fbbf24;
            padding-left: 1.2rem;
            margin-bottom: 2rem;
        }
        .info-panel {
            background: #e4f0f7;
            border-radius: 40px;
            padding: 2rem;
            border: 2px solid #2b5c74;
            margin-bottom: 2rem;
        }
        .info-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 0;
            border-bottom: 2px dotted #9bbdd1;
            font-size: 1.2rem;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-tag {
            background: #1f4b6e;
            color: white;
            padding: 0.3rem 1.4rem;
            border-radius: 40px;
            font-weight: 600;
            min-width: 140px;
            text-align: center;
        }
        .info-value {
            font-weight: 700;
            color: #032b40;
        }
        .cookie-chip {
            background: #fef7e0;
            border: 2px solid #fbbf24;
            border-radius: 40px;
            padding: 0.5rem 1.5rem;
            display: inline-block;
            font-weight: 600;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #1f4b6e;
            padding: 1.5rem 2rem;
            border-radius: 60px;
            color: white;
        }
        .logout-btn {
            background: #fbbf24;
            color: #0b2b3f;
            text-decoration: none;
            font-weight: 800;
            padding: 0.8rem 2rem;
            border-radius: 60px;
            border: 2px solid white;
            transition: 0.1s;
            box-shadow: 0 5px 0 #a57e1a;
        }
        .logout-btn:hover {
            background: #ffd966;
            transform: translateY(-2px);
            box-shadow: 0 7px 0 #a57e1a;
        }
        .logout-btn:active {
            transform: translateY(2px);
            box-shadow: 0 2px 0 #a57e1a;
        }
    </style>
</head>
<body>
    <div class="dashboard-card">
    
        <h2>Welcome, <?php echo htmlspecialchars($name); ?>!</h2>

        <div class="info-panel">
            <div class="info-row">
                <span class="info-tag">📧 Email</span>
                <span class="info-value"><?php echo htmlspecialchars($email); ?></span>
            </div>
            <div class="info-row">
                <span class="info-tag">Cookie value</span>
                <span class="info-value">
                    <?php if ($cookieName): ?>
                        <span class="cookie-chip"><?php echo htmlspecialchars($cookieName); ?></span>
                    <?php else: ?>
                        <em style="color:#a00;">No cookie set (or expired)</em>
                    <?php endif; ?>
                </span>
            </div>
        </div>

        <div class="actions">
            <span>🔧 Vehicle maintenance system</span>
            <a href="logout.php" class="logout-btn">LOGOUT</a>
        </div>
    </div>
</body>
</html>
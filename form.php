
<?php
session_start();

// If user already has an active session, go directly to dashboard
if (isset($_SESSION['name']) && isset($_SESSION['email'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || $email === '') {
        $error = "Both name and email are required.";
    } else {
        // Store in session
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        // Store name in a cookie (expires in 1 day)
        setcookie('name', $name, time() + 86400, "/");

        // Redirect to protected dashboard
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login · Vehicle Maintenance</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3c4f 0%, #2b5c74 100%);
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" opacity="0.1"><path d="M40 120 L80 60 L120 60 L160 120 L130 160 L70 160 L40 120" fill="none" stroke="white" stroke-width="3"/><circle cx="65" cy="160" r="10" fill="white"/><circle cx="135" cy="160" r="10" fill="white"/></svg>');
            background-size: 200px, cover;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px);
            width: 100%;
            max-width: 450px;
            padding: 2.5rem 2rem;
            border-radius: 40px 20px 40px 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4), 0 0 0 3px #fbbf24 inset;
        }
        h1 {
            font-size: 2.2rem;
            color: #0b2b3f;
            border-left: 8px solid #fbbf24;
            padding-left: 1.2rem;
            margin-bottom: 2rem;
            font-weight: 700;
        }
        .input-group {
            margin-bottom: 1.8rem;
        }
        label {
            display: block;
            font-weight: 600;
            color: #1e4b66;
            margin-bottom: 0.3rem;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        input {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 2px solid transparent;
            border-radius: 50px;
            background: #eaf2f8;
            font-size: 1rem;
            transition: 0.2s;
            outline: none;
        }
        input:focus {
            border-color: #fbbf24;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(251,191,36,0.3);
        }
        .btn {
            background: #0b2b3f;
            color: white;
            border: none;
            padding: 1rem;
            width: 100%;
            border-radius: 50px;
            font-size: 1.3rem;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 6px 0 #05212f;
            transition: 0.1s;
            margin-top: 1rem;
        }
        .btn:hover {
            background: #154c66;
            transform: translateY(-2px);
            box-shadow: 0 8px 0 #05212f;
        }
        .btn:active {
            transform: translateY(4px);
            box-shadow: 0 2px 0 #05212f;
        }
        .error {
            background: #ffd9d9;
            color: #a0002a;
            padding: 0.8rem 1.5rem;
            border-radius: 50px;
            margin-bottom: 1.5rem;
            border: 2px solid #ff9494;
            font-weight: 600;
        }
        .cookie-note {
            margin-top: 1.5rem;
            background: #d9ecf5;
            border-radius: 50px;
            padding: 0.7rem 1.5rem;
            font-size: 0.9rem;
            color: #0b2b3f;
            text-align: center;
            border: 1px dashed #0b2b3f;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>🔧 VMS · Login</h1>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="input-group">
                <label>Name</label>
                <input type="text" name="name" placeholder="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@gmail.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <button type="submit" class="btn">Save & Continue</button>
        </form>
        <div class="cookie-note">
            Your data is stored securely.
        </div>
    </div>
</body>
</html>
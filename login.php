<?php
session_start();
require 'config.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT user_id, password, role FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($uid, $hash, $role);
    if ($stmt->fetch() && password_verify($pass, $hash)) {
        $_SESSION['user_id'] = $uid;
        $_SESSION['role']    = $role;
        $stmt->close();
        header("Location: " . ($role === 'admin' ? 'admin/dashboard.php' : 'customer/shop.php'));
        exit;
    }
    $stmt->close();
    $msg = "Invalid email or password.";
}
?>
<html>
<head>
    <title>Login - VIT Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* page background + centering */
        body.auth-page {
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* the white card */
        .login-box {
            background: #ffffff;
            width: 380px;
            max-width: 90%;
            padding: 1.75rem 2rem 2rem;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }

        .login-box h2 {
            margin: 0 0 1rem 0;
            color: #0f172a;
            text-align: center;
        }

        /* reset the input stretching from global css */
        .login-box input,
        .login-box button {
            width: 100%;
            box-sizing: border-box;
        }

        .login-box label {
            display: block;
            margin-top: .75rem;
            margin-bottom: .25rem;
            color: #0f172a;
            font-weight: 500;
        }

        .login-box input {
            padding: .4rem .5rem;
            border: 1px solid #cbd5f5;
            border-radius: .4rem;
        }

        .login-box button {
            margin-top: 1rem;
            background: #0f172a;
            color: #fff;
            border: none;
            border-radius: .5rem;
            padding: .6rem 0;
            cursor: pointer;
        }

        .login-box a {
            display: inline-block;
            margin-top: 1rem;
            font-size: .85rem;
        }

        .login-box p.msg {
            margin-top: .5rem;
            color: #b91c1c;
        }
    </style>
</head>
<body class="auth-page">
    <div class="login-box">
        <h2>Login</h2>
        <form method="post">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <?php if (!empty($msg)): ?>
            <p class="msg"><?php echo htmlspecialchars($msg); ?></p>
        <?php endif; ?>

        <a href="register.php">New user? Register</a>
    </div>
</body>
</html>

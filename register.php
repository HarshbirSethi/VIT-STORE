<?php
require 'config.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $pass !== '') {
        $hash = password_hash($pass, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'customer')");
        $stmt->bind_param("sss", $name, $email, $hash);
        $ok = $stmt->execute();
        $msg = $ok ? "Registration successful. Please log in." : "Email already used or error occurred.";
        $stmt->close();
    } else {
        $msg = "Fill all fields correctly.";
    }
}
?>
<html>
<head>
    <title>Register - VIT Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body.auth-page {
            background: #0f172a;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .auth-page .form-box {
            background: #ffffff;
            width: 420px;
            max-width: 95%;
            padding: 1.75rem 2rem 2rem;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }
        .auth-page .form-box h2 {
            margin: 0 0 1rem 0;
            text-align: center;
            color: #0f172a;
        }
        .auth-page .form-box label {
            display: block;
            margin-top: .75rem;
            margin-bottom: .25rem;
            color: #0f172a;
            font-weight: 500;
        }
        .auth-page .form-box input,
        .auth-page .form-box button {
            width: 100%;
            box-sizing: border-box;
        }
        .auth-page .form-box input {
            padding: .45rem .55rem;
            border: 1px solid #cbd5f5;
            border-radius: .4rem;
        }
        .auth-page .form-box button {
            margin-top: 1rem;
            background: #0f172a;
            color: #fff;
            border: none;
            border-radius: .5rem;
            padding: .6rem 0;
            cursor: pointer;
        }
        .auth-page .form-box p.msg {
            margin-top: .75rem;
            color: #b91c1c;
        }
        .auth-page .form-box a {
            display: inline-block;
            margin-top: 1rem;
        }
    </style>
</head>
<body class="auth-page">
    <div class="form-box">
        <h2>Create Account</h2>
        <form method="post">
            <label>Name</label>
            <input name="full_name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Register</button>
        </form>

        <?php if ($msg): ?>
            <p class="msg"><?php echo htmlspecialchars($msg); ?></p>
        <?php endif; ?>

        <a href="login.php">Back to login</a>
    </div>
</body>
</html>
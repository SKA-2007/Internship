<?php
require 'config.php';

$error = "";
$n_error = "";
$p_error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['Username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === "") {
        $n_error = "Please enter the username.";
    }
    if ($password === "") {
        $p_error = "Please enter the password.";
    }

    if ($n_error === "" && $p_error === "") {
        $stmt = $conn->prepare("SELECT ID, Username, Password FROM users WHERE Username = ?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password, $user['Password'])) {
                session_regenerate_id(true);
                $_SESSION['Username'] = $user['Username'];
                $_SESSION['User_id'] = $user['ID'];
                header("Location: index.php");
                exit;
            }
            $error = "Invalid username or password.";
        } else {
            $error = "Unable to sign in right now. Please try again.";
        }
    }
}

$registered = isset($_GET['registered']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background-image: url("images/BG.jpeg");
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            background-color: #25279b;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Tahoma, sans-serif;
        }

        .container {
            width: min(500px, 100%);
        }

        .container form {
            width: 100%;
            padding: clamp(18px, 4vw, 28px);
            background: lightblue;
            border-radius: 6px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }

        .container form h1 {
            text-align: center;
            margin-bottom: 22px;
            color: #222;
            font-size: clamp(1.6rem, 4vw, 2.2rem);
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #111;
            font-weight: bold;
        }

        .container form .form-control {
            width: 100%;
            min-height: 42px;
            background: cyan;
            border-radius: 4px;
            border: 1px solid black;
            padding: 8px 12px;
            font-size: 1rem;
            color: #111;
        }

        .container form .btn {
            display: block;
            margin: 18px auto 12px;
            min-width: 140px;
            padding: 10px 20px;
            border: none;
            background: #27a327;
            cursor: pointer;
            font-size: 1rem;
            text-transform: uppercase;
            color: white;
            border-radius: 4px;
            transition: opacity 0.25s;
        }

        .container form .btn:hover {
            opacity: 0.8;
        }

        nav {
            text-align: center;
            margin-top: 8px;
        }

        .container .link {
            text-decoration: none;
            color: #0b4f9c;
            font-weight: bold;
        }

        .container .link:hover {
            text-decoration: underline;
        }

        .alert {
            margin-top: 14px;
            padding: 10px 12px;
            border-radius: 4px;
            font-size: 0.95rem;
        }

        .alert-error {
            background: #ffe2e2;
            color: darkred;
            border: 1px solid darkred;
        }

        .alert-success {
            background: #e2f6e5;
            color: #135c24;
            border: 1px solid #135c24;
        }

        .text-danger {
            display: block;
            color: darkred;
            font-size: 0.9rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <form method="POST" novalidate>
            <h1>Login</h1>

            <div class="form-group">
                <label for="username">Username:</label>
                <input
                    type="text"
                    id="username"
                    class="form-control"
                    name="Username"
                    value="<?= htmlspecialchars($username) ?>"
                    autocomplete="username"
                >
                <?php if ($n_error !== ""): ?>
                    <span class="text-danger"><?= htmlspecialchars($n_error) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input
                    type="password"
                    id="password"
                    class="form-control"
                    name="password"
                    autocomplete="current-password"
                >
                <?php if ($p_error !== ""): ?>
                    <span class="text-danger"><?= htmlspecialchars($p_error) ?></span>
                <?php endif; ?>
            </div>

            <button class="btn" type="submit">Login</button>

            <nav>
                <a class="link" href="register.php">Don't have an account? Create one!</a>
            </nav>

            <?php if ($error !== ""): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($registered): ?>
                <div class="alert alert-success">Registration successful! Please log in.</div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>

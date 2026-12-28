<?php
require 'config.php';

$error = "";
$n_error = "";
$p_error = "";
$username = "";
$role = "user";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['Username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = 'user'; // Prevent privilege escalation via self-registration

    if ($username === "") {
        $n_error = "Please enter the username.";
    } elseif (mb_strlen($username) < 3) {
        $n_error = "The username must be at least 3 characters.";
    }

    if ($password === "") {
        $p_error = "Please enter the password.";
    } elseif (strlen($password) < 8) {
        $p_error = "The password must be at least 8 characters.";
    }

    if ($n_error === "" && $p_error === "") {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (Username, Password, Role) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $username, $hash, $role);
            if ($stmt->execute()) {
                $stmt->close();
                header("Location: login.php?registered=1");
                exit;
            }
            $error = "Username may already exist.";
            $stmt->close();
        } else {
            $error = "Unable to register right now. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
            min-width: 170px;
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
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 4px;
            background: #ffe2e2;
            color: darkred;
            border: 1px solid darkred;
            font-size: 0.95rem;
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
        <form method="POST" id="registerForm" novalidate>
            <h1>Register</h1>

            <?php if ($error !== ""): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="username">Username:</label>
                <input
                    type="text"
                    class="form-control"
                    name="Username"
                    id="username"
                    value="<?= htmlspecialchars($username) ?>"
                    autocomplete="username"
                    onblur="checkUser()"
                >
                <span class="text-danger" id="n_error"><?= htmlspecialchars($n_error) ?></span>
            </div>

            <div class="form-group">
                <label for="pass">Password:</label>
                <input
                    type="password"
                    class="form-control"
                    name="password"
                    id="pass"
                    autocomplete="new-password"
                    onblur="checkPass()"
                >
                <span class="text-danger" id="p_error"><?= htmlspecialchars($p_error) ?></span>
            </div>

            <div class="form-group">
                <label for="role">Role:</label>
                <input
                    type="text"
                    class="form-control"
                    name="role"
                    id="role"
                    value="user"
                    readonly
                >
            </div>

            <button class="btn" type="submit" name="submit">Create Account</button>

            <nav>
                <a class="link" href="login.php">Already have an account? Login.</a>
            </nav>
        </form>

        <script>
            function checkUser() {
                const val = document.getElementById("username").value.trim();
                const error = document.getElementById("n_error");
                if (val.length === 0) {
                    error.textContent = "Please enter the username.";
                    return false;
                }
                if (val.length < 3) {
                    error.textContent = "The username must be at least 3 characters.";
                    return false;
                }
                error.textContent = "";
                return true;
            }

            function checkPass() {
                const val = document.getElementById("pass").value;
                const error = document.getElementById("p_error");
                if (val.length === 0) {
                    error.textContent = "Please enter the password.";
                    return false;
                }
                if (val.length < 8) {
                    error.textContent = "The password must be at least 8 characters.";
                    return false;
                }
                error.textContent = "";
                return true;
            }

            document.getElementById("registerForm").addEventListener("submit", function (e) {
                const okUser = checkUser();
                const okPass = checkPass();
                if (!okUser || !okPass) {
                    e.preventDefault();
                }
            });
        </script>
    </div>
</body>

</html>

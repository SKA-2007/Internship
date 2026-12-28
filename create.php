<?php
require 'config.php';
require_login();

$error = "";
$t_error = "";
$c_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['Title'] ?? '');
    $content = trim($_POST['Content'] ?? '');

    if ($title === "") {
        $t_error = "This field can't be left empty.";
    } elseif (mb_strlen($title) < 6) {
        $t_error = "The Title must be at least 6 characters.";
    }

    if ($content === "") {
        $c_error = "This field can't be left empty.";
    } elseif (mb_strlen($content) < 20) {
        $c_error = "The Content must be at least 20 characters.";
    }

    if ($t_error === "" && $c_error === "") {
        $stmt = $conn->prepare("INSERT INTO posts (Title, Content) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $title, $content);
            if ($stmt->execute()) {
                header("Location: index.php");
                exit;
            }
            $error = "Could not save the post. Please try again.";
            $stmt->close();
        } else {
            $error = "Database error. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Post</title>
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
            flex-direction: column;
            font-family: Tahoma, sans-serif;
            padding: 20px;
            gap: 24px;
        }

        header {
            width: min(1000px, 100%);
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        h1 {
            color: rgba(163, 87, 250, 0.94);
            font-size: clamp(1.75rem, 3.5vw, 2.5rem);
            line-height: 1.15;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .container {
            width: min(1000px, 100%);
            margin: 0 auto;
        }

        .container form {
            width: 100%;
            padding: clamp(16px, 3vw, 28px);
            background: lightblue;
            border-radius: 6px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #111;
        }

        .form-control,
        .form-control1 {
            width: 100%;
            background: cyan;
            border-radius: 4px;
            border: 1px solid black;
            padding: 10px 12px;
            font-family: inherit;
            color: #111;
        }

        .form-control {
            min-height: 42px;
            font-size: 1rem;
        }

        .form-control1 {
            min-height: clamp(180px, 40vh, 420px);
            resize: vertical;
            font-size: clamp(0.95rem, 1.3vw, 1.2rem);
            line-height: 1.45;
        }

        .btn {
            display: block;
            margin: 20px auto 0;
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

        .btn:hover {
            opacity: 0.8;
        }

        .btn1,
        .btn2 {
            text-decoration: none;
            color: white;
            border-radius: 4px;
            padding: 8px 14px;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            transition: opacity 0.25s;
        }

        .btn1 {
            background: purple;
        }

        .btn2 {
            background: red;
        }

        .btn1:hover,
        .btn2:hover {
            opacity: 0.8;
        }

        .alert {
            background: #ffe0e0;
            color: #7a0000;
            border: 1px solid #7a0000;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 14px;
        }

        .text-danger {
            display: block;
            color: darkred;
            font-size: 0.9rem;
            margin-top: 6px;
            min-height: 1.1em;
        }
    </style>
</head>

<body>
    <header>
        <h1>Create Post</h1>
        <nav>
            <a class="btn1" href="index.php">Back</a>
            <a class="btn2" href="logout.php">Log Out</a>
        </nav>
    </header>

    <div class="container">
        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" id="postForm" novalidate>
            <div class="form-group">
                <label for="title">Title</label>
                <input
                    class="form-control"
                    type="text"
                    name="Title"
                    id="title"
                    value="<?= htmlspecialchars($title ?? '') ?>"
                    onblur="checkTitle()"
                >
                <span class="text-danger" id="t_error"><?= htmlspecialchars($t_error) ?></span>
            </div>

            <div class="form-group">
                <label for="content">Content</label>
                <textarea
                    class="form-control1"
                    name="Content"
                    id="content"
                    onblur="checkContent()"
                ><?= htmlspecialchars($content ?? '') ?></textarea>
                <span class="text-danger" id="c_error"><?= htmlspecialchars($c_error) ?></span>
            </div>

            <button class="btn" type="submit">Save</button>
        </form>

        <script>
            function checkTitle() {
                const val = document.getElementById("title").value.trim();
                const error = document.getElementById("t_error");
                if (val.length === 0) {
                    error.textContent = "This field can't be left empty.";
                    return false;
                }
                if (val.length < 6) {
                    error.textContent = "The Title must be at least 6 characters.";
                    return false;
                }
                error.textContent = "";
                return true;
            }

            function checkContent() {
                const val = document.getElementById("content").value.trim();
                const error = document.getElementById("c_error");
                if (val.length === 0) {
                    error.textContent = "This field can't be left empty.";
                    return false;
                }
                if (val.length < 20) {
                    error.textContent = "The Content must be at least 20 characters.";
                    return false;
                }
                error.textContent = "";
                return true;
            }

            document.getElementById("postForm").addEventListener("submit", function (e) {
                const okTitle = checkTitle();
                const okContent = checkContent();
                if (!okTitle || !okContent) {
                    e.preventDefault();
                }
            });
        </script>
    </div>
</body>

</html>

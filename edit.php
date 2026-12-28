<?php
require 'config.php';
require_login();

$id = intval($_GET['ID'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT ID, Title, Content FROM posts WHERE ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$post) {
    header("Location: index.php");
    exit;
}

$error = "";
$title = $post['Title'];
$content = $post['Content'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['Title'] ?? '');
    $content = trim($_POST['Content'] ?? '');

    if ($title === "" || $content === "") {
        $error = "Title and content are required.";
    } else {
        $up = $conn->prepare("UPDATE posts SET Title = ?, Content = ? WHERE ID = ?");
        if ($up) {
            $up->bind_param("ssi", $title, $content, $id);
            if ($up->execute()) {
                $up->close();
                header("Location: index.php");
                exit;
            }
            $error = "Could not update the post. Please try again.";
            $up->close();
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
    <title>Edit Post</title>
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
            margin-bottom: 18px;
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
            margin: 8px auto 0;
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
    </style>
</head>

<body>
    <header>
        <h1>Edit Post</h1>
        <nav>
            <a class="btn1" href="index.php">Back</a>
            <a class="btn2" href="logout.php">Log Out</a>
        </nav>
    </header>

    <div class="container">
        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="title">Title</label>
            <input
                type="text"
                id="title"
                class="form-control"
                name="Title"
                value="<?= htmlspecialchars($title) ?>"
                required
            >

            <label for="content">Content</label>
            <textarea
                id="content"
                name="Content"
                class="form-control1"
                rows="8"
                required
            ><?= htmlspecialchars($content) ?></textarea>

            <button class="btn" type="submit">Update</button>
        </form>
    </div>
</body>
</html>

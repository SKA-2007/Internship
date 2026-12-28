<?php
require_once 'config.php';
require_login();

$search = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 5;
$offset = ($page - 1) * $limit;

$stmt = $conn->prepare("SELECT ID, Username, Role FROM users");
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$usersById = [];
foreach ($users as $u) {
    $usersById[$u['ID']] = $u;
}

if ($search !== '') {
    $like = "%{$search}%";
    $stmt = $conn->prepare(
        "SELECT SQL_CALC_FOUND_ROWS * FROM posts
         WHERE Title LIKE ? OR Content LIKE ?
         ORDER BY Created_at DESC LIMIT ?, ?"
    );
    $stmt->bind_param("ssii", $like, $like, $offset, $limit);
} else {
    $stmt = $conn->prepare(
        "SELECT SQL_CALC_FOUND_ROWS * FROM posts
         ORDER BY Created_at DESC LIMIT ?, ?"
    );
    $stmt->bind_param("ii", $offset, $limit);
}
$stmt->execute();
$posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$totalRes = $conn->query("SELECT FOUND_ROWS() AS total");
$totalRows = (int)($totalRes->fetch_assoc()['total'] ?? 0);
$totalPages = max(1, (int)ceil($totalRows / $limit));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Posts</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            width: 100%;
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
            gap: 20px;
        }

        .page-wrap {
            width: min(1100px, 100%);
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        header {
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

        .search-form {
            width: 100%;
            display: flex;
            justify-content: flex-end;
        }

        .input-group {
            width: min(650px, 100%);
            background: white;
            display: flex;
            align-items: center;
            border-radius: 60px;
            padding: 6px 8px 6px 18px;
            backdrop-filter: blur(4px) saturate(180%);
        }

        .input-group input {
            background: transparent;
            flex: 1;
            min-width: 0;
            border: 0;
            outline: none;
            padding: 10px 12px;
            font-size: clamp(0.95rem, 1.4vw, 1.15rem);
            color: #423da1;
        }

        ::placeholder {
            color: #423da1;
        }

        .input-group button {
            border: 0;
            border-radius: 50%;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            background: #58629b;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.25s;
        }

        .input-group button:hover {
            opacity: 0.8;
        }

        .input-group button img {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }

        .alert-warning {
            background: rgba(255, 255, 255, 0.92);
            color: #b80000;
            border: 2px solid #b80000;
            border-radius: 8px;
            padding: 18px;
            font-size: clamp(1.1rem, 2vw, 1.5rem);
            text-align: center;
        }

        .posts-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .card-body {
            width: 100%;
            background: lightgrey;
            border: 4px solid purple;
            border-radius: 12px;
            padding: clamp(14px, 2.5vw, 24px);
            font-size: clamp(0.95rem, 1.25vw, 1.15rem);
            overflow-wrap: anywhere;
        }

        .post-meta {
            margin-bottom: 10px;
            color: #222;
            font-size: 0.95rem;
        }

        .card-body h3 {
            margin-bottom: 8px;
            font-size: clamp(1.2rem, 2vw, 1.6rem);
            color: #111;
        }

        .card-body p {
            line-height: 1.5;
            color: #1a1a1a;
        }

        .card-actions {
            margin-top: 14px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .card-body .btn {
            min-width: 110px;
            height: 38px;
            border: none;
            background: #b83030;
            cursor: pointer;
            font-size: 0.95rem;
            text-transform: uppercase;
            color: white;
            border-radius: 4px;
            padding: 0 14px;
            transition: opacity 0.25s;
        }

        .card-body .btn:hover {
            opacity: 0.8;
        }

        .btn3 {
            text-decoration: none;
            color: white;
            font-size: 0.95rem;
            background: darkgrey;
            border-radius: 4px;
            padding: 0 16px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            text-transform: uppercase;
            transition: opacity 0.25s;
        }

        .btn3:hover {
            opacity: 0.8;
        }

        .my-pagination-container .pagination {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 8px;
            margin: 12px 0;
        }

        .my-pagination-container .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            padding: 8px 12px;
            background: violet;
            color: black;
            text-decoration: none;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 4px;
            transition: opacity 0.2s, background-color 0.2s, color 0.2s;
        }

        .my-pagination-container .page-item.active .page-link {
            background: #007bff;
            color: white;
        }

        .my-pagination-container .page-link:hover {
            opacity: 0.85;
        }

        @media (max-width: 768px) {
            .search-form {
                justify-content: stretch;
            }
        }
    </style>
</head>

<body>
    <div class="page-wrap">
        <header>
            <h1>Posts</h1>
            <nav>
                <a class="btn1" href="create.php">Create Post</a>
                <a class="btn2" onclick="return confirm('Do you really want to Logout?');" href="logout.php">Log Out</a>
            </nav>
        </header>

        <form class="search-form" method="get">
            <div class="input-group">
                <input
                    type="text"
                    name="search"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="Search posts..."
                >
                <button type="submit" aria-label="Search posts">
                    <img src="images/search.png" alt="Search">
                </button>
            </div>
        </form>

        <?php if (empty($posts)): ?>
            <div class="alert-warning">No posts found!</div>
        <?php else: ?>
            <div class="posts-list">
                <?php foreach ($posts as $p): ?>
                    <?php $author = $usersById[$p['User_ID']] ?? null; ?>
                    <article class="card">
                        <div class="card-body">
                            <?php if ($author): ?>
                                <div class="post-meta">
                                    Posted By: <?= htmlspecialchars($author['Username']) ?><br>
                                    Role: <?= htmlspecialchars($author['Role']) ?>
                                </div>
                            <?php endif; ?>
                            <h3><?= htmlspecialchars($p['Title']) ?></h3>
                            <p><?= nl2br(htmlspecialchars($p['Content'])) ?></p>
                            <small><?= htmlspecialchars($p['Created_at']) ?></small>
                            <div class="card-actions">
                                <form action="delete.php" method="POST">
                                    <input type="hidden" name="ID" value="<?= (int)$p['ID'] ?>">
                                    <button class="btn" type="submit" onclick="return confirm('Delete this Post?');">Delete</button>
                                </form>
                                <a class="btn3" href="edit.php?ID=<?= (int)$p['ID'] ?>">Edit</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="my-pagination-container">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php
                            $query = ['page' => $i];
                            if ($search !== '') {
                                $query['search'] = $search;
                            }
                            $url = '?' . http_build_query($query);
                            ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="<?= htmlspecialchars($url) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

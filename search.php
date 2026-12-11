
<?php
// search.php
require_once __DIR__ . '/config/database.php';

$query = trim($_GET['q'] ?? '');
$articles = [];

if ($query !== '') {
    $sql = "SELECT id, title, summary, image, category_id
            FROM articles
            WHERE status = 'published'
              AND (title LIKE :title OR summary LIKE :summary)
            ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);

    $searchTerm = '%' . $query . '%';

    $stmt->execute([
        'title' => $searchTerm,
        'summary' => $searchTerm
    ]);

    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search News - NewsHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<header class="border-bottom">
    <nav class="navbar navbar-expand-lg container">
        <a class="navbar-brand fw-bold fs-3" href="index.php">NewsHub</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="category.php">Categories</a>
            <a class="nav-link active" href="search.php">Search</a>
            <a class="nav-link" href="login.php">Login</a>
        </div>
    </nav>
</header>

<main class="container my-4">
    <h1 class="mb-3">Search News</h1>

    <form action="search.php" method="get" class="mb-4">
        <div class="input-group">
            <input type="search" name="q" class="form-control"
                   placeholder="Enter keywords..."
                   value="<?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn btn-dark">Search</button>
        </div>
    </form>

    <h2 class="h4 mb-3">
        <?= $query !== ''
            ? 'Search results for: ' . htmlspecialchars($query, ENT_QUOTES, 'UTF-8')
            : 'Latest News' ?>
    </h2>

    <?php if ($query === ''): ?>
        <p>Enter a keyword to search published articles.</p>
    <?php elseif (empty($articles)): ?>
        <p class="alert alert-secondary">No matching articles found.</p>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($articles as $article): ?>
                <div class="col-12">
                    <article class="border rounded p-3">
                        <h3 class="h5">
                            <?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>
                        <p>
                            <?= htmlspecialchars($article['summary'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <a class="btn btn-outline-dark"
                           href="article.php?id=<?= (int) $article['id'] ?>">
                            Read More
                        </a>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

</body>
</html>

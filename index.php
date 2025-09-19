<?php
require 'db.php';

// Check if a tag filter is applied
$filterTag = $_GET['tag'] ?? null;

// Fetch all tags for the filter dropdown
$tagStmt = $pdo->query("SELECT id, name FROM tags ORDER BY name ASC");
$allTags = $tagStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch posts (with optional tag filter)
if ($filterTag) {
    $sql = "
        SELECT p.id, p.name, p.content, p.created_at, GROUP_CONCAT(t.name SEPARATOR ', ') AS tags
        FROM posts p
        INNER JOIN post_tag pt ON p.id = pt.post_id
        INNER JOIN tags t ON pt.tag_id = t.id
        WHERE t.id = :tag_id
        GROUP BY p.id
        ORDER BY p.created_at DESC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':tag_id' => $filterTag]);
} else {
    $sql = "
        SELECT p.id, p.name, p.content, p.created_at, GROUP_CONCAT(t.name SEPARATOR ', ') AS tags
        FROM posts p
        LEFT JOIN post_tag pt ON p.id = pt.post_id
        LEFT JOIN tags t ON pt.tag_id = t.id
        GROUP BY p.id
        ORDER BY p.created_at DESC
    ";
    $stmt = $pdo->query($sql);
}

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Blog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Blog Posts</h1>

    <a href="create.php">➕ New Post</a> | 
    <a href="tags.php">🏷️ Manage Tags</a>
    <hr>

    <!-- Tag Filter -->
    <form method="get" action="index.php">
        <label for="tag">Filter by Tag:</label>
        <select name="tag" id="tag" onchange="this.form.submit()">
            <option value="">-- All Tags --</option>
            <?php foreach ($allTags as $tag): ?>
                <option value="<?= $tag['id'] ?>" <?= ($filterTag == $tag['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($tag['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit">Filter</button></noscript>
    </form>

    <hr>

    <!-- Posts List -->
    <?php if (count($posts) > 0): ?>
        <?php foreach ($posts as $post): ?>
            <div class="post">
                <h2><?= htmlspecialchars($post['name']) ?></h2>
                <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                <small>Created: <?= $post['created_at'] ?></small><br>
                <small>Tags: <?= $post['tags'] ?: 'No tags' ?></small><br>
                <a href="edit.php?id=<?= $post['id'] ?>">✏️ Edit</a> | 
                <a href="delete.php?id=<?= $post['id'] ?>" onclick="return confirm('Delete this post?');">🗑️ Delete</a>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No posts found for this tag.</p>
    <?php endif; ?>
</body>
</html>

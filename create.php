<?php
require 'db.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $tags = $_POST['tags'] ?? []; // array of tag IDs

    if (!empty($title) && !empty($content)) {
        // Insert into posts
        $stmt = $pdo->prepare("INSERT INTO posts (name, content) VALUES (:name, :content)");
        $stmt->execute([
            ':name' => $title,
            ':content' => $content
        ]);

        // Get the last inserted post ID
        $post_id = $pdo->lastInsertId();

        // Insert selected tags into post_tag
        if (!empty($tags)) {
            $stmt = $pdo->prepare("INSERT INTO post_tag (post_id, tag_id) VALUES (:post_id, :tag_id)");
            foreach ($tags as $tag_id) {
                $stmt->execute([
                    ':post_id' => $post_id,
                    ':tag_id' => $tag_id
                ]);
            }
        }

        // Redirect back to index
        header("Location: index.php");
        exit;
    } else {
        $error = "Title and content are required.";
    }
}

// Fetch all available tags
$tagStmt = $pdo->query("SELECT id, name FROM tags ORDER BY name ASC");
$allTags = $tagStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Create New Post</h1>
    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="">
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="6" cols="50" required></textarea><br><br>

        <label>Tags:</label><br>
        <?php foreach ($allTags as $tag): ?>
            <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>">
            <?= htmlspecialchars($tag['name']) ?><br>
        <?php endforeach; ?>
        <br>

        <button type="submit">Save Post</button>
    </form>

    <p><a href="index.php">⬅ Back to Blog</a></p>
</body>
</html>

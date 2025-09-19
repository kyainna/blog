<?php
require 'db.php';

// Get post ID from query string
$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid post ID.");
}

// Fetch the post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = :id");
$stmt->execute([':id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post not found.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $tags = $_POST['tags'] ?? [];

    if (!empty($title) && !empty($content)) {
        // Update post
        $stmt = $pdo->prepare("UPDATE posts SET name = :name, content = :content WHERE id = :id");
        $stmt->execute([
            ':name' => $title,
            ':content' => $content,
            ':id' => $id
        ]);

        // Delete old tag relations
        $pdo->prepare("DELETE FROM post_tag WHERE post_id = :id")->execute([':id' => $id]);

        // Insert new tag relations
        if (!empty($tags)) {
            $stmt = $pdo->prepare("INSERT INTO post_tag (post_id, tag_id) VALUES (:post_id, :tag_id)");
            foreach ($tags as $tag_id) {
                $stmt->execute([':post_id' => $id, ':tag_id' => $tag_id]);
            }
        }

        header("Location: index.php");
        exit;
    } else {
        $error = "Title and content are required.";
    }
}

// Fetch all tags
$tagStmt = $pdo->query("SELECT id, name FROM tags ORDER BY name ASC");
$allTags = $tagStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch tags for this post
$postTagStmt = $pdo->prepare("SELECT tag_id FROM post_tag WHERE post_id = :id");
$postTagStmt->execute([':id' => $id]);
$postTags = array_column($postTagStmt->fetchAll(PDO::FETCH_ASSOC), 'tag_id');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Edit Post</title>
</head>
<body>
    <h1>Edit Post</h1>
    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Title:</label><br>
        <input type="text" name="title" value="<?= htmlspecialchars($post['name']) ?>" required><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="6" cols="50" required><?= htmlspecialchars($post['content']) ?></textarea><br><br>

        <label>Tags:</label><br>
        <?php foreach ($allTags as $tag): ?>
            <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" 
                <?= in_array($tag['id'], $postTags) ? 'checked' : '' ?>>
            <?= htmlspecialchars($tag['name']) ?><br>
        <?php endforeach; ?>
        <br>

        <button type="submit">Update</button>
    </form>
    <p><a href="index.php">⬅ Back to Blog</a></p>
</body>
</html>

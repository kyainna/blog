<?php
require 'db.php';

// Add new tag
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['new_tag'])) {
    $newTag = trim($_POST['new_tag']);
    if (!empty($newTag)) {
        $stmt = $pdo->prepare("INSERT INTO tags (name) VALUES (:name)");
        try {
            $stmt->execute([':name' => $newTag]);
        } catch (PDOException $e) {
            $error = "Tag already exists.";
        }
    }
}

// Delete tag
if (isset($_GET['delete'])) {
    $tagId = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM tags WHERE id = :id");
    $stmt->execute([':id' => $tagId]);
    header("Location: tags.php");
    exit;
}

// Fetch all tags
$tags = $pdo->query("SELECT * FROM tags ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Manage Tags</title>
</head>
<body>
    <h1>Tag Management</h1>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="new_tag" placeholder="New tag name" required>
        <button type="submit">Add Tag</button>
    </form>

    <h2>Existing Tags</h2>
    <ul>
        <?php foreach ($tags as $tag): ?>
            <li>
                <?= htmlspecialchars($tag['name']) ?> 
                <a href="tags.php?delete=<?= $tag['id'] ?>" onclick="return confirm('Delete this tag?');">🗑️</a>
            </li>
        <?php endforeach; ?>
    </ul>

    <p><a href="index.php">⬅ Back to Blog</a></p>
</body>
</html>

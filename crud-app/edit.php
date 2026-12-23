<?php
require __DIR__ . '/connect.php';
$id = intval($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE books SET name = ?, author = ?, category = ? WHERE id = ?");
    $stmt->execute([$_POST["name"], $_POST["author"], $_POST["category"], $id]);
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit book</h1>
    <form method="post">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($book["name"]) ?>" required>

        <label for="author">Author</label>
        <input type="text" id="author" name="author" value="<?= htmlspecialchars($book["author"]) ?>" required>

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <?php foreach (["Science", "Arts", "Sports"] as $c): ?>
            <option value="<?= $c ?>" <?= $book["category"] == $c ? "selected" : "" ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Save changes</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>

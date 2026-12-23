<?php
require __DIR__ . '/connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("INSERT INTO books (name, author, category) VALUES (?, ?, ?)");
    $stmt->execute([$_POST["name"], $_POST["author"], $_POST["category"]]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add book</h1>
    <form method="post">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" required>

        <label for="author">Author</label>
        <input type="text" id="author" name="author" required>

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <option value="Science">Science</option>
            <option value="Arts">Arts</option>
            <option value="Sports">Sports</option>
        </select>

        <button type="submit">Add book</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>

<?php
require __DIR__ . '/connect.php';
$books = $pdo->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Book List</h1>
    <a class="button" href="add.php">Add book</a>
    <table>
        <tr><th>Name</th><th>Author</th><th>Category</th><th>Actions</th></tr>
        <?php foreach ($books as $book): ?>
        <tr>
            <td><?= htmlspecialchars($book["name"]) ?></td>
            <td><?= htmlspecialchars($book["author"]) ?></td>
            <td><?= htmlspecialchars($book["category"]) ?></td>
            <td>
                <a href="edit.php?id=<?= $book["id"] ?>">Edit</a>
                <a class="delete" href="delete.php?id=<?= $book["id"] ?>"
                   onclick="return confirm('Delete this book?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>

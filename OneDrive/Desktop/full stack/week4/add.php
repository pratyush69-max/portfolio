<?php
require __DIR__ . '/connect.php';

$errors = [];
$title = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO learning_resources (title) VALUES (:title)');
        $stmt->execute(['title' => $title]);
        header('Location: index.php');
        exit;
    }
}
?>
<?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
<form method="post">
    <input name="title" value="<?= htmlspecialchars($title) ?>">
    <button type="submit">Add</button>
</form>
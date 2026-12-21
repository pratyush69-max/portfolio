<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT resource_id, title FROM learning_resources WHERE resource_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$errors = [];
$title = $record['title'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required.';
    }
    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE learning_resources SET title = :title WHERE resource_id = :id'
        );
        $stmt->execute(['title' => $title, 'id' => $id]);
        header('Location: index.php');
        exit;
    }
}
?>
<?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
<form method="post">
    <input name="title" value="<?= htmlspecialchars($title) ?>">
    <button type="submit">Save changes</button>
</form>
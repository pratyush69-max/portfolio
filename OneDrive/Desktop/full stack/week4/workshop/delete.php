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

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM learning_resources WHERE resource_id = :id');
        $del->execute(['id' => $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<?php if ($error): ?><p><?= htmlspecialchars($error) ?></p><?php endif; ?>
<p>Delete <strong><?= htmlspecialchars($record['title']) ?></strong>?</p>
<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>
<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
$stmt->execute([intval($_GET["id"] ?? 0)]);
header("Location: index.php");
exit;
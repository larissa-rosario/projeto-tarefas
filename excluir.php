<?php
require __DIR__ . '/config/database.php';
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
 
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
 
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM tarefas WHERE id = :id');
    $stmt->execute([':id' => $id]);
}
 
header('Location: index.php');
exit;


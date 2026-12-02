<?php
require __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, titulo, descricao, status FROM tarefas WHERE id = :id');
$stmt->execute(['id' => $id]);
$tarefa = $stmt->fetch();

if (!$tarefa) {
    header('Location: index.php');
    exit;
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $status = $_POST['status'] ?? '';

    if (empty($titulo)) $erros[] = "Título é obrigatório";
    if (empty($descricao)) $erros[] = "Descrição é obrigatória";
    if (!in_array($status, ['pendente', 'em_andamento', 'concluida'])) {
        $erros[] = "Status inválido";
    }

    if (empty($erros)) {
        $stmt = $pdo->prepare('UPDATE tarefas SET titulo = :titulo, descricao = :descricao, status = :status WHERE id = :id');
        $stmt->execute([
            'titulo' => $titulo,
            'descricao' => $descricao,
            'status' => $status,
            'id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}

$rotulos = [
    'pendente'     => 'Pendente',
    'em_andamento' => 'Em andamento',
    'concluida'    => 'Concluída',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Tarefa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <h1>Editar Tarefa</h1>

        <?php if (!empty($erros)): ?>
            <ul style="color: red;">
                <?php foreach ($erros as $erro): ?>
                    <li><?= htmlspecialchars($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $tarefa['id'] ?>">
            
            <div>
                <label>Título:</label>
                <input type="text" name="titulo" value="<?= htmlspecialchars($tarefa['titulo']) ?>" required>
            </div>

            <div>
                <label>Descrição:</label>
                <textarea name="descricao" required><?= htmlspecialchars($tarefa['descricao']) ?></textarea>
            </div>

            <div>
                <label>Status:</label>
                <select name="status">
                    <?php foreach ($rotulos as $valor => $nome): ?>
                        <option value="<?= $valor ?>" 
                            <?= $tarefa['status'] === $valor ? 'selected' : '' ?>>
                            <?= $nome ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit">Salvar Alterações</button>
        </form>

        <p><a href="index.php">← Voltar para a lista</a></p>
    </main>
</body>
</html>

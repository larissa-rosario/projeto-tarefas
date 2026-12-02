<?php
require __DIR__ . '/config/database.php';

$rotulos = [
    'pendente'     => 'Pendente',
    'em_andamento' => 'Em andamento',
    'concluida'    => 'Concluída',
];

$stmt = $pdo->query('SELECT id, titulo, descricao, status, criada_em FROM tarefas ORDER BY id DESC');
$tarefas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tarefas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <h1>Minhas tarefas</h1>
        <p><a class="botao" href="criar.php">Nova tarefa</a></p>

        <?php if (count($tarefas) === 0): ?>
            <p>Nenhuma tarefa cadastrada.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Descrição</th>
                        <th>Status</th>
                        <th>Criada em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tarefas as $t): ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><?= htmlspecialchars($t['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($t['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= $rotulos[$t['status']] ?? $t['status'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($t['criada_em'])) ?></td>
                            <td>
                                <a href="editar.php?id=<?= $t['id'] ?>">Editar</a>
                                
                                <form action="excluir.php" method="post" class="form-excluir"
                                    onsubmit="return confirm('Excluir esta tarefa?');">
                                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                    <button type="submit">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>

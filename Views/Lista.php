<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tarefas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📝 Lista de Tarefas</h2>
        <a href="index.php?acao=criar" class="btn btn-primary">+ Nova Tarefa</a>
    </div>

    <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($tarefas)): ?>
                <?php foreach ($tarefas as $t): ?>
                    <tr>
                        <td><?= $t->id ?></td>
                        <td><?= htmlspecialchars($t->descricao) ?></td>
                        <td>
                            <span class="badge bg-<?= $t->status == 'Concluída' ? 'success' : 'warning' ?>">
                                <?= $t->status ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($t->status == 'Pendente'): ?>
                                <a href="index.php?acao=concluir&id=<?= $t->id ?>" class="btn btn-success btn-sm">Concluir</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center text-muted">Nenhuma tarefa cadastrada</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Atividades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Lista de Atividades</h2>
        <a href="index.php?acao=novoFormulario" class="btn btn-primary">+ Nova Atividade</a>
    </div>

    <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Detalhe</th>
                <th>Situação</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($listaAtividades)): ?>
                <?php foreach ($listaAtividades as $a): ?>
                    <tr>
                        <td><?= $a->codigo ?></td>
                        <td><?= htmlspecialchars($a->detalhe) ?></td>
                        <td>
                            <span class="badge bg-<?= $a->situacao == 'Concluída' ? 'success' : 'warning' ?>">
                                <?= $a->situacao ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($a->situacao == 'Pendente'): ?>
                                <a href="index.php?acao=finalizar&codigo=<?= $a->codigo ?>" class="btn btn-success btn-sm">Finalizar</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center text-muted">Nenhuma atividade cadastrada</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>

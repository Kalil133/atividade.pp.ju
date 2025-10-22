<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nova Tarefa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-4">Adicionar Nova Tarefa</h2>

        <form action="index.php?acao=salvar" method="post">
            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição da Tarefa</label>
                <input type="text" name="descricao" id="descricao" class="form-control" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="index.php?acao=listar" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>

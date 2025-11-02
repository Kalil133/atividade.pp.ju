<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Nova Atividade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-4">Adicionar Nova Atividade</h2>

        <form action="index.php?acao=registrar" method="post">
            <div class="mb-3">
                <label for="detalhe" class="form-label">Detalhe da Atividade</label>
                <input type="text" name="detalhe" id="detalhe" class="form-control" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Registrar</button>
                <a href="index.php?acao=exibirLista" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>

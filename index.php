<?php
require_once "controllers/TarefaController.php";

$controller = new TarefaController();
$acao = $_GET['acao'] ?? 'listar';
$id = $_GET['id'] ?? null;

switch ($acao) {
    case 'criar':
        $controller->criar();
        break;
    case 'salvar':
        $controller->salvar();
        break;
    case 'concluir':
        $controller->concluir($id);
        break;
    default:
        $controller->listar();
        break;
}

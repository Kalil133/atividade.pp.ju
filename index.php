<?php
require_once "controllers/GerenciadorTarefas.php";

$controlador = new GerenciadorTarefas();
$acao = $_GET['acao'] ?? 'exibirLista';
$codigo = $_GET['codigo'] ?? null;

switch ($acao) {
    case 'novoFormulario':
        $controlador->novoFormulario();
        break;
    case 'registrar':
        $controlador->registrar();
        break;
    case 'finalizar':
        $controlador->finalizar($codigo);
        break;
    default:
        $controlador->exibirLista();
        break;
}

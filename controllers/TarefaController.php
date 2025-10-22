<?php
require_once __DIR__ . '/../models/Tarefa.php';

class TarefaController {

    public function listar() {
        $tarefas = Tarefa::todas();
        include __DIR__ . '/../views/lista.php';
    }

    public function criar() {
        include __DIR__ . '/../views/form.php';
    }

    public function salvar() {
        if (isset($_POST['descricao']) && !empty($_POST['descricao'])) {
            Tarefa::adicionar($_POST['descricao']);
        }
        $this->listar();
    }

    public function concluir($id) {
        Tarefa::concluir($id);
        $this->listar();
    }
}

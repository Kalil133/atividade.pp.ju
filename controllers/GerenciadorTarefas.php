<?php
require_once __DIR__ . '/../models/Atividade.php';

class GerenciadorTarefas {

    public function exibirLista() {
        $listaAtividades = Atividade::obterTodas();
        include __DIR__ . '/../views/lista.php';
    }

    public function novoFormulario() {
        include __DIR__ . '/../views/form.php';
    }

    public function registrar() {
        if (isset($_POST['detalhe']) && !empty($_POST['detalhe'])) {
            Atividade::inserir($_POST['detalhe']);
        }
        $this->exibirLista();
    }

    public function finalizar($codigo) {
        Atividade::finalizar($codigo);
        $this->exibirLista();
    }
}

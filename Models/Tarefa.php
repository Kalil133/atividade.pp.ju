<?php
class Tarefa {
    public $id;
    public $descricao;
    public $status;

    private static $tarefas = [];
    private static $nextId = 1;

    public function __construct($descricao) {
        $this->id = self::$nextId++;
        $this->descricao = $descricao;
        $this->status = 'Pendente';
    }

    public static function todas() {
        return self::$tarefas;
    }

    public static function adicionar($descricao) {
        $tarefa = new Tarefa($descricao);
        self::$tarefas[] = $tarefa;
    }

    public static function concluir($id) {
        foreach (self::$tarefas as $tarefa) {
            if ($tarefa->id == $id) {
                $tarefa->status = 'Concluída';
                break;
            }
        }
    }
}

<?php
class Atividade {
    public $codigo;
    public $detalhe;
    public $situacao;

    private static $listaAtividades = [];
    private static $proximoCodigo = 1;

    public function __construct($detalhe) {
        $this->codigo = self::$proximoCodigo++;
        $this->detalhe = $detalhe;
        $this->situacao = 'Pendente';
    }

    public static function obterTodas() {
        return self::$listaAtividades;
    }

    public static function inserir($detalhe) {
        $novaAtividade = new Atividade($detalhe);
        self::$listaAtividades[] = $novaAtividade;
    }

    public static function finalizar($codigo) {
        foreach (self::$listaAtividades as $atividade) {
            if ($atividade->codigo == $codigo) {
                $atividade->situacao = 'Concluída';
                break;
            }
        }
    }
}

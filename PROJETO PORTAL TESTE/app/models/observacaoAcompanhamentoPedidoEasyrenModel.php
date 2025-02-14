<?php

class observacaoAcompanhamentoPedidoEasyrenModel extends Model
{
    public $_tabela = "observacaoAcompanhamentoPedidoEasyren";

    public function ListarTodos($where, $join = null)
    {
        return $this->read(
            null,
            [
                "observacaoAcompanhamentoPedidoEasyren.*" => "",

                "funcionario.codigo funcionarioCodigo" => "",
                "funcionario.nome funcionarioNome" => "",
            ],
            null,
            $join,
            $where,
            null,
            null,
            null
        );
    }
}

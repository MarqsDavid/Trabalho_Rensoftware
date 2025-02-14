<?php

class comentarioTarefaModel extends Model
{

    public $_tabela = "gp_comentarioTarefa";

    public function consultaComentarios($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, [
            'gp_comentarioTarefa.codigo' => '',
            'gp_comentarioTarefa.comentario' => '',
            'gp_comentarioTarefa.data_cadastro' => '',
            'funcionario.codigo as codigoFuncionario' => '',
            'funcionario.nome as funcionario' => ''
        ], $tabela, 'inner join funcionario on funcionario.codigo = gp_comentarioTarefa.id_funcionario', $where, $and, $limit, $orderby);
    }
}
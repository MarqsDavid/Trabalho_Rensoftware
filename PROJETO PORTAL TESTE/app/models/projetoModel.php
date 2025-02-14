<?php

class projetoModel extends Model
{
    public $_tabela = "gp_projeto";

    public function lista($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit)
    {
        return $this->read($top, $colunas, $tabela, $join, $where, $and, $orderby, $limit);
    }

    public function listaProjeto($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->ReadPaginate(
            $top,
            [
                "gp_projeto.codigo" => "",
                "gp_projeto.nome" => "",
                "gp_projeto.publico" => "",
                "gp_projeto.ativo" => "",
                "gp_projeto.data_cadastro" => "",
                "gp_grupoProjeto.nome as grupo" => "",
                "gp_tipoProjeto.nome as tipo" => "",
                "funcionario.nome as responsavel" => ""
            ],
            $tabela,
            "
                inner join gp_grupoProjeto on gp_projeto.id_grupo_projeto = gp_grupoProjeto.codigo         
                inner join gp_tipoProjeto on gp_projeto.id_tipo_projeto = gp_tipoProjeto.codigo
                inner join funcionario on gp_projeto.id_responsavel = funcionario.codigo
            ",
            $where,
            $and,
            "gp_projeto.codigo DESC",
            $orderby
        );
    }
}
<?php

class acoesModel extends Model
{
    public $_tabela = "acoes";

    public function consultaAcoes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby);
    }

    public function consultaPermissaoGrupo($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {
        return $this->Read(
            $top,
            ["acoes.codigo" => "",
                "acoes.nome" => "",
                "acoes.tipo_acao" => "",
                "acoes.status" => "",
                "acoes.acesso_apenas_matriz" => ""],
            $tabela,
            'inner join sugestaoPermissaoAcao on sugestaoPermissaoAcao.tipo_acao = acoes.codigo',
            $where,
            $and,
            $limit,
            $orderby
        );
    }
}

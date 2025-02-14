<?php

class autorDicaSolucaoModel extends Model
{

    public $_tabela = "autorDicaSolucao";

    public function autorDicasSolucoes($top, $colunas, $tabela, $join, $where, $and, $limit, $orderby)
    {

        return $this->Read($top,
            array("autorDicaSolucao.codigo_funcionario" => "",
                "autorDicaSolucao.data" => "",
                "autorDicaSolucao.autor_ou_editor" => "",
                "autorDicaSolucao.data" => "",

                "funcionario.nome AS nomeFuncionario" => ""
            )
            , $tabela,
            "INNER JOIN funcionario ON autorDicaSolucao.codigo_funcionario = funcionario.codigo"
            , $where, $and, $limit, $orderby);

    }

}